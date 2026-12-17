<?php

namespace App\Http\Controllers;

use App\Mail\FaqAnsweredMail;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Faq;
use App\Models\QuestionSubmission;
use App\Models\Review;
use App\Services\FaqVersionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ValidatorController extends Controller
{
    /**
     * Dashboard Validator: ringkasan statistik + daftar terbaru.
     */
    public function dashboard()
    {
        $menungguValidasi = Faq::where('status', 'menunggu')->count();
        $disetujui        = Faq::where('status', 'terbit')->count();

        $daftarTerbaru = Faq::with(['categories', 'user', 'latestDuplicateLog.similarFaq'])
            ->whereIn('status', ['menunggu', 'terbit', 'revisi', 'ditolak'])
            ->latest()
            ->take(5)
            ->get();

        return view('validator.dashboard', compact('menungguValidasi', 'disetujui', 'daftarTerbaru'));
    }

    /**
     * Daftar Antrean FAQ yang menunggu validasi (status = menunggu).
     */
    public function antrian(Request $request)
    {
        $search     = $request->query('search');
        $categoryId = $request->query('category_id');
        $perPage    = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $query = Faq::with(['categories', 'user', 'reviews.user', 'latestDuplicateLog.similarFaq'])
            ->where('status', 'menunggu')
            ->latest();

        if ($search) {
            $query->where('pertanyaan', 'like', "%{$search}%");
        }

        if ($categoryId) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        $faqs       = $query->paginate($perPage)->withQueryString();
        $categories = Category::orderBy('nama', 'asc')->get();

        return view('validator.antrian', compact('faqs', 'categories', 'search', 'categoryId', 'perPage'));
    }

    /**
     * Daftar FAQ yang sudah disetujui (status = terbit) -> diarahkan ke Daftar Informasi terpadu.
     */
    public function disetujui(Request $request)
    {
        return redirect()->route('faqs.index', $request->query());
    }

    /**
     * Riwayat Validasi: menampilkan FAQ yang sudah pernah divalidasi (terbit, revisi, ditolak, nonaktif).
     */
    public function semuaFaq(Request $request)
    {
        $search     = $request->query('search');
        $status     = $request->query('status');
        $categoryId = $request->query('category_id');
        $scope      = $request->query('scope', 'all');
        $perPage    = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        // Pemetaan alias lama jika masih ada bookmark
        $statusMap = [
            'published' => 'terbit',
            'rejected'  => 'ditolak',
            'inactive'  => 'nonaktif',
            'revision'  => 'revisi',
        ];
        if ($status && isset($statusMap[$status])) {
            $status = $statusMap[$status];
        }

        $query = Faq::with(['categories', 'user', 'deactivatedByUser', 'latestReview.user', 'reviews.user'])
            ->whereIn('status', ['terbit', 'revisi', 'ditolak', 'nonaktif'])
            ->latest('updated_at');

        if ($scope === 'mine') {
            $query->whereHas('reviews', function ($q) {
                $q->where('user_id', Auth::id());
            });
        }

        if ($search) {
            $query->where('pertanyaan', 'like', "%{$search}%");
        }

        if ($status && in_array($status, ['terbit', 'revisi', 'ditolak', 'nonaktif'], true)) {
            $query->where('status', $status);
        }

        if ($categoryId) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        $faqs       = $query->paginate($perPage)->withQueryString();
        $categories = Category::orderBy('nama', 'asc')->get();

        return view('validator.semua_faq', compact('faqs', 'categories', 'search', 'status', 'categoryId', 'scope', 'perPage'));
    }

    /**
     * Tampilkan detail satu FAQ beserta riwayat review.
     */
    public function show(Faq $faq, FaqVersionService $versionService)
    {
        $faq->load(['categories', 'user', 'parentFaq', 'reviews.user', 'latestDuplicateLog.similarFaq.categories']);
        $versionHistory = $versionService->getStaffVersionHistory($faq);
        return view('validator.detail', compact('faq', 'versionHistory'));
    }

    /**
     * Pastikan pemisahan wewenang (Separation of Duties) & status FAQ masih menunggu validasi.
     */
    private function guardValidationAction(Faq $faq): ?\Illuminate\Http\RedirectResponse
    {
        if ($faq->status !== 'menunggu') {
            return redirect()->route('validator.faq.show', $faq->id)
                ->withErrors(['catatan' => 'FAQ ini tidak sedang berada dalam antrean menunggu validasi.']);
        }

        if (Auth::user()->role !== 'super_admin' && (int) $faq->user_id === (int) Auth::id()) {
            return redirect()->route('validator.faq.show', $faq->id)
                ->withErrors(['catatan' => 'Pemisahan wewenang: Anda tidak dapat memvalidasi pengajuan FAQ yang Anda buat sendiri.']);
        }

        return null;
    }

    /**
     * Menyetujui FAQ: ubah status menjadi terbit, simpan review.
     */
    public function approve(Request $request, Faq $faq, FaqVersionService $versionService)
    {
        if ($resp = $this->guardValidationAction($faq)) {
            return $resp;
        }

        $request->validate([
            'catatan' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'faq_id'    => $faq->id,
            'user_id'   => Auth::id(),
            'keputusan' => 'disetujui',
            'catatan'   => $request->input('catatan'),
        ]);

        $faq->update(['status' => 'terbit']);

        $versionService->recordVersion(
            $faq,
            'disetujui',
            $request->filled('catatan')
                ? 'Disetujui & diterbitkan (' . $request->input('catatan') . ')'
                : 'Disetujui & diterbitkan oleh ' . Auth::user()->name,
            Auth::id()
        );

        ActivityLog::log(
            Auth::user()->name . ' menyetujui FAQ',
            'validasi',
            null,
            $faq->id
        );

        $submissions = QuestionSubmission::where('faq_id', $faq->id)->get();
        foreach ($submissions as $sub) {
            $sub->update([
                'status' => 'terjawab',
                'note'   => 'Pertanyaan Anda telah resmi dijawab dan sudah diterbitkan ke dalam repositori FAQ.',
            ]);

            if (!empty($sub->nrp)) {
                $recipientEmail = $sub->student_email;
                try {
                    Mail::to($recipientEmail)->send(new FaqAnsweredMail($sub, $faq, 'new_faq'));
                    Log::info("Email notifikasi FAQ baru disetujui berhasil dikirim ke {$recipientEmail} untuk Tiket #{$sub->id}");
                } catch (\Throwable $e) {
                    Log::error("Gagal mengirim email notifikasi FAQ baru ke {$recipientEmail} untuk Tiket #{$sub->id}: " . $e->getMessage());
                }
            }
        }

        return redirect()->route('validator.antrian')
            ->with('success', "FAQ \"{$faq->pertanyaan}\" berhasil disetujui dan diterbitkan!");
    }

    /**
     * Mengajukan Revisi FAQ ke Data Entry (maksimal 2 kali per FAQ).
     * Status FAQ diubah menjadi 'revisi' agar keluar dari antrean Validator dan masuk ke daftar revisi Data Entry.
     */
    public function revision(Request $request, Faq $faq, FaqVersionService $versionService)
    {
        if ($resp = $this->guardValidationAction($faq)) {
            return $resp;
        }

        $revisionCount = $faq->reviews()->where('keputusan', 'revisi')->count();
        if ($revisionCount >= 2) {
            return redirect()->route('validator.faq.show', $faq->id)
                ->withErrors(['catatan' => 'Batas maksimal revisi (2 kali) telah tercapai. FAQ ini hanya dapat disetujui atau ditolak.']);
        }

        $request->validate([
            'catatan' => 'required|string|min:5|max:1000',
        ], [
            'catatan.required' => 'Deskripsi revisi wajib diisi agar Data Entry mengetahui bagian yang perlu diperbaiki.',
            'catatan.min'      => 'Deskripsi revisi minimal 5 karakter.',
            'catatan.max'      => 'Deskripsi revisi maksimal 1000 karakter.',
        ]);

        Review::create([
            'faq_id'    => $faq->id,
            'user_id'   => Auth::id(),
            'keputusan' => 'revisi',
            'catatan'   => $request->input('catatan'),
        ]);

        $faq->update(['status' => 'revisi']);

        $ke = $revisionCount + 1;
        $versionService->recordVersion(
            $faq,
            'direvisi',
            "Permintaan revisi ke-{$ke} oleh " . Auth::user()->name . ": {$request->catatan}",
            Auth::id()
        );

        ActivityLog::log(
            Auth::user()->name . " mengajukan revisi ke-{$ke} FAQ (Catatan: {$request->catatan})",
            'validasi',
            null,
            $faq->id
        );

        return redirect()->route('validator.antrian')
            ->with('success', "Permintaan revisi ke-{$ke} untuk FAQ \"{$faq->pertanyaan}\" telah dikirim ke Data Entry.");
    }

    /**
     * Menolak FAQ secara permanen: ubah status menjadi ditolak, simpan review,
     * dan lepaskan tautan tiket mahasiswa yang masih menunggu agar tiket tidak menggantung.
     */
    public function reject(Request $request, Faq $faq, FaqVersionService $versionService)
    {
        if ($resp = $this->guardValidationAction($faq)) {
            return $resp;
        }

        $request->validate([
            'catatan' => 'required|string|min:5|max:1000',
        ], [
            'catatan.required' => 'Alasan penolakan wajib diisi saat menolak FAQ.',
            'catatan.min'      => 'Alasan penolakan minimal 5 karakter.',
            'catatan.max'      => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        Review::create([
            'faq_id'    => $faq->id,
            'user_id'   => Auth::id(),
            'keputusan' => 'ditolak',
            'catatan'   => $request->input('catatan'),
        ]);

        $faq->update(['status' => 'ditolak']);

        // Lepaskan tiket mahasiswa yang masih menunggu agar tidak menunjuk ke FAQ yang ditolak permanen
        QuestionSubmission::where('faq_id', $faq->id)
            ->where('status', 'menunggu')
            ->update([
                'faq_id' => null,
                'note'   => "Draf FAQ #{$faq->id} yang sebelumnya diajukan untuk tiket ini ditolak Validator ({$request->catatan}). Silakan tindak lanjuti kembali tiket ini.",
            ]);

        $versionService->recordVersion(
            $faq,
            'ditolak',
            'Ditolak oleh ' . Auth::user()->name . ': ' . $request->catatan,
            Auth::id()
        );

        ActivityLog::log(
            Auth::user()->name . " menolak FAQ (Alasan: {$request->catatan})",
            'validasi',
            null,
            $faq->id
        );

        return redirect()->route('validator.antrian')
            ->with('success', "FAQ \"{$faq->pertanyaan}\" telah ditolak secara permanen.");
    }
}
