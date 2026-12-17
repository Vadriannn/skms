<?php

namespace App\Http\Controllers;

use App\Mail\FaqAnsweredMail;
use App\Mail\TicketDirectAnsweredMail;
use App\Models\ActivityLog;
use App\Models\Faq;
use App\Models\QuestionFollowup;
use App\Models\QuestionSubmission;
use App\Services\TfIdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class QuestionSubmissionController extends Controller
{
    /**
     * Pastikan hanya Data Entry dan Super Admin yang dapat mengakses modul antrean tiket mahasiswa.
     */
    private function ensureAuthorized(): void
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['data_entry', 'super_admin'], true)) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk Data Entry dan Super Admin.');
        }
    }

    /**
     * Daftar Antrean Tiket Pengajuan Pertanyaan Mahasiswa.
     */
    public function index(Request $request)
    {
        $this->ensureAuthorized();

        $status  = $request->query('status', 'semua');
        $search  = trim((string) $request->query('search', ''));
        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        // Kompatibilitas parameter URL lama & baru Bahasa Indonesia
        $statusAlias = [
            'all'         => 'semua',
            'pending'     => 'menunggu',
            'answered'    => 'terjawab',
            'overdue'     => 'terlambat',
            'not_overdue' => 'tepat_waktu',
        ];
        if (isset($statusAlias[$status])) {
            $status = $statusAlias[$status];
        }

        $countAll      = QuestionSubmission::count();
        $countPending  = QuestionSubmission::where('status', 'menunggu')->count();
        $countAnswered = QuestionSubmission::where('status', 'terjawab')->count();

        $overdueIds = QuestionSubmission::where('status', 'menunggu')
            ->get()
            ->filter(fn (QuestionSubmission $ticket) => $ticket->is_overdue)
            ->pluck('id')
            ->all();

        $countOverdue = count($overdueIds);
        $countOnTime  = max(0, $countPending - $countOverdue);

        $query = QuestionSubmission::with(['faq', 'user', 'followups']);

        if (in_array($status, ['menunggu', 'terjawab'], true)) {
            $query->where('status', $status);
        } elseif ($status === 'terlambat') {
            $query->where('status', 'menunggu')
                ->whereIn('id', empty($overdueIds) ? [0] : $overdueIds);
        } elseif ($status === 'tepat_waktu') {
            $query->where('status', 'menunggu');
            if (!empty($overdueIds)) {
                $query->whereNotIn('id', $overdueIds);
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('pertanyaan', 'like', '%' . $search . '%')
                  ->orWhere('nrp', 'like', '%' . $search . '%')
                  ->orWhere('note', 'like', '%' . $search . '%');
            });
        }

        if (!empty($overdueIds)) {
            $idList = implode(',', array_map('intval', $overdueIds));
            $query->orderByRaw("CASE WHEN id IN ({$idList}) THEN 0 WHEN status = 'menunggu' THEN 1 ELSE 2 END");
        } else {
            $query->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 ELSE 1 END");
        }

        $tickets = $query
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('questions.index', compact(
            'tickets',
            'status',
            'search',
            'perPage',
            'countAll',
            'countPending',
            'countOverdue',
            'countOnTime',
            'countAnswered'
        ));
    }

    /**
     * Halaman Detail Tiket Pengajuan Pertanyaan Mahasiswa beserta Rekomendasi FAQ Serupa.
     */
    public function show(QuestionSubmission $questionSubmission, TfIdfService $tfIdf)
    {
        $this->ensureAuthorized();

        $questionSubmission->load(['faq.categories', 'user', 'followups.user', 'followups.faq']);
        // Setting Threshold
        $similarity = $tfIdf->checkSimilarity($questionSubmission->pertanyaan, 0.20, null, 'terbit');
        $similarCandidates = collect($similarity['candidates'] ?? [])->take(5);

        $publishedFaqs = Faq::with('categories')
            ->where('status', 'terbit')
            ->orderBy('pertanyaan')
            ->get();

        return view('questions.show', [
            'ticket'            => $questionSubmission,
            'similarCandidates' => $similarCandidates,
            'similarity'        => $similarity,
            'publishedFaqs'     => $publishedFaqs,
        ]);
    }

    /**
     * Endpoint AJAX untuk mencari & memuat daftar FAQ resmi (terbit) beserta jawaban lengkapnya.
     */
    public function searchFaqs(Request $request)
    {
        $this->ensureAuthorized();

        $q = trim((string) $request->query('q', ''));

        $query = Faq::with('categories')
            ->where('status', 'terbit');

        if ($q !== '') {
            $cleanId = ltrim($q, '#');
            $query->where(function ($sub) use ($q, $cleanId) {
                $sub->where('pertanyaan', 'like', '%' . $q . '%')
                    ->orWhere('jawaban', 'like', '%' . $q . '%')
                    ->orWhereHas('categories', function ($cq) use ($q) {
                        $cq->where('nama', 'like', '%' . $q . '%');
                    });

                if (ctype_digit($cleanId)) {
                    $sub->orWhere('id', (int) $cleanId);
                }
            });
        }

        $faqs = $query->orderByDesc('views')->latest()->take(30)->get()->map(function ($faq) {
            return [
                'id'         => $faq->id,
                'pertanyaan' => $faq->pertanyaan,
                'jawaban'    => $faq->jawaban,
                'categories' => $faq->categories->pluck('nama')->values()->all(),
                'views'      => (int) $faq->views,
            ];
        });

        return response()->json([
            'success' => true,
            'count'   => $faqs->count(),
            'faqs'    => $faqs,
        ]);
    }

    /**
     * Tautkan Tiket ke FAQ Resmi yang Sudah Ada.
     */
    public function linkFaq(Request $request, QuestionSubmission $questionSubmission)
    {
        $this->ensureAuthorized();

        $validated = $request->validate([
            'faq_id' => [
                'required',
                Rule::exists('faqs', 'id')->where(function ($query) {
                    $query->where('status', 'terbit');
                }),
            ],
            'note' => ['nullable', 'string', 'max:2000'],
        ], [
            'faq_id.required' => 'Silakan pilih FAQ yang ingin ditautkan ke tiket ini.',
            'faq_id.exists'   => 'FAQ yang dipilih tidak valid atau belum berstatus Terbit.',
            'note.max'        => 'Catatan tambahan maksimal 2000 karakter.',
        ]);

        $faq = Faq::findOrFail($validated['faq_id']);
        $staffNote = trim((string) ($validated['note'] ?? ''));

        $hadFollowup = $questionSubmission->is_followup || $questionSubmission->followups()->exists();

        if (
            $hadFollowup
            && !$questionSubmission->followups()->where('sender_type', 'staff')->exists()
            && ($questionSubmission->faq_id || $questionSubmission->note || $questionSubmission->foto_lampiran || $questionSubmission->link_video)
        ) {
            QuestionFollowup::create([
                'question_submission_id' => $questionSubmission->id,
                'sender_type'            => 'staff',
                'user_id'                => $questionSubmission->user_id,
                'faq_id'                 => $questionSubmission->faq_id,
                'message'                => $questionSubmission->note ?: ($questionSubmission->faq ? 'Ditautkan ke FAQ #' . $questionSubmission->faq->id . ': ' . $questionSubmission->faq->pertanyaan : null),
                'foto_lampiran'          => $questionSubmission->foto_lampiran,
                'foto_nama_asli'         => $questionSubmission->foto_nama_asli,
                'link_video'             => $questionSubmission->link_video,
                'created_at'             => $questionSubmission->updated_at ?? now(),
                'updated_at'             => $questionSubmission->updated_at ?? now(),
            ]);
        }

        $questionSubmission->update([
            'faq_id'  => $faq->id,
            'user_id' => Auth::id(),
            'note'    => $staffNote !== '' ? $staffNote : null,
            'status'  => 'terjawab',
        ]);

        if ($hadFollowup) {
            QuestionFollowup::create([
                'question_submission_id' => $questionSubmission->id,
                'sender_type'            => 'staff',
                'user_id'                => Auth::id(),
                'faq_id'                 => $faq->id,
                'message'                => $staffNote !== ''
                    ? $staffNote
                    : 'Ditautkan ke FAQ #' . $faq->id . ': ' . $faq->pertanyaan,
            ]);
        }

        ActivityLog::log(
            Auth::user()->name . " menyelesaikan Tiket Pertanyaan #{$questionSubmission->id}" . ($questionSubmission->nrp ? " (NRP {$questionSubmission->nrp})" : "") . ' dengan menautkan FAQ',
            'faq',
            null,
            $faq->id
        );

        if (!empty($questionSubmission->nrp)) {
            $recipientEmail = $questionSubmission->student_email;
            try {
                Mail::to($recipientEmail)->send(new FaqAnsweredMail($questionSubmission, $faq, 'existing_faq'));
                Log::info("Email jawaban FAQ tertaut berhasil dikirim ke {$recipientEmail} untuk Tiket #{$questionSubmission->id}");
            } catch (\Throwable $e) {
                Log::error("Gagal mengirim email jawaban FAQ ke {$recipientEmail} untuk Tiket #{$questionSubmission->id}: " . $e->getMessage());
            }
        }

        return redirect()
            ->route('questions.index')
            ->with('success', 'Tiket #' . $questionSubmission->id . ' berhasil ditautkan ke FAQ #' . $faq->id . ' dan sudah berhasil dijawab!');
    }

    /**
     * Alur Kerja Penanganan Tiket 3: Jawab Langsung Tanpa FAQ (Teks, Foto, dan/atau Link Video).
     */
    public function replyDirect(Request $request, QuestionSubmission $questionSubmission)
    {
        $this->ensureAuthorized();

        $validated = $request->validate([
            'note'          => ['required', 'string', 'max:5000'],
            'foto_lampiran' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'link_video'    => ['nullable', 'url', 'max:500'],
        ], [
            'note.required'       => 'Jawaban teks wajib diisi.',
            'note.max'            => 'Jawaban teks maksimal 5000 karakter.',
            'foto_lampiran.image' => 'Lampiran harus berupa file gambar/foto.',
            'foto_lampiran.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto_lampiran.max'   => 'Ukuran foto maksimal 5 MB.',
            'link_video.url'      => 'Format tautan video tidak valid (harus diawali http:// atau https://).',
            'link_video.max'      => 'Tautan video maksimal 500 karakter.',
        ]);

        $noteText  = trim((string) $validated['note']);
        $videoUrl  = trim((string) ($validated['link_video'] ?? ''));
        $hasNewImg = $request->hasFile('foto_lampiran');

        if ($noteText === '') {
            return back()
                ->withInput()
                ->withErrors(['note' => 'Jawaban teks wajib diisi dan tidak boleh hanya berisi spasi.']);
        }

        $fotoPath = $questionSubmission->foto_lampiran;
        $fotoName = $questionSubmission->foto_nama_asli;

        if ($hasNewImg) {
            if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            $file     = $request->file('foto_lampiran');
            $fotoPath = $file->store('ticket-attachments', 'public');
            $fotoName = $file->getClientOriginalName();
        }

        $hadFollowup = $questionSubmission->is_followup || $questionSubmission->followups()->exists();

        if (
            $hadFollowup
            && !$questionSubmission->followups()->where('sender_type', 'staff')->exists()
            && ($questionSubmission->faq_id || $questionSubmission->note || $questionSubmission->foto_lampiran || $questionSubmission->link_video)
        ) {
            QuestionFollowup::create([
                'question_submission_id' => $questionSubmission->id,
                'sender_type'            => 'staff',
                'user_id'                => $questionSubmission->user_id,
                'faq_id'                 => $questionSubmission->faq_id,
                'message'                => $questionSubmission->note ?: ($questionSubmission->faq ? 'Ditautkan ke FAQ #' . $questionSubmission->faq->id . ': ' . $questionSubmission->faq->pertanyaan : null),
                'foto_lampiran'          => $questionSubmission->foto_lampiran,
                'foto_nama_asli'         => $questionSubmission->foto_nama_asli,
                'link_video'             => $questionSubmission->link_video,
                'created_at'             => $questionSubmission->updated_at ?? now(),
                'updated_at'             => $questionSubmission->updated_at ?? now(),
            ]);
        }

        $questionSubmission->update([
            'faq_id'         => null,
            'user_id'        => Auth::id(),
            'note'           => $noteText !== '' ? $noteText : null,
            'foto_lampiran'  => $fotoPath,
            'foto_nama_asli' => $fotoName,
            'link_video'     => $videoUrl !== '' ? $videoUrl : null,
            'status'         => 'terjawab',
        ]);

        if ($hadFollowup) {
            QuestionFollowup::create([
                'question_submission_id' => $questionSubmission->id,
                'sender_type'            => 'staff',
                'user_id'                => Auth::id(),
                'message'                => $noteText !== '' ? $noteText : null,
                'foto_lampiran'          => $fotoPath,
                'foto_nama_asli'         => $fotoName,
                'link_video'             => $videoUrl !== '' ? $videoUrl : null,
            ]);
        }

        ActivityLog::log(
            Auth::user()->name . " menjawab langsung Tiket Pertanyaan #{$questionSubmission->id}" . ($questionSubmission->nrp ? " (NRP {$questionSubmission->nrp})" : "") . " tanpa menautkan ke FAQ.",
            'faq'
        );

        if (!empty($questionSubmission->nrp)) {
            $recipientEmail = $questionSubmission->student_email;
            try {
                Mail::to($recipientEmail)->send(new TicketDirectAnsweredMail($questionSubmission->fresh(['user'])));
                Log::info("Email jawaban langsung berhasil dikirim ke {$recipientEmail} untuk Tiket #{$questionSubmission->id}");
            } catch (\Throwable $e) {
                Log::error("Gagal mengirim email jawaban langsung ke {$recipientEmail} untuk Tiket #{$questionSubmission->id}: " . $e->getMessage());
            }
        }

        return redirect()
            ->route('questions.index')
            ->with('success', 'Tiket #' . $questionSubmission->id . ' sudah berhasil dijawab langsung!');
    }

    /**
     * Tampilkan foto lampiran jawaban langsung tiket secara aman.
     */
    public function viewFoto(QuestionSubmission $questionSubmission)
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        if (empty($questionSubmission->foto_lampiran) || !$disk->exists($questionSubmission->foto_lampiran)) {
            abort(404, 'Foto lampiran tidak ditemukan.');
        }

        return $disk->response($questionSubmission->foto_lampiran);
    }
}
