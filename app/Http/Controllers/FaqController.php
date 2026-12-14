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
     * Tampilkan daftar informasi FAQs (khusus informasi yang sudah dipublikasikan)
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
            ->where('status', 'published')
            ->latest();

        // Filter berdasarkan pencarian pertanyaan
        if ($search) {
            $query->where('pertanyaan', 'like', "%{$search}%");
        }

        // Filter berdasarkan kategori (Many-to-Many)
        if ($categoryId) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        // Paginate berdasarkan preferensi pengguna (default: 10)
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

        // Filter berdasarkan pencarian pertanyaan
        if ($search) {
            $query->where('pertanyaan', 'like', "%{$search}%");
        }

        // Filter berdasarkan kategori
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
     * Tampilkan halaman kelola pengajuan & draf FAQ (Semua Status: Draft, Pending, Rejected, Published)
     */
    public function submissions(Request $request)
    {
        $status = $request->query('status'); // draft, pending, rejected, published, atau all
        $categoryId = $request->query('category_id');
        $search = $request->query('search');
        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        // Hitung total untuk badge tab filter
        $countDraft = Faq::where('status', 'draft')->count();
        $countPending = Faq::where('status', 'pending')->count();
        $countRejected = Faq::where('status', 'rejected')->count();
        $countPublished = Faq::where('status', 'published')->count();
        $countInactive = Faq::where('status', 'inactive')->count();
        $countAll = $countDraft + $countPending + $countRejected + $countPublished + $countInactive;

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

        if ($status && in_array($status, ['draft', 'pending', 'rejected', 'published', 'inactive'])) {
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
     * Tampilkan halaman detail penuh satu FAQ beserta jejak pembuatan, validasi, duplikasi, penonaktifan, dan riwayat versi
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
     * Tampilkan halaman formulir edit / revisi FAQ (Hanya untuk FAQ yang belum pernah terbit/nonaktif)
     */
    public function edit(Faq $faq)
    {
        if ($faq->status === 'rejected') {
            return redirect()->route('faqs.submissions', ['status' => 'rejected'])
                ->withErrors(['error' => 'Pengajuan FAQ ini telah ditolak oleh validator dan tidak dapat direvisi atau diajukan ulang.']);
        }

        if (in_array($faq->status, ['published', 'inactive'])) {
            return redirect()->route('faqs.submissions', ['status' => $faq->status])
                ->withErrors(['error' => 'FAQ yang sudah dipublikasikan atau dinonaktifkan tidak dapat diedit. Silakan nonaktifkan FAQ lama lalu buat pengajuan FAQ baru.']);
        }

        $faq->load(['categories', 'latestReview.user']);
        $categories = Category::orderBy('nama', 'asc')->get();
        return view('faqs.edit', compact('faq', 'categories'));
    }

    /**
     * Simpan informasi FAQ baru (Mendukung Multi-Kategori, Deteksi TF-IDF, & Riwayat Versi)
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
            'action_type'    => 'nullable|in:draft,pending',
        ], [
            'pertanyaan.required' => 'Pertanyaan informasi wajib diisi.',
            'jawaban.required'    => 'Jawaban informasi wajib diisi.',
            'file_lampiran.max'   => 'Ukuran file lampiran maksimal 10 MB.',
            'file_lampiran.mimes' => 'Format file harus berupa PDF, Word, Excel, PowerPoint, Gambar, atau ZIP.',
            'link_video.url'      => 'Tautan video harus berupa URL yang valid (misal: https://www.youtube.com/watch?v=...).',
        ]);

        // Ambil array category_ids atau fallback ke single category_id
        $categoryIds = $request->input('category_ids', []);
        if (empty($categoryIds) && $request->filled('category_id')) {
            $categoryIds = [$request->input('category_id')];
        }

        if (empty($categoryIds)) {
            return redirect()->back()->withErrors([
                'category_ids' => 'Pilih minimal satu kategori informasi.'
            ])->withInput();
        }

        $status = $request->input('action_type', 'draft');
        if (!in_array($status, ['draft', 'pending'])) {
            $status = 'draft';
        }

        // Simpan file lampiran jika diunggah
        $filePath = null;
        $originalFileName = null;
        if ($request->hasFile('file_lampiran')) {
            $file = $request->file('file_lampiran');
            $originalFileName = $file->getClientOriginalName();
            $filePath = $file->store('faqs', 'public');
        }

        $videoUrl = $request->filled('link_video') ? trim($request->input('link_video')) : null;

        // Jalankan perbandingan teks pertanyaan dengan repositori FAQ via TF-IDF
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

        // Hubungkan banyak kategori ke FAQ (Pivot table category_faq)
        $faq->categories()->sync($categoryIds);

        // Catat snapshot versi awal ke tabel faq_versions
        $versionService->recordVersion(
            $faq,
            $parentFaq ? 'replaced' : 'created',
            $parentFaq
                ? "Versi pengganti dibuat dari FAQ #{$parentFaq->id}"
                : ($status === 'pending' ? 'FAQ dibuat dan langsung diajukan ke Validator' : 'Draf FAQ awal dibuat')
        );

        // Catat ke tabel duplicate_logs hanya jika terdeteksi duplikasi (skor >= threshold 60%)
        if ($similarity['is_duplicate'] && !empty($similarity['similar_faq'])) {
            DuplicateLog::create([
                'faq_id'         => $faq->id,
                'similar_faq_id' => $similarity['similar_faq']->id,
                'score'          => $similarity['highest_score'],
                'checked_at'     => now(),
            ]);
        }

        $statusLabel = $status === 'pending' ? 'dikirim untuk validasi' : 'disimpan sebagai draft';
        $logMessage = Auth::user()->name . " menambahkan informasi baru: \"{$faq->pertanyaan}\" ({$statusLabel})";
        if ($similarity['is_duplicate'] && !empty($similarity['similar_faq'])) {
            $logMessage .= " [Peringatan TF-IDF: Kemiripan {$similarity['percentage']} dengan FAQ #{$similarity['similar_faq']->id}]";
        }

        ActivityLog::log($logMessage, 'faq');

        // Jika FAQ baru ini dibuat dari Tiket Pertanyaan Mahasiswa (SB-028), tautkan otomatis
        if ($request->filled('from_ticket_id')) {
            $ticket = QuestionSubmission::find($request->input('from_ticket_id'));
            if ($ticket) {
                $isPublished = $faq->status === 'published';

                $ticket->update([
                    'faq_id'  => $faq->id,
                    'user_id' => Auth::id(),
                    'note'    => null,
                    'status'  => $isPublished ? 'answered' : 'pending',
                ]);

                // Jika status langsung published (misal oleh Super Admin) dan mahasiswa mencantumkan NRP, picu email
                if ($isPublished && !empty($ticket->nrp)) {
                    try {
                        \Illuminate\Support\Facades\Mail::to($ticket->student_email)->send(new \App\Mail\FaqAnsweredMail($ticket, $faq, 'new_faq'));
                        \Illuminate\Support\Facades\Log::info("Email notifikasi FAQ baru langsung terbit dikirim ke {$ticket->student_email} untuk Tiket #{$ticket->id}");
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

        $message = $status === 'pending'
            ? 'Informasi baru berhasil diajukan dan sedang menunggu validasi!'
            : 'Draft informasi baru berhasil disimpan!';

        return redirect()->route('faqs.submissions', ['status' => $status])->with('success', $message);
    }

    /**
     * Memeriksa kemiripan teks pertanyaan dengan repositori FAQ via TF-IDF & Cosine Similarity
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

        $threshold = (float) $request->input('threshold', 0.60);
        $excludeId = $request->input('exclude_id') ? (int) $request->input('exclude_id') : null;

        $result = $tfidfService->checkSimilarity($pertanyaan, $threshold, $excludeId);

        $formattedCandidates = [];
        foreach ($result['candidates'] as $candidate) {
            $faq = $candidate['faq'];
            $formattedCandidates[] = [
                'id'          => $faq->id,
                'pertanyaan'  => $faq->pertanyaan,
                'jawaban'     => Str::limit(strip_tags($faq->jawaban), 120),
                'status'      => $faq->status,
                'status_label'=> [
                    'draft'     => 'Draft',
                    'pending'   => 'Menunggu Validasi',
                    'published' => 'Dipublikasikan',
                    'rejected'  => 'Ditolak',
                ][$faq->status] ?? ucfirst($faq->status),
                'score'       => $candidate['score'],
                'percentage'  => $candidate['percentage'],
                'categories'  => $faq->categories->pluck('nama')->toArray(),
            ];
        }

        $similarFaqData = null;
        if (!empty($result['similar_faq'])) {
            $sim = $result['similar_faq'];
            $similarFaqData = [
                'id'          => $sim->id,
                'pertanyaan'  => $sim->pertanyaan,
                'jawaban'     => Str::limit(strip_tags($sim->jawaban), 120),
                'status'      => $sim->status,
                'status_label'=> [
                    'draft'     => 'Draft',
                    'pending'   => 'Menunggu Validasi',
                    'published' => 'Dipublikasikan',
                    'rejected'  => 'Ditolak',
                ][$sim->status] ?? ucfirst($sim->status),
                'categories'  => $sim->categories->pluck('nama')->toArray(),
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
     * Perbarui informasi FAQ dan sinkronisasi multi-kategori (Hanya untuk draf/pending/rejected yang belum terbit)
     */
    public function update(Request $request, Faq $faq, TfIdfService $tfidfService, FaqVersionService $versionService)
    {
        if ($faq->status === 'rejected') {
            return redirect()->route('faqs.submissions', ['status' => 'rejected'])
                ->withErrors(['error' => 'Pengajuan FAQ ini telah ditolak oleh validator dan tidak dapat direvisi atau diperbarui.']);
        }

        if (in_array($faq->status, ['published', 'inactive'])) {
            return redirect()->back()->withErrors([
                'error' => 'FAQ yang sudah dipublikasikan atau dinonaktifkan bersifat permanen dan tidak dapat diedit. Silakan nonaktifkan FAQ lama lalu buat FAQ baru.'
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
            'status'         => 'nullable|in:draft,pending,rejected',
            'action_type'    => 'nullable|in:draft,pending,resubmit',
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

        // Alur penentuan status baru:
        if ($actionType === 'draft') {
            $newStatus = 'draft';
        } elseif ($actionType === 'resubmit' || $actionType === 'pending') {
            $newStatus = 'pending';
        } else {
            $newStatus = $request->input('status', $oldStatus);
        }

        // Pengelolaan file lampiran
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

        // Jalankan pengecekan ulang TF-IDF (kecualikan FAQ yang sedang diedit ini)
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

        // Sinkronisasi catatan duplicate_logs terbaru untuk FAQ ini
        $faq->duplicateLogs()->delete();
        if ($similarity['is_duplicate'] && !empty($similarity['similar_faq'])) {
            DuplicateLog::create([
                'faq_id'         => $faq->id,
                'similar_faq_id' => $similarity['similar_faq']->id,
                'score'          => $similarity['highest_score'],
                'checked_at'     => now(),
            ]);
        }

        $isRevision = $faq->latestReview && in_array($faq->latestReview->keputusan, ['revision', 'rejected']);
        if ($isRevision && $newStatus === 'pending') {
            $logMsg = $user->name . " merevisi dan mengajukan kembali FAQ ke Validator: \"{$faq->pertanyaan}\"";
            $successMsg = 'Informasi FAQ berhasil direvisi dan telah diajukan kembali ke antrean Validator!';
        } elseif ($newStatus === 'pending') {
            $logMsg = $user->name . " mengajukan FAQ untuk divalidasi: \"{$faq->pertanyaan}\"";
            $successMsg = 'Informasi FAQ berhasil diajukan dan sedang menunggu validasi!';
        } elseif ($newStatus === 'draft') {
            $logMsg = $user->name . " menyimpan draf informasi FAQ: \"{$faq->pertanyaan}\"";
            $successMsg = 'Draf informasi FAQ berhasil disimpan!';
        } else {
            $logMsg = $user->name . " memperbarui informasi FAQ: \"{$faq->pertanyaan}\"";
            $successMsg = 'Informasi FAQ berhasil diperbarui!';
        }

        ActivityLog::log($logMsg, 'faq');

        // Rekam snapshot versi baru ke tabel faq_versions
        $changeType = ($isRevision && $newStatus === 'pending')
            ? 'revised'
            : ($newStatus === 'pending' && $oldStatus !== 'pending' ? 'submitted' : 'updated');
        $versionNote = match ($changeType) {
            'revised'   => 'Revisi oleh ' . $user->name . ' dan diajukan kembali ke Validator',
            'submitted' => 'Diajukan oleh ' . $user->name . ' untuk validasi',
            default     => 'Pembaruan isi FAQ oleh ' . $user->name,
        };
        $versionService->recordVersion($faq, $changeType, $versionNote, $user->id);

        return redirect()->route('faqs.submissions', ['status' => $newStatus])->with('success', $successMsg);
    }

    /**
     * Nonaktifkan FAQ: matikan FAQ yang sudah terbit (status -> inactive) beserta pencatatan waktu & pelaku
     */
    public function unpublish(Request $request, Faq $faq, FaqVersionService $versionService)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['data_entry', 'super_admin'])) {
            abort(403, 'Anda tidak memiliki hak akses untuk menonaktifkan FAQ ini.');
        }

        $faq->update([
            'status'         => 'inactive',
            'deactivated_at' => now(),
            'deactivated_by' => $user->id,
        ]);

        $versionService->recordVersion(
            $faq,
            'deactivated',
            'FAQ dinonaktifkan (diarsipkan) oleh ' . $user->name,
            $user->id
        );

        ActivityLog::log(
            $user->name . " menonaktifkan FAQ: \"{$faq->pertanyaan}\" (status: nonaktif)",
            'faq'
        );

        // Jika pengguna memilih "Nonaktifkan & Buat FAQ Baru", arahkan langsung ke form create dengan prefill
        if ($request->input('create_replacement') === '1') {
            return redirect()->route('faqs.create', ['from_faq' => $faq->id])
                ->with('success', "FAQ lama \"{$faq->pertanyaan}\" telah dinonaktifkan. Silakan sesuaikan dan ajukan sebagai FAQ baru di bawah ini.");
        }

        return redirect()->route('faqs.submissions', ['status' => 'inactive'])
            ->with('success', "Informasi FAQ \"{$faq->pertanyaan}\" berhasil dinonaktifkan.");
    }

    /**
     * Hapus informasi FAQ (Tidak ada peran yang diperbolehkan menghapus FAQ yang sudah terbit/nonaktif)
     */
    public function destroy(Faq $faq)
    {
        $user = Auth::user();

        if (in_array($faq->status, ['published', 'inactive'])) {
            return redirect()->back()->withErrors([
                'error' => 'FAQ yang sudah dipublikasikan atau dinonaktifkan tidak diperbolehkan untuk dihapus demi menjaga riwayat sistem.'
            ]);
        }

        // Keamanan untuk draf/pending/rejected: Hanya Super Admin atau pembuat FAQ yang berhak menghapus
        if ($user->role !== 'super_admin' && $faq->user_id !== $user->id) {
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
     * Super Admin dapat melihat seluruh riwayat; Data Entry hanya melihat miliknya sendiri
     */
    public function history()
    {
        $user = Auth::user();

        $query = Faq::with(['categories', 'user', 'deactivatedByUser'])->latest();

        // Super Admin melihat semua; Data Entry hanya melihat miliknya sendiri
        if ($user->role !== 'super_admin') {
            $query->where('user_id', $user->id);
        }

        $historyFaqs = $query->paginate(15);
        $isSuperAdmin = $user->role === 'super_admin';

        return view('faqs.history', compact('historyFaqs', 'isSuperAdmin'));
    }

    /**
     * Unduh file lampiran FAQ secara aman
     */
    public function downloadAttachment(Faq $faq)
    {
        if (!$faq->file_lampiran || !Storage::disk('public')->exists($faq->file_lampiran)) {
            abort(404, 'File lampiran tidak ditemukan atau telah dihapus.');
        }

        $filename = $faq->file_nama_asli ?: basename($faq->file_lampiran);
        return Storage::disk('public')->download($faq->file_lampiran, $filename);
    }
}
