@extends('layouts.app', [
    'title' => 'Analitik Performa Sistem - SKMS'
])

@section('content')
<div class="knowledge-gap-page">

    <!-- Page Intro Header -->
    <div class="skmk-page-intro" style="margin-bottom: 20px;">
        <div>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                <span class="badge" style="background: #FDF2F3; color: #8B0D18; border: 1px solid #F1CFD3; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">
                    RINGKASAN KINERJA SISTEM
                </span>
                <span style="font-size: 12px; color: #6B5B5D; font-weight: 500;">
                    Periode: <strong>{{ $filters['label'] }}</strong>
                </span>
            </div>
            <h1 class="skmk-page-main-title">Dasbor Analitik Performa Sistem</h1>
            <p class="skmk-page-subtitle">Visualisasi interaktif tren pencarian mahasiswa, rasio kemiripan pertanyaan, distribusi status FAQ, serta kualitas layanan pengetahuan.</p>
        </div>
        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            @include('reports.partials.export_buttons')
            @if(Auth::check() && in_array(Auth::user()->role, ['super_admin', 'data_entry']))
                <a href="{{ route('analytics.knowledge_gap') }}" class="btn-secondary" style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 14px; font-size: 13px; font-weight: 600; color: #1F1415; text-decoration: none;">
                    <span>Kesenjangan Pengetahuan</span>
                    <span>&rarr;</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Period & Custom Date Range Filter Bar -->
    <div style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 12px; padding: 14px 20px; margin-bottom: 22px; box-shadow: var(--shadow-card); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
            <span style="font-size: 12.5px; font-weight: 600; color: #6B5B5D; margin-right: 4px;">Rentang Tren:</span>
            @foreach(['7' => '7 Hari', '14' => '14 Hari', '30' => '30 Hari', '90' => '90 Hari'] as $daysVal => $daysLabel)
                <a href="{{ route('analytics.performance', ['range' => $daysVal]) }}"
                   style="padding: 6px 12px; border-radius: 8px; font-size: 12.5px; font-weight: 600; text-decoration: none; border: 1px solid {{ $filters['range'] === (string) $daysVal ? '#8B0D18' : '#E5DCDF' }}; background: {{ $filters['range'] === (string) $daysVal ? '#8B0D18' : '#FFFFFF' }}; color: {{ $filters['range'] === (string) $daysVal ? '#FFFFFF' : '#3E2F30' }};">
                    {{ $daysLabel }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('analytics.performance') }}" style="display: inline-flex; align-items: center; gap: 8px; flex-wrap: nowrap;">
            <input type="date" name="start_date" value="{{ $filters['start_date'] }}" title="Dari tanggal"
                   style="height: 36px; padding: 0 10px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 12.5px; color: #3E2F30; font-family: inherit;">
            <span style="font-size: 12px; color: #948486; white-space: nowrap;">s/d</span>
            <input type="date" name="end_date" value="{{ $filters['end_date'] }}" title="Sampai tanggal"
                   style="height: 36px; padding: 0 10px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 12.5px; color: #3E2F30; font-family: inherit;">
            <button type="submit" class="btn-filter-search" style="padding: 8px 15px; font-size: 12.5px;">Terapkan</button>
        </form>
    </div>

    <!-- 1. KPI METRIC CARDS (4 KARTU UTAMA) -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <!-- KPI 1: Tren Pencarian -->
        <div style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 12px; padding: 18px 20px; box-shadow: var(--shadow-card);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #FDF2F3; color: #8B0D18; display: flex; align-items: center; justify-content: center;">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </div>
                <span class="badge" style="background: #ECFDF5; color: #047857; font-size: 11px; font-weight: 700;">
                    {{ $kpi['search_success_rate'] }}% Terjawab
                </span>
            </div>
            <div style="font-size: 28px; font-weight: 800; color: #1F1415; line-height: 1.1; margin-bottom: 4px;">
                {{ number_format($kpi['total_searches']) }}
            </div>
            <div style="font-size: 13px; font-weight: 600; color: #1F1415;">Pencarian Portal ({{ $filters['label'] }})</div>
            <div style="font-size: 11.5px; color: #6B5B5D; margin-top: 4px;">
                {{ number_format($kpi['answered_searches']) }} relevan &bull; {{ number_format($kpi['gap_searches']) }} belum terjawab
            </div>
        </div>

        <!-- KPI 2: Status & Publikasi FAQ -->
        <div style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 12px; padding: 18px 20px; box-shadow: var(--shadow-card);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #F0FDFA; color: #0F766E; display: flex; align-items: center; justify-content: center;">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                </div>
                <span class="badge" style="background: #F0FDFA; color: #0F766E; font-size: 11px; font-weight: 700;">
                    {{ $kpi['publish_rate'] }}% Terbit
                </span>
            </div>
            <div style="font-size: 28px; font-weight: 800; color: #1F1415; line-height: 1.1; margin-bottom: 4px;">
                {{ number_format($kpi['published_faqs']) }} <span style="font-size: 15px; font-weight: 600; color: #948486;">/ {{ number_format($kpi['total_faqs']) }}</span>
            </div>
            <div style="font-size: 13px; font-weight: 600; color: #1F1415;">FAQ Terpublikasi</div>
            <div style="font-size: 11.5px; color: #6B5B5D; margin-top: 4px;">
                {{ number_format($kpi['pending_faqs']) }} menunggu/revisi &bull; {{ number_format($kpi['total_views']) }} dilihat
            </div>
        </div>

        <!-- KPI 3: Rasio Indikasi Duplikasi -->
        <div style="background: #FFFFFF; border: 1px solid #F5DFB0; border-radius: 12px; padding: 18px 20px; box-shadow: var(--shadow-card);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #FFF8EB; color: #D97706; display: flex; align-items: center; justify-content: center;">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                </div>
                <span class="badge" style="background: #FFF4EB; color: #B4690E; font-size: 11px; font-weight: 700;">
                    Ambang &ge; 60%
                </span>
            </div>
            <div style="font-size: 28px; font-weight: 800; color: #B4690E; line-height: 1.1; margin-bottom: 4px;">
                {{ $kpi['duplication_ratio'] }}%
            </div>
            <div style="font-size: 13px; font-weight: 600; color: #1F1415;">Rasio Indikasi Duplikasi</div>
            <div style="font-size: 11.5px; color: #6B5B5D; margin-top: 4px;">
                {{ number_format($kpi['duplicate_faq_count']) }} FAQ terindikasi mirip (rata-rata {{ $kpi['avg_duplicate_score'] }}%)
            </div>
        </div>

        <!-- KPI 4: Kepuasan & Penyelesaian Tiket -->
        <div style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 12px; padding: 18px 20px; box-shadow: var(--shadow-card);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center;">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path></svg>
                </div>
                <span class="badge" style="background: #EEF2FF; color: #4338CA; font-size: 11px; font-weight: 700;">
                    Tiket {{ $kpi['ticket_solved_rate'] }}%
                </span>
            </div>
            <div style="font-size: 28px; font-weight: 800; color: #1F1415; line-height: 1.1; margin-bottom: 4px;">
                {{ $kpi['helpful_rate'] }}%
            </div>
            <div style="font-size: 13px; font-weight: 600; color: #1F1415;">Indeks Membantu FAQ</div>
            <div style="font-size: 11.5px; color: #6B5B5D; margin-top: 4px;">
                Dari {{ number_format($kpi['total_votes']) }} suara &bull; {{ number_format($kpi['total_tickets']) }} tiket mahasiswa
            </div>
        </div>
    </div>

    <!-- 2. GRAFIK 1 (FULL-WIDTH): TREN PENCARIAN HARIAN -->
    <div style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 14px; padding: 22px 24px; margin-bottom: 24px; box-shadow: var(--shadow-card);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px;">
            <div>
                <h2 style="font-size: 16px; font-weight: 700; color: #1F1415; margin: 0;">
                    Tren Pencarian Mahasiswa
                </h2>
                <p style="font-size: 12.5px; color: #6B5B5D; margin: 4px 0 0 0;">
                    Perbandingan harian total pencarian, pencarian terjawab FAQ, dan pencarian tanpa hasil (gap). Klik legenda di bawah untuk menampilkan/menyembunyikan seri.
                </p>
            </div>
            <div style="display: inline-flex; background: #F6F0F0; padding: 3px; border-radius: 8px; gap: 3px;">
                <button type="button" id="btnTrendLine" onclick="switchTrendChartType('line')"
                        style="padding: 5px 12px; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; background: #8B0D18; color: #FFFFFF; font-family: inherit;">
                    Grafik Garis
                </button>
                <button type="button" id="btnTrendBar" onclick="switchTrendChartType('bar')"
                        style="padding: 5px 12px; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; background: transparent; color: #6B5B5D; font-family: inherit;">
                    Grafik Batang
                </button>
            </div>
        </div>
        <div style="position: relative; width: 100%; height: 290px;">
            <canvas id="searchTrendChart"></canvas>
        </div>
    </div>

    <!-- 3. GRID 2 KOLOM: STATUS FAQ & RASIO INDIKASI DUPLIKASI -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 20px; margin-bottom: 24px;">

        <!-- Kartu Grafik 2: Distribusi Status FAQ -->
        <div style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 14px; padding: 22px 24px; box-shadow: var(--shadow-card); display: flex; flex-direction: column;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; margin-bottom: 16px;">
                <div>
                    <h2 style="font-size: 16px; font-weight: 700; color: #1F1415; margin: 0;">Distribusi Status FAQ</h2>
                    <p style="font-size: 12.5px; color: #6B5B5D; margin: 4px 0 0 0;">Komposisi seluruh pengetahuan di repositori berdasarkan status alur kerja.</p>
                </div>
                <span style="background: #F6F0F0; color: #3E2F30; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 9999px; white-space: nowrap;">
                    Total: {{ number_format($charts['faq_status']['total']) }}
                </span>
            </div>

            <div style="display: grid; grid-template-columns: 200px 1fr; gap: 18px; align-items: center; flex: 1;">
                <div style="position: relative; height: 200px;">
                    <canvas id="faqStatusChart"></canvas>
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    @foreach($charts['faq_status']['labels'] as $i => $statusLabel)
                        @php
                            $countVal = $charts['faq_status']['counts'][$i];
                            $pctVal = $charts['faq_status']['total'] > 0 ? round(($countVal / $charts['faq_status']['total']) * 100, 1) : 0;
                            $dotColor = $charts['faq_status']['colors'][$i];
                        @endphp
                        <div style="display: flex; align-items: center; justify-content: space-between; font-size: 12.5px; padding: 5px 8px; border-radius: 6px; background: #FAF7F7;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="width: 10px; height: 10px; border-radius: 50%; background: {{ $dotColor }}; flex-shrink: 0;"></span>
                                <span style="color: #3E2F30; font-weight: 500;">{{ $statusLabel }}</span>
                            </div>
                            <div style="font-weight: 700; color: #1F1415;">
                                {{ number_format($countVal) }} <span style="font-weight: 500; color: #948486; font-size: 11.5px;">({{ $pctVal }}%)</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Kartu Grafik 3: Rasio Indikasi Duplikasi -->
        <div style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 14px; padding: 22px 24px; box-shadow: var(--shadow-card); display: flex; flex-direction: column;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; margin-bottom: 16px;">
                <div>
                    <h2 style="font-size: 16px; font-weight: 700; color: #1F1415; margin: 0;">Rasio Indikasi Duplikasi Pertanyaan</h2>
                    <p style="font-size: 12.5px; color: #6B5B5D; margin: 4px 0 0 0;">Proporsi FAQ yang terdeteksi memiliki kemiripan &ge; 60% dengan repositori lama.</p>
                </div>
                <span style="background: #FFF4EB; color: #B4690E; border: 1px solid #F5DFB0; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 9999px; white-space: nowrap;">
                    {{ $charts['duplication']['ratio_percentage'] }}% Mirip
                </span>
            </div>

            <div style="display: grid; grid-template-columns: 200px 1fr; gap: 18px; align-items: center; flex: 1;">
                <div style="position: relative; height: 200px;">
                    <canvas id="duplicationChart"></canvas>
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <div style="padding: 8px 10px; border-radius: 8px; background: #F0FDFA; border: 1px solid #CCFBF1; display: flex; justify-content: space-between; font-size: 12.5px;">
                        <span style="color: #0F766E; font-weight: 600;">FAQ Unik (&lt; 60%)</span>
                        <strong style="color: #1F1415;">{{ number_format($charts['duplication']['unique_faqs_count']) }}</strong>
                    </div>
                    <div style="padding: 8px 10px; border-radius: 8px; background: #FFF8EB; border: 1px solid #FDE68A; display: flex; justify-content: space-between; font-size: 12.5px;">
                        <span style="color: #B4690E; font-weight: 600;">Terindikasi Mirip (&ge; 60%)</span>
                        <strong style="color: #1F1415;">{{ number_format($charts['duplication']['flagged_faqs_count']) }}</strong>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 2px;">
                        <div style="padding: 8px 10px; border-radius: 8px; background: #FAF7F7; font-size: 11.5px;">
                            <div style="color: #6B5B5D;">Rata-rata Skor</div>
                            <div style="font-size: 15px; font-weight: 800; color: #1F1415;">{{ $charts['duplication']['avg_score_percentage'] }}%</div>
                        </div>
                        <div style="padding: 8px 10px; border-radius: 8px; background: #FAF7F7; font-size: 11.5px;">
                            <div style="color: #6B5B5D;">Skor Tertinggi</div>
                            <div style="font-size: 15px; font-weight: 800; color: #C93535;">{{ $charts['duplication']['max_score_percentage'] }}%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. GRID 2 KOLOM: KINERJA PER KATEGORI & KUALITAS LAYANAN -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 20px; margin-bottom: 24px;">

        <!-- Kartu Grafik 4: Distribusi & Views per Kategori -->
        <div style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 14px; padding: 22px 24px; box-shadow: var(--shadow-card);">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 16px;">
                <div>
                    <h2 style="font-size: 16px; font-weight: 700; color: #1F1415; margin: 0;">Sebaran FAQ &amp; Views per Kategori</h2>
                    <p style="font-size: 12.5px; color: #6B5B5D; margin: 4px 0 0 0;">Top 8 kategori berdasarkan jumlah konten FAQ atau akumulasi pembacaan.</p>
                </div>
                <div style="display: inline-flex; background: #F6F0F0; padding: 3px; border-radius: 8px; gap: 3px;">
                    <button type="button" id="btnCatFaq" onclick="switchCategoryMetric('faq')"
                            style="padding: 4px 10px; border: none; border-radius: 6px; font-size: 11.5px; font-weight: 600; cursor: pointer; background: #8B0D18; color: #FFFFFF; font-family: inherit;">
                        Jumlah FAQ
                    </button>
                    <button type="button" id="btnCatViews" onclick="switchCategoryMetric('views')"
                            style="padding: 4px 10px; border: none; border-radius: 6px; font-size: 11.5px; font-weight: 600; cursor: pointer; background: transparent; color: #6B5B5D; font-family: inherit;">
                        Total Views
                    </button>
                </div>
            </div>
            <div style="position: relative; height: 260px;">
                <canvas id="categoryPerformanceChart"></canvas>
            </div>
        </div>

        <!-- Kartu Grafik 5: Ringkasan Kualitas Umpan Balik, Tiket & Validasi -->
        <div style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 14px; padding: 22px 24px; box-shadow: var(--shadow-card); display: flex; flex-direction: column;">
            <div style="margin-bottom: 14px;">
                <h2 style="font-size: 16px; font-weight: 700; color: #1F1415; margin: 0;">Kualitas Jawaban, Tiket &amp; Validasi</h2>
                <p style="font-size: 12.5px; color: #6B5B5D; margin: 4px 0 0 0;">Perbandingan respon mahasiswa, penyelesaian tiket, dan keputusan tinjauan validator.</p>
            </div>

            <div style="position: relative; height: 185px; margin-bottom: 14px;">
                <canvas id="qualitySummaryChart"></canvas>
            </div>

            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; border-top: 1px solid #F3ECEC; padding-top: 12px;">
                <div style="background: #FAF7F7; padding: 9px 11px; border-radius: 8px;">
                    <div style="font-size: 11px; color: #6B5B5D;">FAQ Kurang Membantu</div>
                    <div style="font-size: 16px; font-weight: 800; color: #C93535;">{{ $charts['quality']['unhelpful_faq_count'] }}</div>
                    <div style="font-size: 10.5px; color: #948486;">Skor &lt; 70% membantu</div>
                </div>
                <div style="background: #FAF7F7; padding: 9px 11px; border-radius: 8px;">
                    <div style="font-size: 11px; color: #6B5B5D;">Tiket Menunggu</div>
                    <div style="font-size: 16px; font-weight: 800; color: #B4690E;">{{ $charts['quality']['ticket_pending'] }}</div>
                    <div style="font-size: 10.5px; color: #948486;">Dari {{ $charts['quality']['total_tickets'] }} tiket</div>
                </div>
                <div style="background: #FAF7F7; padding: 9px 11px; border-radius: 8px;">
                    <div style="font-size: 11px; color: #6B5B5D;">Total Review Validator</div>
                    <div style="font-size: 16px; font-weight: 800; color: #1F1415;">{{ $charts['quality']['reviews']['total'] }}</div>
                    <div style="font-size: 10.5px; color: #948486;">{{ $charts['quality']['reviews']['approved'] }} setuju &bull; {{ $charts['quality']['reviews']['revision'] }} revisi</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. TABEL RINGKAS: TOP 5 FAQ TERPOPULER & LOG DUPLIKASI TERBARU -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 20px;">
        <!-- Top 5 FAQ Terpopuler -->
        <div class="faq-table-container" style="padding: 0;">
            <div style="padding: 16px 20px; border-bottom: 1px solid #F3ECEC; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 15px; font-weight: 700; color: #1F1415; margin: 0;">Top 5 FAQ Paling Banyak Dilihat</h2>
                <a href="{{ route('faqs.index') }}" class="skmk-link-action" style="font-size: 12.5px;">Lihat semua &rarr;</a>
            </div>
            <table class="faq-custom-table">
                <thead>
                    <tr>
                        <th style="padding: 10px 20px; font-size: 11px;">PERTANYAAN</th>
                        <th style="padding: 10px 16px; font-size: 11px; text-align: right;">DILIHAT</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topViewedFaqs as $topFaq)
                        <tr>
                            <td style="padding: 12px 20px;">
                                <a href="{{ route('faqs.show', ['faq' => $topFaq->id, 'from' => 'index']) }}" style="font-weight: 600; font-size: 13px; color: #1F1415; text-decoration: none;">
                                    {{ Str::limit($topFaq->pertanyaan, 75) }}
                                </a>
                            </td>
                            <td style="padding: 12px 16px; text-align: right; font-weight: 700; color: #8B0D18; font-size: 13px; white-space: nowrap;">
                                {{ number_format($topFaq->views ?? 0) }}x
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" style="text-align: center; padding: 24px; color: #948486; font-size: 13px;">
                                Belum ada FAQ yang dipublikasikan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- 5 Deteksi Indikasi Duplikasi Terbaru -->
        <div class="faq-table-container" style="padding: 0;">
            <div style="padding: 16px 20px; border-bottom: 1px solid #F3ECEC; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 15px; font-weight: 700; color: #1F1415; margin: 0;">Deteksi Indikasi Duplikasi Terbaru</h2>
                <span style="font-size: 12px; color: #948486;">{{ $charts['duplication']['total_log_events'] }} total catatan</span>
            </div>
            <table class="faq-custom-table">
                <thead>
                    <tr>
                        <th style="padding: 10px 20px; font-size: 11px;">FAQ BARU &amp; PEMBANDING</th>
                        <th style="padding: 10px 16px; font-size: 11px; text-align: right;">SKOR</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($charts['duplication']['recent_duplicates'] as $dup)
                        <tr>
                            <td style="padding: 12px 20px;">
                                <a href="{{ route('faqs.show', $dup['faq_id']) }}" style="font-weight: 600; font-size: 13px; color: #1F1415; text-decoration: none; display: block;">
                                    #{{ $dup['faq_id'] }}: {{ Str::limit($dup['faq_title'], 55) }}
                                </a>
                                <div style="font-size: 11.5px; color: #6B5B5D; margin-top: 2px;">
                                    Mirip dengan #{{ $dup['similar_faq_id'] }}: {{ Str::limit($dup['similar_title'], 48) }}
                                </div>
                            </td>
                            <td style="padding: 12px 16px; text-align: right; white-space: nowrap;">
                                <span style="background: #FFF4EB; color: #B4690E; border: 1px solid #F5DFB0; padding: 3px 8px; border-radius: 9999px; font-size: 11.5px; font-weight: 700;">
                                    {{ $dup['score_percentage'] }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" style="text-align: center; padding: 24px; color: #948486; font-size: 13px;">
                                Belum ada pengajuan FAQ yang memicu peringatan duplikasi (&ge; 60%).
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchTrendData = @json($charts['search_trend']);
    const faqStatusData   = @json($charts['faq_status']);
    const duplicationData = @json($charts['duplication']);
    const categoryData    = @json($charts['categories']);
    const qualityData     = @json($charts['quality']);

    const commonFont = { family: 'Inter, system-ui, sans-serif', size: 12 };
    const tooltipTheme = {
        backgroundColor: '#1F1415',
        titleColor: '#FFFFFF',
        bodyColor: '#F6F0F0',
        padding: 10,
        cornerRadius: 8
    };

    // ── 1. GRAFIK TREN PENCARIAN HARIAN (INTERAKTIF LINE / BAR) ─────────────
    let trendChartInstance = null;
    const trendCanvas = document.getElementById('searchTrendChart');

    function renderTrendChart(chartType) {
        if (!trendCanvas) return;
        if (trendChartInstance) {
            trendChartInstance.destroy();
        }

        const isLine = chartType === 'line';
        trendChartInstance = new Chart(trendCanvas, {
            type: chartType,
            data: {
                labels: searchTrendData.labels,
                datasets: [
                    {
                        label: 'Total Pencarian',
                        data: searchTrendData.total,
                        borderColor: '#8B0D18',
                        backgroundColor: isLine ? 'rgba(139, 13, 24, 0.10)' : 'rgba(139, 13, 24, 0.85)',
                        borderWidth: isLine ? 2.5 : 1,
                        fill: isLine,
                        tension: 0.35,
                        pointRadius: isLine ? 3 : 0,
                        pointHoverRadius: 5,
                        borderRadius: isLine ? 0 : 4
                    },
                    {
                        label: 'Terjawab FAQ',
                        data: searchTrendData.answered,
                        borderColor: '#0F766E',
                        backgroundColor: isLine ? 'rgba(15, 118, 110, 0.08)' : 'rgba(15, 118, 110, 0.85)',
                        borderWidth: isLine ? 2 : 1,
                        fill: false,
                        tension: 0.35,
                        pointRadius: isLine ? 2.5 : 0,
                        pointHoverRadius: 5,
                        borderRadius: isLine ? 0 : 4
                    },
                    {
                        label: 'Tanpa Hasil (Gap)',
                        data: searchTrendData.unanswered,
                        borderColor: '#C93535',
                        backgroundColor: isLine ? 'rgba(201, 53, 53, 0.10)' : 'rgba(201, 53, 53, 0.80)',
                        borderWidth: isLine ? 2 : 1,
                        borderDash: isLine ? [5, 4] : [],
                        fill: false,
                        tension: 0.35,
                        pointRadius: isLine ? 2.5 : 0,
                        pointHoverRadius: 5,
                        borderRadius: isLine ? 0 : 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 16, font: commonFont, color: '#3E2F30' }
                    },
                    tooltip: tooltipTheme
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#6B5B5D', font: commonFont, maxTicksLimit: 12 }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#6B5B5D', font: commonFont },
                        grid: { color: '#F3ECEC' }
                    }
                }
            }
        });
    }

    renderTrendChart('line');

    window.switchTrendChartType = function (type) {
        renderTrendChart(type);
        const btnLine = document.getElementById('btnTrendLine');
        const btnBar  = document.getElementById('btnTrendBar');
        if (type === 'line') {
            btnLine.style.background = '#8B0D18'; btnLine.style.color = '#FFFFFF';
            btnBar.style.background  = 'transparent'; btnBar.style.color = '#6B5B5D';
        } else {
            btnBar.style.background  = '#8B0D18'; btnBar.style.color = '#FFFFFF';
            btnLine.style.background = 'transparent'; btnLine.style.color = '#6B5B5D';
        }
    };

    // ── 2. GRAFIK DISTRIBUSI STATUS FAQ (DOUGHNUT) ─────────────────────────
    const statusCanvas = document.getElementById('faqStatusChart');
    if (statusCanvas) {
        const hasStatus = faqStatusData.total > 0;
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: hasStatus ? faqStatusData.labels : ['Belum Ada Data'],
                datasets: [{
                    data: hasStatus ? faqStatusData.counts : [1],
                    backgroundColor: hasStatus ? faqStatusData.colors : ['#ECE4E5'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        ...tooltipTheme,
                        callbacks: {
                            label: function (ctx) {
                                if (!hasStatus) return 'Belum ada FAQ tersimpan';
                                const total = faqStatusData.total || 1;
                                const pct = ((ctx.parsed / total) * 100).toFixed(1);
                                return ` ${ctx.label}: ${ctx.parsed} FAQ (${pct}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    // ── 3. GRAFIK RASIO DUPLIKASI TF-IDF (DOUGHNUT) ────────────────────────
    const dupCanvas = document.getElementById('duplicationChart');
    if (dupCanvas) {
        const hasFaqForDup = duplicationData.total_faqs > 0;
        new Chart(dupCanvas, {
            type: 'doughnut',
            data: {
                labels: hasFaqForDup ? duplicationData.labels : ['Belum Ada Data'],
                datasets: [{
                    data: hasFaqForDup ? duplicationData.counts : [1],
                    backgroundColor: hasFaqForDup ? duplicationData.colors : ['#ECE4E5'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        ...tooltipTheme,
                        callbacks: {
                            label: function (ctx) {
                                if (!hasFaqForDup) return 'Belum ada data FAQ';
                                const total = duplicationData.total_faqs || 1;
                                const pct = ((ctx.parsed / total) * 100).toFixed(1);
                                return ` ${ctx.label}: ${ctx.parsed} FAQ (${pct}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    // ── 4. GRAFIK KATEGORI: JUMLAH FAQ VS TOTAL VIEWS (SWITCHABLE BAR) ─────
    let categoryChartInstance = null;
    const catCanvas = document.getElementById('categoryPerformanceChart');

    function renderCategoryChart(mode) {
        if (!catCanvas) return;
        if (categoryChartInstance) {
            categoryChartInstance.destroy();
        }

        const datasets = mode === 'views'
            ? [{
                label: 'Total Dilihat (Views)',
                data: categoryData.views,
                backgroundColor: 'rgba(139, 13, 24, 0.85)',
                borderRadius: 6,
                maxBarThickness: 28
            }]
            : [
                {
                    label: 'Dipublikasikan',
                    data: categoryData.published,
                    backgroundColor: '#0F766E',
                    borderRadius: 4,
                    maxBarThickness: 28
                },
                {
                    label: 'Draf / Antrean / Lainnya',
                    data: categoryData.other,
                    backgroundColor: '#E5A032',
                    borderRadius: 4,
                    maxBarThickness: 28
                }
            ];

        categoryChartInstance = new Chart(catCanvas, {
            type: 'bar',
            data: {
                labels: categoryData.labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 12, font: commonFont, color: '#3E2F30' }
                    },
                    tooltip: tooltipTheme
                },
                scales: {
                    x: {
                        stacked: mode === 'faq',
                        grid: { display: false },
                        ticks: { color: '#6B5B5D', font: { family: commonFont.family, size: 11 } }
                    },
                    y: {
                        stacked: mode === 'faq',
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#6B5B5D', font: commonFont },
                        grid: { color: '#F3ECEC' }
                    }
                }
            }
        });
    }

    renderCategoryChart('faq');

    window.switchCategoryMetric = function (mode) {
        renderCategoryChart(mode);
        const btnFaq   = document.getElementById('btnCatFaq');
        const btnViews = document.getElementById('btnCatViews');
        if (mode === 'faq') {
            btnFaq.style.background   = '#8B0D18'; btnFaq.style.color   = '#FFFFFF';
            btnViews.style.background = 'transparent'; btnViews.style.color = '#6B5B5D';
        } else {
            btnViews.style.background = '#8B0D18'; btnViews.style.color = '#FFFFFF';
            btnFaq.style.background   = 'transparent'; btnFaq.style.color   = '#6B5B5D';
        }
    };

    // ── 5. GRAFIK RINGKASAN KUALITAS, TIKET & VALIDASI (HORIZONTAL BAR) ──────
    const qualityCanvas = document.getElementById('qualitySummaryChart');
    if (qualityCanvas) {
        new Chart(qualityCanvas, {
            type: 'bar',
            data: {
                labels: [
                    'Vote Membantu',
                    'Vote Tdk Membantu',
                    'Tiket Dijawab',
                    'Tiket Menunggu',
                    'Validasi Disetujui',
                    'Validasi Revisi',
                    'Validasi Ditolak'
                ],
                datasets: [{
                    label: 'Jumlah',
                    data: [
                        qualityData.helpful,
                        qualityData.not_helpful,
                        qualityData.ticket_answered,
                        qualityData.ticket_pending,
                        qualityData.reviews.approved,
                        qualityData.reviews.revision,
                        qualityData.reviews.rejected
                    ],
                    backgroundColor: [
                        '#0F766E',
                        '#C93535',
                        '#4F46E5',
                        '#D97706',
                        '#059669',
                        '#E5A032',
                        '#991B1B'
                    ],
                    borderRadius: 5,
                    maxBarThickness: 20
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: tooltipTheme
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#6B5B5D', font: { family: commonFont.family, size: 11 } },
                        grid: { color: '#F3ECEC' }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { color: '#3E2F30', font: { family: commonFont.family, size: 11.5 } }
                    }
                }
            }
        });
    }
});
</script>
@endpush
