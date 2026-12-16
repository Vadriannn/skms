<?php

namespace App\Http\Controllers;

use App\Mail\FaqAnsweredMail;
use App\Models\ActivityLog;
use App\Models\Faq;
use App\Models\QuestionSubmission;
use App\Services\TfIdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class QuestionSubmissionController extends Controller
{
    /**
     * Pastikan hanya Penyusun Informasi dan Administrator Utama yang dapat mengakses modul antrean tiket mahasiswa.
     */
    private function ensureAuthorized(): void
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['data_entry', 'super_admin'], true)) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk Penyusun Informasi dan Administrator Utama.');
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

        $query = QuestionSubmission::with(['faq', 'user']);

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

        $questionSubmission->load(['faq.categories', 'user']);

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
        ], [
            'faq_id.required' => 'Silakan pilih FAQ yang ingin ditautkan ke tiket ini.',
            'faq_id.exists'   => 'FAQ yang dipilih tidak valid atau belum berstatus Terbit.',
        ]);

        $faq = Faq::findOrFail($validated['faq_id']);

        $questionSubmission->update([
            'faq_id'  => $faq->id,
            'user_id' => Auth::id(),
            'note'    => null,
            'status'  => 'terjawab',
        ]);

        ActivityLog::log(
            Auth::user()->name . " menyelesaikan Tiket Pertanyaan #{$questionSubmission->id}" . ($questionSubmission->nrp ? " (NRP {$questionSubmission->nrp})" : "") . " dengan menautkan ke FAQ #{$faq->id}: \"{$faq->pertanyaan}\"",
            'faq'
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
            ->route('questions.show', $questionSubmission->id)
            ->with('success', 'Tiket #' . $questionSubmission->id . ' berhasil ditautkan ke FAQ #' . $faq->id . ' dan ditandai sebagai Terjawab!');
    }
}
