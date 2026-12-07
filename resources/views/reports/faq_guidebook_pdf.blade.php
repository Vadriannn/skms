<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Panduan FAQ - SKMS UBAYA</title>
    <style>
        @page {
            margin: 22mm 18mm 20mm 18mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10pt;
            color: #1F1415;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }

        .page-header {
            position: fixed;
            top: -14mm;
            left: 0;
            right: 0;
            height: 10mm;
            border-bottom: 1px solid #ECE4E5;
            font-size: 8.5pt;
            color: #6B5B5D;
        }

        .page-footer {
            position: fixed;
            bottom: -13mm;
            left: 0;
            right: 0;
            height: 9mm;
            border-top: 1px solid #ECE4E5;
            font-size: 8.5pt;
            color: #948486;
            padding-top: 3px;
        }

        .page-number:after {
            content: counter(page);
        }

        .cover-box {
            background-color: #FDF2F3;
            border: 1.5px solid #EBD4D7;
            border-left: 6px solid #8B0D18;
            border-radius: 6px;
            padding: 18px 20px;
            margin-bottom: 16px;
        }

        .cover-kicker {
            font-size: 8.5pt;
            font-weight: bold;
            letter-spacing: 1px;
            color: #8B0D18;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .cover-title {
            font-size: 19pt;
            font-weight: bold;
            color: #1F1415;
            margin: 0 0 6px 0;
            line-height: 1.25;
        }

        .cover-subtitle {
            font-size: 9.5pt;
            color: #5C4D4F;
            margin: 0 0 12px 0;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
            color: #3E2F30;
            border-top: 1px solid #EBD4D7;
        }

        .meta-table td {
            padding: 5px 8px 2px 0;
            vertical-align: top;
        }

        .toc-box {
            border: 1px solid #ECE4E5;
            border-radius: 6px;
            padding: 12px 15px;
            margin-bottom: 20px;
            background-color: #FFFFFF;
        }

        .toc-title {
            font-size: 11pt;
            font-weight: bold;
            color: #8B0D18;
            margin: 0 0 8px 0;
            border-bottom: 1px solid #F3ECEC;
            padding-bottom: 5px;
        }

        .toc-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.2pt;
        }

        .toc-table td {
            padding: 4px 6px;
            border-bottom: 1px dashed #F3ECEC;
        }

        .toc-count {
            text-align: right;
            font-weight: bold;
            color: #8B0D18;
        }

        .category-section {
            margin-bottom: 16px;
        }

        .category-banner {
            background-color: #8B0D18;
            color: #FFFFFF;
            padding: 7px 14px;
            border-radius: 5px;
            font-size: 11pt;
            font-weight: bold;
            margin-bottom: 10px;
            page-break-after: avoid;
        }

        .category-banner-count {
            font-size: 8.5pt;
            font-weight: normal;
            color: #FDE68A;
        }

        .faq-item {
            border: 1px solid #E5DCDF;
            border-radius: 6px;
            padding: 11px 14px;
            margin-bottom: 11px;
            background-color: #FFFFFF;
            page-break-inside: avoid;
        }

        .faq-question-row {
            margin-bottom: 4px;
        }

        .faq-num {
            display: inline-block;
            background-color: #8B0D18;
            color: #FFFFFF;
            font-size: 8pt;
            font-weight: bold;
            padding: 2px 7px;
            border-radius: 4px;
            margin-right: 6px;
        }

        .faq-id {
            font-size: 8pt;
            color: #948486;
            font-weight: bold;
        }

        .faq-question {
            font-size: 10.8pt;
            font-weight: bold;
            color: #1F1415;
            margin: 4px 0 6px 0;
            line-height: 1.35;
        }

        .faq-badges {
            margin-bottom: 7px;
        }

        .badge-cat {
            display: inline-block;
            background-color: #F6F0F0;
            color: #5C4D4F;
            border: 1px solid #E5DCDF;
            font-size: 7.8pt;
            font-weight: bold;
            padding: 2px 7px;
            border-radius: 4px;
            margin-right: 4px;
        }

        .faq-answer {
            font-size: 9.5pt;
            color: #2D2223;
            line-height: 1.55;
            border-top: 1px solid #F3ECEC;
            padding-top: 7px;
        }

        .faq-answer p {
            margin: 0 0 6px 0;
        }

        .faq-answer ul, .faq-answer ol {
            margin: 4px 0 6px 18px;
            padding: 0;
        }

        .faq-extra {
            margin-top: 7px;
            padding: 6px 10px;
            background-color: #FAF7F7;
            border: 1px solid #EFE7E8;
            border-radius: 4px;
            font-size: 8.2pt;
            color: #5C4D4F;
        }

        .faq-stats {
            margin-top: 6px;
            font-size: 7.8pt;
            color: #948486;
        }

        .empty-state {
            text-align: center;
            padding: 28px;
            border: 1px dashed #DFD5D6;
            border-radius: 6px;
            color: #6B5B5D;
        }
    </style>
</head>
<body>

    <div class="page-header">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td><strong>SKMS</strong> &mdash; Buku Panduan FAQ Resmi Kampus</td>
                <td style="text-align: right;">Dicetak: {{ $generatedAt->format('d M Y, H:i') }} WIB</td>
            </tr>
        </table>
    </div>

    <div class="page-footer">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td>Student Knowledge Management System (SKMS) &bull; Universitas Surabaya</td>
                <td style="text-align: right;">Halaman <span class="page-number"></span></td>
            </tr>
        </table>
    </div>

    <div class="cover-box">
        <div class="cover-kicker">DOKUMEN PANDUAN RESMI &bull; SKMS</div>
        <h1 class="cover-title">Buku Panduan FAQ Layanan Kampus</h1>
        <p class="cover-subtitle">
            Kumpulan informasi pertanyaan dan jawaban resmi yang telah tervalidasi dan dipublikasikan untuk sivitas akademika.
        </p>

        <table class="meta-table">
            <tr>
                <td style="width: 24%;"><strong>Cakupan Kategori</strong></td>
                <td style="width: 36%;">: {{ $selectedCategoryName }}</td>
                <td style="width: 20%;"><strong>Total FAQ Terbit</strong></td>
                <td style="width: 20%;">: {{ $totalFaqs }} informasi</td>
            </tr>
            <tr>
                <td><strong>Kata Kunci Filter</strong></td>
                <td>: {{ $search !== '' ? '"' . $search . '"' : 'Semua topik' }}</td>
                <td><strong>Dicetak Oleh</strong></td>
                <td>: {{ $printedBy }}</td>
            </tr>
        </table>
    </div>

    @if($groupedFaqs->isEmpty())
        <div class="empty-state">
            Belum ada informasi FAQ berstatus <strong>Dipublikasikan</strong> yang sesuai dengan filter yang dipilih.
        </div>
    @else
        <div class="toc-box">
            <div class="toc-title">Daftar Isi Kategori ({{ $groupedFaqs->count() }} Kelompok)</div>
            <table class="toc-table">
                @foreach($groupedFaqs as $catName => $items)
                    <tr>
                        <td>{{ $loop->iteration }}. {{ $catName }}</td>
                        <td class="toc-count">{{ $items->count() }} FAQ</td>
                    </tr>
                @endforeach
            </table>
        </div>

        @php $globalNo = 1; @endphp
        @foreach($groupedFaqs as $catName => $items)
            <div class="category-section">
                <div class="category-banner">
                    {{ $loop->iteration }}. {{ $catName }}
                    <span class="category-banner-count">({{ $items->count() }} informasi)</span>
                </div>

                @foreach($items as $faq)
                    @php
                        $rawJawaban = (string) $faq->jawaban;
                        $hasHtmlTags = $rawJawaban !== strip_tags($rawJawaban);
                        $safeJawaban = $hasHtmlTags
                            ? strip_tags($rawJawaban, '<p><br><ul><ol><li><strong><b><em><i><u><h3><h4><blockquote>')
                            : nl2br(e($rawJawaban));
                        $totalVotes = (int) ($faq->helpful ?? 0) + (int) ($faq->not_helpful ?? 0);
                    @endphp

                    <div class="faq-item">
                        <div class="faq-question-row">
                            <span class="faq-num">No. {{ $globalNo++ }}</span>
                            <span class="faq-id">ID #{{ $faq->id }}</span>
                        </div>

                        <div class="faq-question">{{ $faq->pertanyaan }}</div>

                        @if($faq->categories->isNotEmpty())
                            <div class="faq-badges">
                                @foreach($faq->categories as $cat)
                                    <span class="badge-cat">{{ $cat->nama }}</span>
                                @endforeach
                            </div>
                        @endif

                        <div class="faq-answer">
                            {!! $safeJawaban !!}
                        </div>

                        @if(!empty($faq->file_lampiran) || !empty($faq->link_video))
                            <div class="faq-extra">
                                @if(!empty($faq->file_lampiran))
                                    <div><strong>Berkas Lampiran:</strong> {{ $faq->file_nama_asli ?: basename($faq->file_lampiran) }}</div>
                                @endif
                                @if(!empty($faq->link_video))
                                    <div><strong>Video Panduan:</strong> {{ $faq->link_video }}</div>
                                @endif
                            </div>
                        @endif

                        <div class="faq-stats">
                            Dilihat {{ number_format($faq->views ?? 0) }} kali
                            @if($totalVotes > 0)
                                &bull; Respon Membantu: {{ $faq->helpful_percentage }}% ({{ $faq->helpful }} dari {{ $totalVotes }} suara)
                            @endif
                            &bull; Diperbarui: {{ $faq->updated_at ? $faq->updated_at->format('d M Y') : '-' }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    @endif

</body>
</html>
