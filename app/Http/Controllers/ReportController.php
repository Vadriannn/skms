<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Faculty;
use App\Models\Faq;
use App\Models\QuestionSubmission;
use App\Models\Search;
use App\Models\StudyProgram;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Border;
use OpenSpout\Common\Entity\Style\BorderPart;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\CellVerticalAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;

class ReportController extends Controller
{
    /**
     * Unduh Buku Panduan FAQ Resmi (PDF) berisi seluruh FAQ berstatus published.
     * Dapat difilter per kategori atau kata kunci pencarian.
     */
    public function faqGuidebookPdf(Request $request)
    {
        $categoryId = $request->query('category_id');
        $search = trim((string) $request->query('search', ''));

        $query = Faq::with(['categories', 'user'])
            ->where('status', 'terbit')
            ->orderBy('pertanyaan');

        $selectedCategoryName = 'Semua Kategori';
        if ($categoryId) {
            $selectedCat = Category::find($categoryId);
            if ($selectedCat) {
                $selectedCategoryName = $selectedCat->nama;
            }
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        if ($search !== '') {
            $query->where('pertanyaan', 'like', "%{$search}%");
        }

        $faqs = $query->get();

        // Kelompokkan FAQ berdasarkan kategori yang dipilih (atau kategori utama pertama)
        $groupedFaqs = $faqs->groupBy(function (Faq $faq) use ($categoryId, $selectedCategoryName) {
            if ($categoryId) {
                return $selectedCategoryName;
            }
            return $faq->categories->first()?->nama ?? 'Umum / Tanpa Kategori';
        })->sortKeys();

        $generatedAt = now();
        $printedBy = Auth::user()?->name ?? 'Staf SKMS';

        ActivityLog::log(
            "{$printedBy} mengunduh Buku Panduan FAQ (PDF)" . ($categoryId ? " [Kategori: {$selectedCategoryName}]" : ''),
            'umum'
        );

        $pdf = Pdf::loadView('reports.faq_guidebook_pdf', [
            'groupedFaqs'          => $groupedFaqs,
            'totalFaqs'            => $faqs->count(),
            'selectedCategoryName' => $selectedCategoryName,
            'search'               => $search,
            'generatedAt'          => $generatedAt,
            'printedBy'            => $printedBy,
        ])->setPaper('a4', 'portrait');

        $filename = 'buku-panduan-faq-skms-' . $generatedAt->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Unduh Rekapitulasi Data SKMS dalam format Excel (.xlsx) multi-sheet:
     * 1. Ringkasan Eksekutif
     * 2. Rekapitulasi FAQ
     * 3. Rekap per Kategori
     * 4. Tiket Pertanyaan Mahasiswa
     */
    public function recapExcel(Request $request)
    {
        $categoryId = $request->query('category_id');
        $status     = $request->query('status');
        $search     = trim((string) $request->query('search', ''));

        $faqQuery = Faq::with(['categories', 'user', 'deactivatedByUser'])->latest();
        if ($categoryId) {
            $faqQuery->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }
        $statusMap = [
            'draft'     => 'draf',
            'pending'   => 'menunggu',
            'revision'  => 'revisi',
            'published' => 'terbit',
            'rejected'  => 'ditolak',
            'inactive'  => 'nonaktif',
        ];
        if ($status && isset($statusMap[$status])) {
            $status = $statusMap[$status];
        }
        if ($status && in_array($status, ['draf', 'menunggu', 'revisi', 'terbit', 'ditolak', 'nonaktif'], true)) {
            $faqQuery->where('status', $status);
        }
        if ($search !== '') {
            $faqQuery->where('pertanyaan', 'like', "%{$search}%");
        }

        $faqs = $faqQuery->get();
        $categories = Category::with(['faqs'])->orderBy('nama')->get();
        $tickets = QuestionSubmission::with(['faq', 'user'])->latest()->get();

        $generatedAt = now();
        $exportedBy = Auth::user()?->name ?? 'Staf SKMS';

        ActivityLog::log(
            "{$exportedBy} mengunduh Rekapitulasi Data SKMS (Excel .xlsx)",
            'umum'
        );

        $tempDir = storage_path('app/temp');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $filename = 'rekapitulasi-data-skms-' . $generatedAt->format('Y-m-d_His') . '.xlsx';
        $tempPath = $tempDir . DIRECTORY_SEPARATOR . $filename;

        $border = new Border(
            new BorderPart(Border::TOP, Color::rgb(226, 217, 218), Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::RIGHT, Color::rgb(226, 217, 218), Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::BOTTOM, Color::rgb(226, 217, 218), Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::LEFT, Color::rgb(226, 217, 218), Border::WIDTH_THIN, Border::STYLE_SOLID)
        );

        $titleStyle = (new Style())
            ->setFontBold()
            ->setFontSize(14)
            ->setFontColor(Color::rgb(139, 13, 24));

        $subTitleStyle = (new Style())
            ->setFontSize(10)
            ->setFontColor(Color::rgb(107, 91, 93));

        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontSize(10.5)
            ->setFontColor(Color::WHITE)
            ->setBackgroundColor(Color::rgb(139, 13, 24))
            ->setCellAlignment(CellAlignment::LEFT)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
            ->setBorder($border);

        $cellStyle = (new Style())
            ->setFontSize(10)
            ->setCellVerticalAlignment(CellVerticalAlignment::TOP)
            ->setShouldWrapText()
            ->setBorder($border);

        $zebraStyle = (new Style())
            ->setFontSize(10)
            ->setBackgroundColor(Color::rgb(253, 248, 248))
            ->setCellVerticalAlignment(CellVerticalAlignment::TOP)
            ->setShouldWrapText()
            ->setBorder($border);

        $options = new Options();
        $options->setTempFolder($tempDir);
        $writer = new Writer($options);
        $writer->openToFile($tempPath);

        // ── SHEET 1: Ringkasan Eksekutif ──────────────────────────────────────
        $sheet1 = $writer->getCurrentSheet();
        $sheet1->setName('Ringkasan Eksekutif');
        $sheet1->setColumnWidth(36, 1);
        $sheet1->setColumnWidth(24, 2);
        $sheet1->setColumnWidth(42, 3);

        $writer->addRow(Row::fromValues(['REKAPITULASI DATA SKMS (STUDENT KNOWLEDGE MANAGEMENT SYSTEM)'], $titleStyle));
        $writer->addRow(Row::fromValues(['Tanggal Ekspor: ' . $generatedAt->format('d M Y H:i:s') . ' WIB | Diunduh oleh: ' . $exportedBy], $subTitleStyle));
        $writer->addRow(Row::fromValues([]));
        $writer->addRow(Row::fromValues(['Indikator / Metrik', 'Jumlah', 'Keterangan'], $headerStyle));

        $allFaqsCount   = Faq::count();
        $publishedCount = Faq::where('status', 'terbit')->count();
        $pendingCount   = Faq::where('status', 'menunggu')->count();
        $revisionCount  = Faq::where('status', 'revisi')->count();
        $draftCount     = Faq::where('status', 'draf')->count();
        $rejectedCount  = Faq::where('status', 'ditolak')->count();
        $inactiveCount  = Faq::where('status', 'nonaktif')->count();
        $totalViews     = (int) Faq::sum('views');
        $totalHelpful   = (int) Faq::sum('helpful');
        $totalNotHelp   = (int) Faq::sum('not_helpful');
        $totalFeedback  = $totalHelpful + $totalNotHelp;
        $helpfulRatio   = $totalFeedback > 0 ? round(($totalHelpful / $totalFeedback) * 100, 1) . '%' : '0%';

        $summaryRows = [
            ['Total Seluruh FAQ', $allFaqsCount, 'Seluruh status informasi di repositori'],
            ['FAQ Diterbitkan', $publishedCount, 'Tampil di Portal Mahasiswa & Buku Panduan'],
            ['FAQ Menunggu Validasi', $pendingCount, 'Dalam antrean tinjauan Validator'],
            ['FAQ Perlu Revisi', $revisionCount, 'Dikembalikan Validator untuk diperbaiki Penyusun Informasi'],
            ['FAQ Draf', $draftCount, 'Belum diajukan ke Validator'],
            ['FAQ Ditolak', $rejectedCount, 'Ditolak secara permanen oleh Validator'],
            ['FAQ Nonaktif', $inactiveCount, 'Diarsipkan / tidak lagi tampil di portal'],
            ['Total Kunjungan / Dilihat', $totalViews, 'Akumulasi pembacaan FAQ oleh mahasiswa'],
            ['Total Suara Membantu', $totalHelpful, 'Respon positif mahasiswa'],
            ['Total Suara Tidak Membantu', $totalNotHelp, 'Respon negatif mahasiswa'],
            ['Tingkat Kepuasan Keseluruhan', $helpfulRatio, 'Rasio suara Membantu dibanding total umpan balik'],
            ['Total Kategori Informasi', $categories->count(), 'Taksonomi topik FAQ'],
            ['Total Tiket Pertanyaan Mahasiswa', $tickets->count(), 'Menunggu: ' . $tickets->where('status', 'menunggu')->count() . ', Terjawab: ' . $tickets->where('status', 'terjawab')->count()],
            ['Total Pencarian Portal Mahasiswa', Search::count(), 'Rekaman kata kunci pencarian mahasiswa'],
        ];

        if (Auth::user()?->role === 'super_admin') {
            $summaryRows[] = ['Total Akun Staf Sistem', User::count(), 'Aktif: ' . User::where('is_active', true)->count() . ', Nonaktif: ' . User::where('is_active', false)->count()];
            $summaryRows[] = ['Total Fakultas & Program Studi', Faculty::count() . ' / ' . StudyProgram::count(), 'Fakultas / Program Studi terdaftar'];
        }

        foreach ($summaryRows as $idx => $sRow) {
            $writer->addRow(Row::fromValues($sRow, $idx % 2 === 1 ? $zebraStyle : $cellStyle));
        }

        // ── SHEET 2: Rekapitulasi FAQ ─────────────────────────────────────────
        $sheet2 = $writer->addNewSheetAndMakeItCurrent();
        $sheet2->setName('Rekapitulasi FAQ');
        $sheet2->setColumnWidth(6, 1);
        $sheet2->setColumnWidth(10, 2);
        $sheet2->setColumnWidth(46, 3);
        $sheet2->setColumnWidth(26, 4);
        $sheet2->setColumnWidth(18, 5);
        $sheet2->setColumnWidth(20, 6);
        $sheet2->setColumnWidth(12, 7);
        $sheet2->setColumnWidth(12, 8);
        $sheet2->setColumnWidth(15, 9);
        $sheet2->setColumnWidth(14, 10);
        $sheet2->setColumnWidth(22, 11);
        $sheet2->setColumnWidth(24, 12);
        $sheet2->setColumnWidth(28, 13);
        $sheet2->setColumnWidth(19, 14);
        $sheet2->setColumnWidth(19, 15);

        $writer->addRow(Row::fromValues([
            'No',
            'ID FAQ',
            'Pertanyaan',
            'Kategori',
            'Status',
            'Pembuat (Staf)',
            'Dilihat',
            'Membantu',
            'Tidak Membantu',
            '% Membantu',
            'Kualitas Feedback',
            'Berkas Lampiran',
            'Link Video',
            'Tanggal Dibuat',
            'Terakhir Diperbarui',
        ], $headerStyle));

        $statusLabels = [
            'draf'     => 'Draf',
            'menunggu' => 'Menunggu Validasi',
            'revisi'   => 'Perlu Revisi',
            'terbit'   => 'Diterbitkan',
            'ditolak'  => 'Ditolak',
            'nonaktif' => 'Nonaktif',
        ];

        foreach ($faqs as $idx => $faq) {
            $totalVotes = $faq->total_feedback;
            $qualityLabel = $totalVotes === 0
                ? 'Belum ada feedback'
                : ($faq->is_unhelpful ? 'Kurang Membantu (< 70%)' : 'Membantu (>= 70%)');

            $writer->addRow(Row::fromValues([
                $idx + 1,
                $faq->id,
                $faq->pertanyaan,
                $faq->categories->pluck('nama')->implode(', ') ?: '-',
                $statusLabels[$faq->status] ?? ucfirst($faq->status),
                $faq->user?->name ?? '-',
                (int) ($faq->views ?? 0),
                (int) ($faq->helpful ?? 0),
                (int) ($faq->not_helpful ?? 0),
                $totalVotes > 0 ? $faq->helpful_percentage . '%' : '-',
                $qualityLabel,
                $faq->file_nama_asli ?: ($faq->file_lampiran ? basename($faq->file_lampiran) : '-'),
                $faq->link_video ?: '-',
                $faq->created_at ? $faq->created_at->format('Y-m-d H:i') : '-',
                $faq->updated_at ? $faq->updated_at->format('Y-m-d H:i') : '-',
            ], $idx % 2 === 1 ? $zebraStyle : $cellStyle));
        }

        // ── SHEET 3: Rekap per Kategori ───────────────────────────────────────
        $sheet3 = $writer->addNewSheetAndMakeItCurrent();
        $sheet3->setName('Rekap per Kategori');
        $sheet3->setColumnWidth(6, 1);
        $sheet3->setColumnWidth(28, 2);
        $sheet3->setColumnWidth(24, 3);
        $sheet3->setColumnWidth(12, 4);
        $sheet3->setColumnWidth(14, 5);
        $sheet3->setColumnWidth(14, 6);
        $sheet3->setColumnWidth(10, 7);
        $sheet3->setColumnWidth(12, 8);
        $sheet3->setColumnWidth(12, 9);
        $sheet3->setColumnWidth(14, 10);
        $sheet3->setColumnWidth(14, 11);
        $sheet3->setColumnWidth(14, 12);
        $sheet3->setColumnWidth(16, 13);

        $writer->addRow(Row::fromValues([
            'No',
            'Nama Kategori',
            'Slug',
            'Total FAQ',
            'Diterbitkan',
            'Menunggu',
            'Perlu Revisi',
            'Draf',
            'Ditolak',
            'Nonaktif',
            'Total Dilihat',
            'Total Membantu',
            'Total Tidak Membantu',
        ], $headerStyle));

        foreach ($categories as $idx => $cat) {
            $catFaqs = $cat->faqs;
            $writer->addRow(Row::fromValues([
                $idx + 1,
                $cat->nama,
                $cat->slug,
                $catFaqs->count(),
                $catFaqs->where('status', 'terbit')->count(),
                $catFaqs->where('status', 'menunggu')->count(),
                $catFaqs->where('status', 'revisi')->count(),
                $catFaqs->where('status', 'draf')->count(),
                $catFaqs->where('status', 'ditolak')->count(),
                $catFaqs->where('status', 'nonaktif')->count(),
                (int) $catFaqs->sum('views'),
                (int) $catFaqs->sum('helpful'),
                (int) $catFaqs->sum('not_helpful'),
            ], $idx % 2 === 1 ? $zebraStyle : $cellStyle));
        }

        // ── SHEET 4: Tiket Pertanyaan Mahasiswa ───────────────────────────────
        $sheet4 = $writer->addNewSheetAndMakeItCurrent();
        $sheet4->setName('Tiket Pertanyaan');
        $sheet4->setColumnWidth(6, 1);
        $sheet4->setColumnWidth(10, 2);
        $sheet4->setColumnWidth(14, 3);
        $sheet4->setColumnWidth(28, 4);
        $sheet4->setColumnWidth(46, 5);
        $sheet4->setColumnWidth(18, 6);
        $sheet4->setColumnWidth(34, 7);
        $sheet4->setColumnWidth(20, 8);
        $sheet4->setColumnWidth(28, 9);
        $sheet4->setColumnWidth(19, 10);

        $writer->addRow(Row::fromValues([
            'No',
            'ID Tiket',
            'NRP',
            'Email Mahasiswa',
            'Pertanyaan Mahasiswa',
            'Status Tiket',
            'FAQ Tertaut',
            'Ditangani Oleh',
            'Catatan',
            'Tanggal Diajukan',
        ], $headerStyle));

        foreach ($tickets as $idx => $ticket) {
            $ticketStatus = $ticket->status === 'terjawab' ? 'Terjawab' : 'Menunggu Tanggapan';
            $writer->addRow(Row::fromValues([
                $idx + 1,
                $ticket->id,
                $ticket->nrp ?: 'Anonim',
                $ticket->student_email ?: '-',
                $ticket->pertanyaan,
                $ticketStatus,
                $ticket->faq ? "[#{$ticket->faq->id}] {$ticket->faq->pertanyaan}" : '-',
                $ticket->user?->name ?? '-',
                $ticket->note ?: '-',
                $ticket->created_at ? $ticket->created_at->format('Y-m-d H:i') : '-',
            ], $idx % 2 === 1 ? $zebraStyle : $cellStyle));
        }

        $writer->close();

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
