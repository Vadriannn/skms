<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\DuplicateLog;
use App\Models\Faq;
use App\Models\QuestionSubmission;
use App\Services\FaqVersionService;
use App\Services\TfIdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FaqController extends Controller
{
    /**
     * Tampilkan daftar informasi FAQ resmi (khusus informasi yang sudah diterbitkan)
     */
    public function index(Request $request)
    {
        $categoryId = $request->query('category_id');
        $search = $request->query('search');
        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $query = Faq::with(['categories', 'user', 'reviews.user'])
            ->where('status', 'terbit')
            ->latest();

        if ($search) {
            $query->where('pertanyaan', 'like', "%{$search}%");
        }

        if ($categoryId) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        $faqs = $query->paginate($perPage)->withQueryString();
        $categories = Category::orderBy('nama', 'asc')->get();

        return view('faqs.index', compact('faqs', 'categories', 'categoryId', 'search', 'perPage'));
    }

    /**
     * Tampilkan daftar FAQ yang dinilai Kurang / Tidak Membantu (< 70% respon Membantu).
     */
    public function unhelpful(Request $request)
    {
        $categoryId = $request->query('category_id');
        $search = $request->query('search');
        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $query = Faq::with(['categories', 'user', 'reviews.user'])
            ->unhelpful()
            ->latest();

        if ($search) {
            $query->where('pertanyaan', 'like', "%{$search}%");
        }

        if ($categoryId) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        $faqs = $query->paginate($perPage)->withQueryString();
        $categories = Category::orderBy('nama', 'asc')->get();

        return view('faqs.unhelpful', compact('faqs', 'categories', 'categoryId', 'search', 'perPage'));
    }

    /**
     * Tampilkan halaman kelola pengajuan & draf FAQ (Semua Status: draf, menunggu, revisi, ditolak, terbit, nonaktif)
     */
    public function submissions(Request $request)
    {
        $status = $request->query('status');
        $categoryId = $request->query('category_id');
        $search = $request->query('search');
        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        // Pemetaan alias lama ke kode status Bahasa Indonesia
        $statusMap = [
            'all'       => 'semua',
            'draft'     => 'draf',
            'pending'   => 'menunggu',
            'revision'  => 'revisi',
            'rejected'  => 'ditolak',
            'published' => 'terbit',
            'inactive'  => 'nonaktif',
        ];
        if ($status && isset($statusMap[$status])) {
            $status = $statusMap[$status];
        }

        $countDraft     = Faq::where('status', 'draf')->count();
        $countPending   = Faq::where('status', 'menunggu')->count();
        $countRevision  = Faq::where('status', 'revisi')->count();
        $countRejected  = Faq::where('status', 'ditolak')->count();
        $countPublished = Faq::where('status', 'terbit')->count();
        $countInactive  = Faq::where('status', 'nonaktif')->count();
        $countAll       = $countDraft + $countPending + $countRevision + $countRejected + $countPublished + $countInactive;

        $query = Faq::with(['categories', 'user', 'deactivatedByUser', 'latestReview.user', 'reviews.user', 'latestDuplicateLog.similarFaq'])
            ->latest();

        if ($search) {
            $query->where('pertanyaan', 'like', "%{$search}%");
        }

        if ($categoryId) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        if ($status && in_array($status, ['draf', 'menunggu', 'revisi', 'ditolak', 'terbit', 'nonaktif'], true)) {
            $query->where('status', $status);
        }

        $faqs = $query->paginate($perPage)->withQueryString();
        $categories = Category::orderBy('nama', 'asc')->get();

        return view('faqs.submissions', compact(
            'faqs',
            'categories',
            'status',
            'categoryId',
            'search',
            'perPage',
            'countAll',
            'countDraft',
            'countPending',
            'countRevision',
            'countRejected',
            'countPublished',
            'countInactive'
        ));
    }

    /**
     * Tampilkan halaman formulir input FAQ baru
     */
    public function create(Request $request)
    {
        $categories = Category::orderBy('nama', 'asc')->get();
        $prefillFaq = null;
        $fromTicket = null;

        if ($request->filled('from_faq')) {
            $prefillFaq = Faq::with('categories')->find($request->query('from_faq'));
        }
        if ($request->filled('from_ticket')) {
            $fromTicket = QuestionSubmission::find($request->query('from_ticket'));
        }

        return view('faqs.create', compact('categories', 'prefillFaq', 'fromTicket'));
    }

    /**
     * Tampilkan halaman detail penuh satu FAQ beserta jejak pembuatan, validasi, kemiripan, penonaktifan, dan riwayat versi
     */
    public function show(Faq $faq, FaqVersionService $versionService)
    {
        $faq->load([
            'categories',
            'user',
            'parentFaq',
            'deactivatedByUser',
            'latestReview.user',
            'reviews.user',
            'latestDuplicateLog.similarFaq.categories',
        ]);

        $versionHistory = $versionService->getStaffVersionHistory($faq);

        return view('faqs.show', compact('faq', 'versionHistory'));
    }

    /**
     * Tampilkan halaman formulir edit / revisi FAQ (Hanya untuk draf, menunggu, atau revisi)
     */
    public function edit(Faq $faq)
    {
        if ($faq->status === 'ditolak') {
            return redirect()->route('faqs.submissions', ['status' => 'ditolak'])
                ->withErrors(['error' => 'Pengajuan FAQ ini telah ditolak permanen oleh Validator dan tidak dapat direvisi atau diajukan ulang.']);
        }

        if (in_array($faq->status, ['terbit', 'nonaktif'], true)) {
            return redirect()->route('faqs.submissions', ['status' => $faq->status])
                ->withErrors(['error' => 'FAQ yang sudah diterbitkan atau dinonaktifkan tidak dapat diedit. Silakan nonaktifkan FAQ lama lalu buat pengajuan FAQ baru.']);
        }

        $faq->load(['categories', 'latestReview.user']);
        $categories = Category::orderBy('nama', 'asc')->get();
        return view('faqs.edit', compact('faq', 'categories'));
    }

    /**
     * Simpan informasi FAQ baru
     */
    public function store(Request $request, TfIdfService $tfidfService, FaqVersionService $versionService)
    {
        $request->validate([
            'pertanyaan'     => 'required|string|max:500',
            'jawaban'        => 'required|string',
            'file_lampiran'  => 'nullable|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,zip',
            'link_video'     => 'nullable|url|max:500',
            'parent_faq_id'  => 'nullable|exists:faqs,id',
            'category_ids'   => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'category_id'    => 'nullable|exists:categories,id',
            'action_type'    => 'nullable|in:draf,menunggu,draft,pending',
        ], [
            'pertanyaan.required' => 'Pertanyaan informasi wajib diisi.',
            'jawaban.required'    => 'Jawaban informasi wajib diisi.',
            'file_lampiran.max'   => 'Ukuran file lampiran maksimal 10 MB.',
            'file_lampiran.mimes' => 'Format file harus berupa PDF, Word, Excel, PowerPoint, Gambar, atau ZIP.',
            'link_video.url'      => 'Tautan video harus berupa URL yang valid (misal: https://www.youtube.com/watch?v=...).',
        ]);

        $categoryIds = $request->input('category_ids', []);
        if (empty($categoryIds) && $request->filled('category_id')) {
            $categoryIds = [$request->input('category_id')];
        }

        if (empty($categoryIds)) {
            return redirect()->back()->withErrors([
                'category_ids' => 'Pilih minimal satu kategori informasi.'
            ])->withInput();
        }

        $rawAction = $request->input('action_type', 'draf');
        $status = in_array($rawAction, ['menunggu', 'pending'], true) ? 'menunggu' : 'draf';

        $filePath = null;
        $originalFileName = null;
        if ($request->hasFile('file_lampiran')) {
            $file = $request->file('file_lampiran');
            $originalFileName = $file->getClientOriginalName();
            $filePath = $file->store('faqs', 'public');
        }

        $videoUrl = $request->filled('link_video') ? trim($request->input('link_video')) : null;

        // Setting Threshold
        $similarity = $tfidfService->checkSimilarity($request->pertanyaan, 0.60);

        $parentFaqId = $request->filled('parent_faq_id') ? (int) $request->input('parent_faq_id') : null;
        $parentFaq = $parentFaqId ? Faq::find($parentFaqId) : null;
        $nextVersionNumber = $parentFaq ? ((int) ($parentFaq->version_number ?? 1) + 1) : 1;

        $faq = Faq::create([
            'user_id'        => Auth::id(),
            'parent_faq_id'  => $parentFaq?->id,
            'version_number' => $nextVersionNumber,
            'pertanyaan'     => $request->pertanyaan,
            'jawaban'        => $request->jawaban,
            'file_lampiran'  => $filePath,
            'file_nama_asli' => $originalFileName,
            'link_video'     => $videoUrl,
            'status'         => $status,
            'views'          => 0,
        ]);

        $faq->categories()->sync($categoryIds);

        $versionService->recordVersion(
            $faq,
            $parentFaq ? 'digantikan' : ($status === 'menunggu' ? 'diajukan' : 'dibuat'),
            $parentFaq
                ? "Versi pengganti dibuat dari FAQ #{$parentFaq->id}"
                : ($status === 'menunggu' ? 'FAQ dibuat dan langsung diajukan ke Validator' : 'Draf FAQ awal dibuat')
        );

        if ($similarity['is_duplicate'] && !empty($similarity['similar_faq'])) {
            DuplicateLog::create([
                'faq_id'         => $faq->id,
                'similar_faq_id' => $similarity['similar_faq']->id,
                'score'          => $similarity['highest_score'],
                'checked_at'     => now(),
            ]);
        }

        $statusLabel = $status === 'menunggu' ? 'dikirim untuk validasi' : 'disimpan sebagai draf';
        $logMessage = Auth::user()->name . " menambahkan informasi baru: \"{$faq->pertanyaan}\" ({$statusLabel})";
        if ($similarity['is_duplicate'] && !empty($similarity['similar_faq'])) {
            $logMessage .= " [Peringatan Kemiripan: {$similarity['percentage']} mirip dengan FAQ #{$similarity['similar_faq']->id}]";
        }

        ActivityLog::log($logMessage, 'faq');

        if ($request->filled('from_ticket_id')) {
            $ticket = QuestionSubmission::find($request->input('from_ticket_id'));
            if ($ticket) {
                $isPublished = $faq->status === 'terbit';

                $ticket->update([
                    'faq_id'  => $faq->id,
                    'user_id' => Auth::id(),
                    'note'    => null,
                    'status'  => $isPublished ? 'terjawab' : 'menunggu',
                ]);

                if ($isPublished && !empty($ticket->nrp)) {
                    try {
                        \Illuminate\Support\Facades\Mail::to($ticket->student_email)->send(new \App\Mail\FaqAnsweredMail($ticket, $faq, 'new_faq'));
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::error("Gagal mengirim email: " . $e->getMessage());
                    }
                }

                ActivityLog::log(
                    Auth::user()->name . " menindaklanjuti Tiket Pertanyaan #{$ticket->id}" . ($ticket->nrp ? " (NRP {$ticket->nrp})" : "") . " dengan membuat FAQ baru #{$faq->id}",
                    'faq'
                );

                return redirect()
                    ->route('questions.show', $ticket->id)
                    ->with('success', 'FAQ baru #' . $faq->id . ' berhasil dibuat (' . $statusLabel . ') dan otomatis ditautkan ke Tiket #' . $ticket->id . '!');
            }
        }

        $message = $status === 'menunggu'
            ? 'Informasi baru berhasil diajukan dan sedang menunggu validasi!'
            : 'Draf informasi baru berhasil disimpan!';

        return redirect()->route('faqs.submissions', ['status' => $status])->with('success', $message);
    }

    /**
     * Memeriksa kemiripan teks pertanyaan dengan repositori FAQ
     */
    public function checkSimilarity(Request $request, TfIdfService $tfidfService)
    {
        $pertanyaan = trim((string) $request->input('pertanyaan', ''));

        if ($pertanyaan === '' || mb_strlen($pertanyaan) < 3) {
            return response()->json([
                'success'       => true,
                'has_checked'   => false,
                'highest_score' => 0,
                'percentage'    => '0%',
                'is_duplicate'  => false,
                'similar_faq'   => null,
                'candidates'    => [],
            ]);
        }
        // Setting Threshold
        $threshold = (float) $request->input('threshold', 0.60);
        $excludeId = $request->input('exclude_id') ? (int) $request->input('exclude_id') : null;

        $result = $tfidfService->checkSimilarity($pertanyaan, $threshold, $excludeId);

        $statusLabels = [
            'draf'     => 'Draf',
            'menunggu' => 'Menunggu Validasi',
            'revisi'   => 'Perlu Revisi',
            'terbit'   => 'Diterbitkan',
            'ditolak'  => 'Ditolak',
            'nonaktif' => 'Nonaktif',
        ];

        $formattedCandidates = [];
        foreach ($result['candidates'] as $candidate) {
            $faq = $candidate['faq'];
            $formattedCandidates[] = [
                'id'           => $faq->id,
                'pertanyaan'   => $faq->pertanyaan,
                'jawaban'      => Str::limit(strip_tags($faq->jawaban), 120),
                'status'       => $faq->status,
                'status_label' => $statusLabels[$faq->status] ?? ucfirst($faq->status),
                'score'        => $candidate['score'],
                'percentage'   => $candidate['percentage'],
                'categories'   => $faq->categories->pluck('nama')->toArray(),
            ];
        }

        $similarFaqData = null;
        if (!empty($result['similar_faq'])) {
            $sim = $result['similar_faq'];
            $similarFaqData = [
                'id'           => $sim->id,
                'pertanyaan'   => $sim->pertanyaan,
                'jawaban'      => Str::limit(strip_tags($sim->jawaban), 120),
                'status'       => $sim->status,
                'status_label' => $statusLabels[$sim->status] ?? ucfirst($sim->status),
                'categories'   => $sim->categories->pluck('nama')->toArray(),
            ];
        }

        return response()->json([
            'success'       => true,
            'has_checked'   => true,
            'highest_score' => $result['highest_score'],
            'percentage'    => $result['percentage'],
            'is_duplicate'  => $result['is_duplicate'],
            'similar_faq'   => $similarFaqData,
            'candidates'    => $formattedCandidates,
        ]);
    }

    /**
     * Perbarui informasi FAQ dan sinkronisasi multi-kategori (Hanya untuk draf/menunggu/revisi)
     */
    public function update(Request $request, Faq $faq, TfIdfService $tfidfService, FaqVersionService $versionService)
    {
        if ($faq->status === 'ditolak') {
            return redirect()->route('faqs.submissions', ['status' => 'ditolak'])
                ->withErrors(['error' => 'Pengajuan FAQ ini telah ditolak permanen oleh Validator dan tidak dapat direvisi atau diperbarui.']);
        }

        if (in_array($faq->status, ['terbit', 'nonaktif'], true)) {
            return redirect()->back()->withErrors([
                'error' => 'FAQ yang sudah diterbitkan atau dinonaktifkan bersifat permanen dan tidak dapat diedit. Silakan nonaktifkan FAQ lama lalu buat FAQ baru.'
            ]);
        }

        $request->validate([
            'pertanyaan'     => 'required|string|max:500',
            'jawaban'        => 'required|string',
            'file_lampiran'  => 'nullable|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,zip',
            'link_video'     => 'nullable|url|max:500',
            'hapus_file'     => 'nullable|boolean',
            'category_ids'   => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'category_id'    => 'nullable|exists:categories,id',
            'status'         => 'nullable|in:draf,menunggu,revisi,draft,pending',
            'action_type'    => 'nullable|in:draf,menunggu,ajukan_ulang,draft,pending,resubmit',
        ], [
            'pertanyaan.required' => 'Pertanyaan informasi wajib diisi.',
            'jawaban.required'    => 'Jawaban informasi wajib diisi.',
            'file_lampiran.max'   => 'Ukuran file lampiran maksimal 10 MB.',
            'file_lampiran.mimes' => 'Format file harus berupa PDF, Word, Excel, PowerPoint, Gambar, atau ZIP.',
            'link_video.url'      => 'Tautan video harus berupa URL yang valid (misal: https://www.youtube.com/watch?v=...).',
        ]);

        $categoryIds = $request->input('category_ids', []);
        if (empty($categoryIds) && $request->filled('category_id')) {
            $categoryIds = [$request->input('category_id')];
        }

        $oldStatus = $faq->status;
        $actionType = $request->input('action_type');
        $user = Auth::user();

        if (in_array($actionType, ['draf', 'draft'], true)) {
            $newStatus = 'draf';
        } elseif (in_array($actionType, ['ajukan_ulang', 'resubmit', 'menunggu', 'pending'], true)) {
            $newStatus = 'menunggu';
        } else {
            $reqStatus = $request->input('status', $oldStatus);
            $newStatus = match ($reqStatus) {
                'draft'   => 'draf',
                'pending' => 'menunggu',
                default   => $reqStatus,
            };
        }

        $filePath = $faq->file_lampiran;
        $originalFileName = $faq->file_nama_asli;

        if ($request->boolean('hapus_file')) {
            if ($faq->file_lampiran && Storage::disk('public')->exists($faq->file_lampiran)) {
                Storage::disk('public')->delete($faq->file_lampiran);
            }
            $filePath = null;
            $originalFileName = null;
        }

        if ($request->hasFile('file_lampiran')) {
            if ($faq->file_lampiran && Storage::disk('public')->exists($faq->file_lampiran)) {
                Storage::disk('public')->delete($faq->file_lampiran);
            }
            $file = $request->file('file_lampiran');
            $originalFileName = $file->getClientOriginalName();
            $filePath = $file->store('faqs', 'public');
        }

        $videoUrl = $request->filled('link_video') ? trim($request->input('link_video')) : null;
        // Setting Threshold
        $similarity = $tfidfService->checkSimilarity($request->pertanyaan, 0.60, $faq->id);

        $faq->update([
            'pertanyaan'     => $request->pertanyaan,
            'jawaban'        => $request->jawaban,
            'file_lampiran'  => $filePath,
            'file_nama_asli' => $originalFileName,
            'link_video'     => $videoUrl,
            'status'         => $newStatus,
        ]);

        if (!empty($categoryIds)) {
            $faq->categories()->sync($categoryIds);
        }

        $faq->duplicateLogs()->delete();
        if ($similarity['is_duplicate'] && !empty($similarity['similar_faq'])) {
            DuplicateLog::create([
                'faq_id'         => $faq->id,
                'similar_faq_id' => $similarity['similar_faq']->id,
                'score'          => $similarity['highest_score'],
                'checked_at'     => now(),
            ]);
        }

        $isRevision = $oldStatus === 'revisi' || ($faq->latestReview && $faq->latestReview->keputusan === 'revisi');
        if ($isRevision && $newStatus === 'menunggu') {
            $logMsg = $user->name . " merevisi dan mengajukan kembali FAQ ke Validator: \"{$faq->pertanyaan}\"";
            $successMsg = 'Informasi FAQ berhasil direvisi dan telah diajukan kembali ke antrean Validator!';
        } elseif ($newStatus === 'menunggu') {
            $logMsg = $user->name . " mengajukan FAQ untuk divalidasi: \"{$faq->pertanyaan}\"";
            $successMsg = 'Informasi FAQ berhasil diajukan dan sedang menunggu validasi!';
        } elseif ($newStatus === 'draf') {
            $logMsg = $user->name . " menyimpan draf informasi FAQ: \"{$faq->pertanyaan}\"";
            $successMsg = 'Draf informasi FAQ berhasil disimpan!';
        } else {
            $logMsg = $user->name . " memperbarui informasi FAQ: \"{$faq->pertanyaan}\"";
            $successMsg = 'Informasi FAQ berhasil diperbarui!';
        }

        ActivityLog::log($logMsg, 'faq');

        $changeType = ($isRevision && $newStatus === 'menunggu')
            ? 'direvisi'
            : ($newStatus === 'menunggu' && $oldStatus !== 'menunggu' ? 'diajukan' : 'diperbarui');
        $versionNote = match ($changeType) {
            'direvisi' => 'Revisi oleh ' . $user->name . ' dan diajukan kembali ke Validator',
            'diajukan' => 'Diajukan oleh ' . $user->name . ' untuk validasi',
            default    => 'Pembaruan isi FAQ oleh ' . $user->name,
        };
        $versionService->recordVersion($faq, $changeType, $versionNote, $user->id);

        return redirect()->route('faqs.submissions', ['status' => $newStatus])->with('success', $successMsg);
    }

    /**
     * Nonaktifkan FAQ: matikan FAQ yang sudah terbit (status -> nonaktif) beserta pencatatan waktu & pelaku
     */
    public function unpublish(Request $request, Faq $faq, FaqVersionService $versionService)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['data_entry', 'super_admin'])) {
            abort(403, 'Anda tidak memiliki hak akses untuk menonaktifkan FAQ ini.');
        }

        $faq->update([
            'status'         => 'nonaktif',
            'deactivated_at' => now(),
            'deactivated_by' => $user->id,
        ]);

        $versionService->recordVersion(
            $faq,
            'dinonaktifkan',
            'FAQ dinonaktifkan (diarsipkan) oleh ' . $user->name,
            $user->id
        );

        ActivityLog::log(
            $user->name . " menonaktifkan FAQ: \"{$faq->pertanyaan}\" (status: nonaktif)",
            'faq'
        );

        if ($request->input('create_replacement') === '1') {
            return redirect()->route('faqs.create', ['from_faq' => $faq->id])
                ->with('success', "FAQ lama \"{$faq->pertanyaan}\" telah dinonaktifkan. Silakan sesuaikan dan ajukan sebagai FAQ baru di bawah ini.");
        }

        return redirect()->route('faqs.submissions', ['status' => 'nonaktif'])
            ->with('success', "Informasi FAQ \"{$faq->pertanyaan}\" berhasil dinonaktifkan.");
    }

    /**
     * Hapus informasi FAQ (Tidak ada peran yang diperbolehkan menghapus FAQ yang sudah terbit/nonaktif)
     */
    public function destroy(Faq $faq)
    {
        $user = Auth::user();

        if (in_array($faq->status, ['terbit', 'nonaktif'], true)) {
            return redirect()->back()->withErrors([
                'error' => 'FAQ yang sudah diterbitkan atau dinonaktifkan tidak diperbolehkan untuk dihapus demi menjaga riwayat sistem.'
            ]);
        }

        if ($user->role !== 'super_admin' && (int) $faq->user_id !== (int) $user->id) {
            return redirect()->back()->withErrors([
                'error' => 'Anda tidak memiliki hak akses untuk menghapus draf FAQ ini.'
            ]);
        }

        $title = $faq->pertanyaan;
        $faq->categories()->detach();
        $faq->delete();

        ActivityLog::log(
            $user->name . " menghapus draf informasi FAQ: \"{$title}\"",
            'faq'
        );

        return redirect()->back()->with('success', 'Draf informasi FAQ berhasil dihapus.');
    }

    /**
     * Tampilkan riwayat pengajuan FAQ
     */
    public function history(Request $request)
    {
        $user = Auth::user();
        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $query = Faq::with(['categories', 'user', 'deactivatedByUser'])->latest();

        if ($user->role !== 'super_admin') {
            $query->where('user_id', $user->id);
        }

        $historyFaqs = $query->paginate($perPage)->withQueryString();
        $isSuperAdmin = $user->role === 'super_admin';

        return view('faqs.history', compact('historyFaqs', 'isSuperAdmin', 'perPage'));
    }

    /**
     * Unduh file lampiran FAQ secara aman.
     * Pengunjung publik hanya dapat mengunduh lampiran dari FAQ yang berstatus 'terbit'.
     */
    public function downloadAttachment(Request $request, Faq $faq)
    {
        if (!Auth::check() || $request->routeIs('skms.faq.download')) {
            abort_if($faq->status !== 'terbit', 404, 'Lampiran tidak tersedia.');
        }

        if (!$faq->file_lampiran || !Storage::disk('public')->exists($faq->file_lampiran)) {
            abort(404, 'File lampiran tidak ditemukan atau telah dihapus.');
        }

        $filename = $faq->file_nama_asli ?: basename($faq->file_lampiran);
        return Storage::disk('public')->download($faq->file_lampiran, $filename);
    }
}
