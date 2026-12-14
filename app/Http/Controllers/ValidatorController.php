<?php

namespace App\Http\Controllers;

use App\Mail\FaqAnsweredMail;
use App\Models\ActivityLog;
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
        $menungguValidasi = Faq::where('status', 'pending')->count();
        $disetujui        = Faq::where('status', 'published')->count();

        // Daftar terbaru: gabungan pending & published, 5 terakhir
        $daftarTerbaru = Faq::with(['categories', 'user', 'latestDuplicateLog.similarFaq'])
            ->whereIn('status', ['pending', 'published', 'rejected'])
            ->latest()
            ->take(5)
            ->get();

        return view('validator.dashboard', compact('menungguValidasi', 'disetujui', 'daftarTerbaru'));
    }

    /**
     * Daftar Antrean FAQ yang menunggu validasi (status = pending).
     */
    public function antrian(Request $request)
    {
        $search     = $request->query('search');
        $categoryId = $request->query('category_id');

        $query = Faq::with(['categories', 'user', 'reviews.user', 'latestDuplicateLog.similarFaq'])
            ->where('status', 'pending')
            ->latest();

        if ($search) {
            $query->where('pertanyaan', 'like', "%{$search}%");
        }

        if ($categoryId) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        $faqs       = $query->paginate(10)->withQueryString();
        $categories = \App\Models\Category::orderBy('nama', 'asc')->get();

        return view('validator.antrian', compact('faqs', 'categories', 'search', 'categoryId'));
    }

    /**
     * Daftar FAQ yang sudah disetujui (status = published) -> diarahkan ke Daftar Informasi (FAQs) terpadu.
     */
    public function disetujui(Request $request)
    {
        return redirect()->route('faqs.index', $request->query());
    }

    /**
     * Riwayat Validasi: hanya menampilkan FAQ yang sudah pernah divalidasi (published, rejected, inactive).
     * Dilengkapi filter "Semua Validator" vs "Validasi Saya" serta informasi Validator pemeriksa.
     */
    public function semuaFaq(Request $request)
    {
        $search     = $request->query('search');
        $status     = $request->query('status');
        $categoryId = $request->query('category_id');
        $scope      = $request->query('scope', 'all'); // 'all' | 'mine'

        $query = Faq::with(['categories', 'user', 'deactivatedByUser', 'latestReview.user', 'reviews.user'])
            ->whereIn('status', ['published', 'rejected', 'inactive'])
            ->latest('updated_at');

        if ($scope === 'mine') {
            $query->whereHas('reviews', function ($q) {
                $q->where('user_id', Auth::id());
            });
        }

        if ($search) {
            $query->where('pertanyaan', 'like', "%{$search}%");
        }

        if ($status && in_array($status, ['published', 'rejected', 'inactive'])) {
            $query->where('status', $status);
        }

        if ($categoryId) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        $faqs       = $query->paginate(10)->withQueryString();
        $categories = \App\Models\Category::orderBy('nama', 'asc')->get();

        return view('validator.semua_faq', compact('faqs', 'categories', 'search', 'status', 'categoryId', 'scope'));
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
     * Menyetujui FAQ: ubah status menjadi published, simpan review.
     */
    public function approve(Request $request, Faq $faq, FaqVersionService $versionService)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:1000',
        ]);

        // Simpan keputusan ke tabel reviews
        Review::create([
            'faq_id'    => $faq->id,
            'user_id'   => Auth::id(),
            'keputusan' => 'approved',
            'catatan'   => $request->input('catatan'),
        ]);

        // Ubah status FAQ menjadi published
        $faq->update(['status' => 'published']);

        $versionService->recordVersion(
            $faq,
            'approved',
            $request->filled('catatan')
                ? 'Disetujui & dipublikasikan (' . $request->input('catatan') . ')'
                : 'Disetujui & dipublikasikan oleh ' . Auth::user()->name,
            Auth::id()
        );

        ActivityLog::log(
            Auth::user()->name . " menyetujui FAQ: \"{$faq->pertanyaan}\"",
            'validasi'
        );

        // SKENARIO 1: Pemicu pengiriman email otomatis ke email kampus mahasiswa jika FAQ berasal dari pengajuan yang memiliki NRP
        $submissions = QuestionSubmission::where('faq_id', $faq->id)->get();
        foreach ($submissions as $sub) {
            $sub->update([
                'status' => 'answered',
                'note'   => 'Pertanyaan Anda telah resmi dijawab dan sudah dipublikasikan ke dalam repositori FAQ.',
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
            ->with('success', "FAQ \"{$faq->pertanyaan}\" berhasil disetujui dan dipublikasikan!");
    }

    /**
     * Mengajukan Revisi FAQ ke Data Entry (maksimal 2 kali per FAQ).
     * Status FAQ tetap 'pending' agar Data Entry dapat melakukan revisi.
     */
    public function revision(Request $request, Faq $faq, FaqVersionService $versionService)
    {
        $revisionCount = $faq->reviews()->where('keputusan', 'revision')->count();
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

        // Simpan keputusan ke tabel reviews
        Review::create([
            'faq_id'    => $faq->id,
            'user_id'   => Auth::id(),
            'keputusan' => 'revision',
            'catatan'   => $request->input('catatan'),
        ]);

        // Pastikan status FAQ tetap pending agar Data Entry melihatnya sebagai pending (perlu revisi)
        $faq->update(['status' => 'pending']);

        $ke = $revisionCount + 1;
        $versionService->recordVersion(
            $faq,
            'revised',
            "Permintaan revisi ke-{$ke} oleh " . Auth::user()->name . ": {$request->catatan}",
            Auth::id()
        );

        ActivityLog::log(
            Auth::user()->name . " mengajukan revisi ke-{$ke} untuk FAQ: \"{$faq->pertanyaan}\" (Catatan: {$request->catatan})",
            'validasi'
        );

        return redirect()->route('validator.antrian')
            ->with('success', "Permintaan revisi ke-{$ke} untuk FAQ \"{$faq->pertanyaan}\" telah dikirim ke Data Entry.");
    }

    /**
     * Menolak FAQ secara permanen: ubah status menjadi rejected, simpan review beserta alasan penolakan.
     * FAQ yang ditolak tidak dapat direvisi atau diajukan ulang oleh Data Entry.
     */
    public function reject(Request $request, Faq $faq, FaqVersionService $versionService)
    {
        $request->validate([
            'catatan' => 'required|string|min:5|max:1000',
        ], [
            'catatan.required' => 'Alasan penolakan wajib diisi saat menolak FAQ.',
            'catatan.min'      => 'Alasan penolakan minimal 5 karakter.',
            'catatan.max'      => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        // Simpan keputusan ke tabel reviews
        Review::create([
            'faq_id'    => $faq->id,
            'user_id'   => Auth::id(),
            'keputusan' => 'rejected',
            'catatan'   => $request->input('catatan'),
        ]);

        // Ubah status FAQ menjadi rejected (final, tidak dapat direvisi)
        $faq->update(['status' => 'rejected']);

        $versionService->recordVersion(
            $faq,
            'rejected',
            'Ditolak oleh ' . Auth::user()->name . ': ' . $request->catatan,
            Auth::id()
        );

        ActivityLog::log(
            Auth::user()->name . " menolak FAQ: \"{$faq->pertanyaan}\" (Alasan: {$request->catatan})",
            'validasi'
        );

        return redirect()->route('validator.antrian')
            ->with('success', "FAQ \"{$faq->pertanyaan}\" telah ditolak secara permanen dan tidak dapat direvisi kembali oleh Data Entry.");
    }
}
