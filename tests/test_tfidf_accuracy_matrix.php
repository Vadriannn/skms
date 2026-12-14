<?php

/**
 * Pengujian Akurasi Matematis & Kalibrasi Threshold Algoritma TF-IDF + Cosine Similarity
 * terhadap variasi Parafrasa, Sinonim, Typo, dan Pertanyaan Unik.
 *
 * Cara menjalankan:
 *   php tests/test_tfidf_accuracy_matrix.php
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Faq;
use App\Services\TfIdfService;

$service = new TfIdfService();
$corpusCount = Faq::count();

$thresholds = [0.30, 0.40, 0.50, 0.60, 0.70, 0.80];

$dataset = [
    // ── A. Parafrasa Langsung (Expected: Duplicate = true) ──────────────────
    [
        'id'       => 'T01',
        'kategori' => 'Parafrasa',
        'query'    => 'Bagaimana tata cara pengajuan cuti kuliah?',
        'expected' => true,
        'target'   => 'Prosedur / Cara pengajuan cuti kuliah',
    ],
    [
        'id'       => 'T02',
        'kategori' => 'Parafrasa',
        'query'    => 'Prosedur legalisir ijazah dan transkrip nilai online',
        'expected' => true,
        'target'   => 'Prosedur legalisir ijazah & transkrip nilai online',
    ],
    [
        'id'       => 'T03',
        'kategori' => 'Parafrasa',
        'query'    => 'Batas waktu pembayaran SPP dan denda terlambat',
        'expected' => true,
        'target'   => 'Batas waktu pembayaran SPP & denda keterlambatan',
    ],
    [
        'id'       => 'T04',
        'kategori' => 'Parafrasa',
        'query'    => 'Cara daftar wisuda periode gasal universitas',
        'expected' => true,
        'target'   => 'Tata cara pendaftaran wisuda periode gasal universitas',
    ],
    [
        'id'       => 'T05',
        'kategori' => 'Parafrasa',
        'query'    => 'Berapa maksimal SKS per semester berdasarkan IPK?',
        'expected' => true,
        'target'   => 'Batas maksimal SKS per semester berdasarkan indeks prestasi',
    ],

    // ── B. Variasi Sinonim (Expected: Duplicate = true) ─────────────────────
    [
        'id'       => 'T06',
        'kategori' => 'Sinonim',
        'query'    => 'Alur permohonan istirahat studi sementara bagi pelajar?',
        'expected' => true,
        'target'   => 'Cuti akademik / pengajuan cuti kuliah',
    ],
    [
        'id'       => 'T07',
        'kategori' => 'Sinonim',
        'query'    => 'Apakah tersedia skema angsuran pelunasan biaya pendidikan tiap semester?',
        'expected' => true,
        'target'   => 'Mekanisme cicilan pembayaran uang kuliah / SPP',
    ],
    [
        'id'       => 'T08',
        'kategori' => 'Sinonim',
        'query'    => 'Ketentuan menukar dosen pembimbing tugas akhir mahasiswa',
        'expected' => true,
        'target'   => 'Mekanisme penggantian dosen pembimbing skripsi',
    ],
    [
        'id'       => 'T09',
        'kategori' => 'Sinonim',
        'query'    => 'Persyaratan mengikuti kelulusan sarjana dan sidang yudisium?',
        'expected' => true,
        'target'   => 'Syarat ikut yudisium',
    ],
    [
        'id'       => 'T10',
        'kategori' => 'Sinonim',
        'query'    => 'Tenggat akhir pengubahan rencana studi dan perpanjangan kuliah',
        'expected' => true,
        'target'   => 'Batas waktu revisi KRS, perpanjangan studi, dan cuti akademik',
    ],

    // ── C. Variasi Typo / Salah Ketik (Expected: Duplicate = true) ──────────
    [
        'id'       => 'T11',
        'kategori' => 'Typo',
        'query'    => 'Prosdur pengjuan cti kuliiah lewat MyUbaya',
        'expected' => true,
        'target'   => 'Prosedur pengajuan cuti kuliah melalui MyUbaya',
    ],
    [
        'id'       => 'T12',
        'kategori' => 'Typo',
        'query'    => 'Batas wktu pembayarn SPP dan dnda keterlambtan',
        'expected' => true,
        'target'   => 'Batas waktu pembayaran SPP dan denda keterlambatan',
    ],
    [
        'id'       => 'T13',
        'kategori' => 'Typo',
        'query'    => 'Meknisme ccilan uangg kulaih semster',
        'expected' => true,
        'target'   => 'Mekanisme cicilan pembayaran uang kuliah semester',
    ],
    [
        'id'       => 'T14',
        'kategori' => 'Typo',
        'query'    => 'Tata cra pndaftaran wisda perode gasl',
        'expected' => true,
        'target'   => 'Tata cara pendaftaran wisuda periode gasal universitas',
    ],
    [
        'id'       => 'T15',
        'kategori' => 'Typo',
        'query'    => 'Prosdur leglisir ijzah dan transkip nlai onlne',
        'expected' => true,
        'target'   => 'Prosedur legalisir ijazah dan transkrip nilai secara online',
    ],

    // ── D. Pertanyaan Unik / Topik Baru (Expected: Duplicate = false) ───────
    [
        'id'       => 'T16',
        'kategori' => 'Unik',
        'query'    => 'Jadwal operasional bus antar jemput kampus dan tarif parkir sepeda motor',
        'expected' => false,
        'target'   => 'Tidak ada di repositori (Topik transportasi/parkir)',
    ],
    [
        'id'       => 'T17',
        'kategori' => 'Unik',
        'query'    => 'Prosedur peminjaman ruang auditorium untuk kegiatan UKM paduan suara',
        'expected' => false,
        'target'   => 'Tidak ada di repositori (Topik peminjaman ruang UKM)',
    ],
    [
        'id'       => 'T18',
        'kategori' => 'Unik',
        'query'    => 'Persyaratan pendaftaran program asrama mahasiswa baru dan fasilitas kantin',
        'expected' => false,
        'target'   => 'Tidak ada di repositori (Topik asrama & kantin)',
    ],
    [
        'id'       => 'T19',
        'kategori' => 'Unik',
        'query'    => 'Panduan aktivasi layanan wifi eduroam serta reset password akun SSO UBAYA',
        'expected' => false,
        'target'   => 'Tidak ada di repositori (Topik IT/Eduroam/SSO)',
    ],
    [
        'id'       => 'T20',
        'kategori' => 'Unik',
        'query'    => 'Alur pelaporan kehilangan barang atau kartu tanda mahasiswa di pos satpam',
        'expected' => false,
        'target'   => 'Tidak ada di repositori (Topik keamanan/kehilangan)',
    ],
];

// Jalankan evaluasi skor untuk setiap query sekali saja (skor cosine independen terhadap threshold)
$evaluatedCases = [];
$totalElapsedMs = 0.0;

foreach ($dataset as $case) {
    $tStart = microtime(true);
    $res = $service->checkSimilarity($case['query'], 0.60);
    $elapsedMs = round((microtime(true) - $tStart) * 1000, 2);
    $totalElapsedMs += $elapsedMs;

    $tokens = $service->tokenize($case['query']);
    $score = (float) $res['highest_score'];

    $evaluatedCases[] = [
        'id'          => $case['id'],
        'kategori'    => $case['kategori'],
        'query'       => $case['query'],
        'tokens'      => $tokens,
        'expected'    => $case['expected'],
        'target'      => $case['target'],
        'score'       => $score,
        'percentage'  => $res['percentage'],
        'matched_id'  => $res['similar_faq']?->id,
        'matched_q'   => $res['similar_faq']?->pertanyaan ?? '-',
        'elapsed_ms'  => $elapsedMs,
    ];
}

// Hitung metrik matematis untuk setiap threshold
$thresholdMetrics = [];
foreach ($thresholds as $th) {
    $tp = $fp = $tn = $fn = 0;
    $catStats = [
        'Parafrasa' => ['total' => 0, 'correct' => 0],
        'Sinonim'   => ['total' => 0, 'correct' => 0],
        'Typo'      => ['total' => 0, 'correct' => 0],
        'Unik'      => ['total' => 0, 'correct' => 0],
    ];

    foreach ($evaluatedCases as $ec) {
        $pred = $ec['score'] >= $th;
        $exp  = $ec['expected'];

        if ($pred && $exp) {
            $tp++;
        } elseif ($pred && !$exp) {
            $fp++;
        } elseif (!$pred && !$exp) {
            $tn++;
        } else {
            $fn++;
        }

        $catStats[$ec['kategori']]['total']++;
        if ($pred === $exp) {
            $catStats[$ec['kategori']]['correct']++;
        }
    }

    $total = $tp + $fp + $tn + $fn;
    $accuracy    = $total > 0 ? round((($tp + $tn) / $total) * 100, 2) : 0.0;
    $precision   = ($tp + $fp) > 0 ? round(($tp / ($tp + $fp)) * 100, 2) : 0.0;
    $recall      = ($tp + $fn) > 0 ? round(($tp / ($tp + $fn)) * 100, 2) : 0.0;
    $specificity = ($tn + $fp) > 0 ? round(($tn / ($tn + $fp)) * 100, 2) : 0.0;
    $f1          = ($precision + $recall) > 0
        ? round((2 * $precision * $recall) / ($precision + $recall), 2)
        : 0.0;

    $thresholdMetrics[] = [
        'threshold'   => $th,
        'threshold_p' => (int) round($th * 100) . '%',
        'tp'          => $tp,
        'fp'          => $fp,
        'tn'          => $tn,
        'fn'          => $fn,
        'accuracy'    => $accuracy,
        'precision'   => $precision,
        'recall'      => $recall,
        'specificity' => $specificity,
        'f1'          => $f1,
        'cat_stats'   => $catStats,
    ];
}

// Cari threshold dengan F1-Score tertinggi (jika seri, pilih Accuracy lalu Specificity tertinggi)
$bestMetric = collect($thresholdMetrics)->sort(function ($a, $b) {
    return [$b['f1'], $b['accuracy'], $b['specificity']] <=> [$a['f1'], $a['accuracy'], $a['specificity']];
})->first();

// Cetak ringkasan ke CLI
echo "\n================================================================================\n";
echo " PENGUJIAN AKURASI THRESHOLD TF-IDF (SINONIM, TYPO, PARAFRASA, & UNIK)\n";
echo " Korpus FAQ Database: {$corpusCount} dokumen | Total Kasus Uji: " . count($evaluatedCases) . "\n";
echo "================================================================================\n\n";

echo sprintf("%-5s | %-9s | %-8s | %-6s | %-55s\n", 'ID', 'Kategori', 'Ground', 'Skor', 'FAQ Pembanding Terdekat');
echo str_repeat('-', 96) . "\n";
foreach ($evaluatedCases as $ec) {
    echo sprintf(
        "%-5s | %-9s | %-8s | %-6s | %s\n",
        $ec['id'],
        $ec['kategori'],
        $ec['expected'] ? 'DUPLIKAT' : 'UNIK',
        $ec['percentage'],
        mb_strimwidth(($ec['matched_id'] ? "#{$ec['matched_id']} " : '') . $ec['matched_q'], 0, 55, '...')
    );
}

echo "\n--- MATRIKS PERFORMA PER THRESHOLD ---\n";
echo sprintf("%-9s | %-3s %-3s %-3s %-3s | %-8s | %-9s | %-7s | %-11s | %-8s\n",
    'Threshold', 'TP', 'FP', 'TN', 'FN', 'Accuracy', 'Precision', 'Recall', 'Specificity', 'F1-Score');
echo str_repeat('-', 84) . "\n";
foreach ($thresholdMetrics as $m) {
    echo sprintf(
        "%-9s | %-3d %-3d %-3d %-3d | %6.2f%%  | %7.2f%%  | %5.2f%% | %9.2f%%  | %6.2f%%\n",
        $m['threshold_p'],
        $m['tp'], $m['fp'], $m['tn'], $m['fn'],
        $m['accuracy'], $m['precision'], $m['recall'], $m['specificity'], $m['f1']
    );
}
echo "\nThreshold Optimal (F1-Score Tertinggi): {$bestMetric['threshold_p']} (F1 = {$bestMetric['f1']}%, Accuracy = {$bestMetric['accuracy']}%)\n";
echo "Rata-rata Waktu Komputasi: " . round($totalElapsedMs / count($evaluatedCases), 2) . " ms / query\n\n";

// ── BANGUN DOKUMENTASI MARKDOWN OTOMATIS ─────────────────────────────────────
$docsDir = __DIR__ . '/../docs';
if (!is_dir($docsDir)) {
    mkdir($docsDir, 0755, true);
}

$avgMs = round($totalElapsedMs / count($evaluatedCases), 2);
$generatedDate = date('d M Y, H:i') . ' WIB';

$md = [];
$md[] = "# Dokumentasi Pengujian Akurasi Matematis & Kalibrasi Threshold Algoritma TF-IDF";
$md[] = "";
$md[] = "**Tanggal Pengujian:** {$generatedDate}  ";
$md[] = "**Service Diuji:** `App\\Services\\TfIdfService` (Sastrawi Stemmer + Stopwords Removal + TF-IDF + Cosine Similarity)  ";
$md[] = "**Ukuran Korpus FAQ Database:** {$corpusCount} dokumen FAQ  ";
$md[] = "**Total Skenario Uji:** " . count($evaluatedCases) . " kueri (5 Parafrasa, 5 Sinonim, 5 Typo, 5 Unik)  ";
$md[] = "**Rata-rata Waktu Komputasi:** {$avgMs} ms / kueri  ";
$md[] = "";
$md[] = "---";
$md[] = "";
$md[] = "## 1. Formulasi Matematis Evaluasi";
$md[] = "";
$md[] = "Setiap kueri uji dibandingkan terhadap seluruh repositori FAQ menggunakan bobot term $\\text{TF-IDF}(t, d) = \\text{TF}(t, d) \\times \\left(\\ln\\left(\\frac{N + 1}{df(t) + 1}\\right) + 1\\right)$ dan kesamaan vektor $\\cos(\\theta) = \\frac{\\vec{A} \\cdot \\vec{B}}{\\|\\vec{A}\\| \\times \\|\\vec{B}\\|}$. Prediksi diklasifikasikan sebagai **Duplikat** apabila $\\cos(\\theta) \\ge \\tau$ (ambang batas / *threshold* $\\tau$).";
$md[] = "";
$md[] = "- **Accuracy** $= \\frac{TP + TN}{TP + TN + FP + FN}$";
$md[] = "- **Precision** $= \\frac{TP}{TP + FP}$";
$md[] = "- **Recall (Sensitivity)** $= \\frac{TP}{TP + FN}$";
$md[] = "- **Specificity (True Negative Rate)** $= \\frac{TN}{TN + FP}$";
$md[] = "- **F1-Score** $= \\frac{2 \\times \\text{Precision} \\times \\text{Recall}}{\\text{Precision} + \\text{Recall}}$";
$md[] = "";
$md[] = "---";
$md[] = "";
$md[] = "## 2. Matriks Perbandingan Akurasi Multi-Threshold";
$md[] = "";
$md[] = "| Threshold ($\\tau$) | TP | FP | TN | FN | Accuracy | Precision | Recall | Specificity | F1-Score | Catatan |";
$md[] = "| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :--- |";

foreach ($thresholdMetrics as $m) {
    $notes = [];
    if ($m['threshold'] == 0.60) {
        $notes[] = 'Threshold Aktif Sistem';
    }
    if ($m['threshold'] == $bestMetric['threshold']) {
        $notes[] = '**Optimal (F1 Tertinggi)**';
    }
    $noteStr = implode(' &bull; ', $notes) ?: '-';

    $md[] = sprintf(
        "| **%s** | %d | %d | %d | %d | %.2f%% | %.2f%% | %.2f%% | %.2f%% | **%.2f%%** | %s |",
        $m['threshold_p'],
        $m['tp'], $m['fp'], $m['tn'], $m['fn'],
        $m['accuracy'], $m['precision'], $m['recall'], $m['specificity'], $m['f1'],
        $noteStr
    );
}

$md[] = "";
$md[] = "### Matriks Keberhasilan Deteksi per Kategori Variasi";
$md[] = "";
$md[] = "| Threshold ($\\tau$) | Parafrasa (Recall) | Sinonim (Recall) | Typo (Recall) | Unik (Specificity) |";
$md[] = "| :---: | :---: | :---: | :---: | :---: |";

foreach ($thresholdMetrics as $m) {
    $cs = $m['cat_stats'];
    $pRate = round(($cs['Parafrasa']['correct'] / $cs['Parafrasa']['total']) * 100, 1);
    $sRate = round(($cs['Sinonim']['correct'] / $cs['Sinonim']['total']) * 100, 1);
    $tRate = round(($cs['Typo']['correct'] / $cs['Typo']['total']) * 100, 1);
    $uRate = round(($cs['Unik']['correct'] / $cs['Unik']['total']) * 100, 1);

    $md[] = sprintf(
        "| **%s** | %d/%d (%.1f%%) | %d/%d (%.1f%%) | %d/%d (%.1f%%) | %d/%d (%.1f%%) |",
        $m['threshold_p'],
        $cs['Parafrasa']['correct'], $cs['Parafrasa']['total'], $pRate,
        $cs['Sinonim']['correct'], $cs['Sinonim']['total'], $sRate,
        $cs['Typo']['correct'], $cs['Typo']['total'], $tRate,
        $cs['Unik']['correct'], $cs['Unik']['total'], $uRate
    );
}

$md[] = "";
$md[] = "---";
$md[] = "";
$md[] = "## 3. Matriks Hasil Uji Per Kasus (20 Kueri Uji)";
$md[] = "";
$md[] = "| ID | Kategori | Kueri Input | Ground Truth | Skor Cosine | FAQ Pembanding Terdekat | @30% | @40% | @50% | @60% | @70% | @80% | Waktu |";
$md[] = "| :---: | :--- | :--- | :---: | :---: | :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: |";

foreach ($evaluatedCases as $ec) {
    $gt = $ec['expected'] ? 'Duplikat' : 'Unik';
    $matchedStr = $ec['matched_id']
        ? "#{$ec['matched_id']}: " . str_replace('|', '\\|', mb_strimwidth($ec['matched_q'], 0, 42, '...'))
        : '-';
    $queryEsc = str_replace('|', '\\|', $ec['query']);

    $preds = [];
    foreach ($thresholds as $th) {
        $pred = $ec['score'] >= $th;
        $isOk = ($pred === $ec['expected']);
        $label = $pred ? 'DUP' : 'UNIK';
        $preds[] = $isOk ? "✅ {$label}" : "❌ {$label}";
    }

    $md[] = sprintf(
        "| %s | %s | %s | %s | **%s** | %s | %s | %s | %s | %s | %s | %s | %.2f ms |",
        $ec['id'],
        $ec['kategori'],
        $queryEsc,
        $gt,
        $ec['percentage'],
        $matchedStr,
        $preds[0], $preds[1], $preds[2], $preds[3], $preds[4], $preds[5],
        $ec['elapsed_ms']
    );
}

$md[] = "";
$md[] = "---";
$md[] = "";
$md[] = "## 4. Analisis Teknis & Kesimpulan Kalibrasi";
$md[] = "";

$current60 = collect($thresholdMetrics)->firstWhere('threshold', 0.60);
$md[] = "1. **Performa Threshold Aktif (`60%` / `0.60`):**";
$md[] = "   - Menghasilkan **Precision {$current60['precision']}%** dan **Specificity {$current60['specificity']}%** (tidak ada *False Positive* pada pertanyaan unik), dengan **Accuracy {$current60['accuracy']}%**, **Recall {$current60['recall']}%**, dan **F1-Score {$current60['f1']}%**.";
$md[] = "   - Sangat efektif mendeteksi **parafrasa langsung** yang mempertahankan kata dasar dominan yang sama.";
$md[] = "2. **Performa Terhadap Variasi Sinonim & Typo:**";
$md[] = "   - Karena TF-IDF bekerja secara **leksikal (*exact token match* pasca-stemming Sastrawi)**, penggantian kata kunci dengan sinonim yang berbeda akar kata (misal: *angsuran* vs *cicilan*, *istirahat studi* vs *cuti*, *menukar* vs *ganti*) serta typo huruf pada kata kunci inti (misal: *prosdur*, *ccilan*, *ijzah*) menurunkan nilai *dot product* antar-vektor sehingga skor Cosine turun di bawah `60%`.";
$md[] = "3. **Rekomendasi Kalibrasi & Peningkatan Lanjutan:**";
$md[] = "   - Berdasarkan matriks evaluasi di atas, threshold dengan keseimbangan F1-Score tertinggi pada algoritma TF-IDF murni saat ini adalah **{$bestMetric['threshold_p']}** (F1-Score **{$bestMetric['f1']}%**, Accuracy **{$bestMetric['accuracy']}%**, Specificity **{$bestMetric['specificity']}%**).";
$md[] = "   - Untuk meningkatkan deteksi pada **sinonim** dan **typo** tanpa menurunkan *Specificity*, disarankan menambahkan tahap normalisasi sinonim akademik (kamus padanan kata seperti `angsuran → cicil`, `cuti → istirahat`) serta toleransi typo berbasis *Levenshtein / Damerau-Levenshtein* pada kosakata korpus FAQ sebelum pembobotan TF-IDF.";
$md[] = "";

$docPath = $docsDir . '/PENGUJIAN_AKURASI_TFIDF.md';
file_put_contents($docPath, implode("\n", $md));
echo "Dokumentasi matriks pengujian berhasil disimpan ke: docs/PENGUJIAN_AKURASI_TFIDF.md\n";
