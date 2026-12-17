@extends('layouts.app', [
    'title' => 'Log Aktivitas Sistem - SKMS'
])

@section('content')
@php
    $roleLabels = [
        'super_admin' => 'Super Admin',
        'validator'   => 'Validator',
        'data_entry'  => 'Data Entry',
    ];

    $roleBadgeStyles = [
        'super_admin' => 'background-color: #F3E8FF; color: #7E22CE; border: 1px solid #E9D5FF;',
        'validator'   => 'background-color: #EEF2FF; color: #4338CA; border: 1px solid #C7D2FE;',
        'data_entry'  => 'background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;',
    ];

    $typeConfigs = [
        'autentikasi' => ['label' => 'Login / Logout',  'style' => 'background-color: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE;'],
        'auth'        => ['label' => 'Login / Logout',  'style' => 'background-color: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE;'],
        'validasi'    => ['label' => 'Validasi Staf',    'style' => 'background-color: #ECFDF5; color: #047857; border: 1px solid #A7F3D0;'],
        'faq'         => ['label' => 'Kelola FAQ',       'style' => 'background-color: #FDF2F3; color: #8B0D18; border: 1px solid #F1CFD3;'],
        'kategori'    => ['label' => 'Kelola Kategori',  'style' => 'background-color: #FFF7ED; color: #C2410C; border: 1px solid #FED7AA;'],
        'pengguna'    => ['label' => 'Kelola Pengguna',  'style' => 'background-color: #FAF5FF; color: #7E22CE; border: 1px solid #E9D5FF;'],
        'user'        => ['label' => 'Kelola Pengguna',  'style' => 'background-color: #FAF5FF; color: #7E22CE; border: 1px solid #E9D5FF;'],
        'fakultas'    => ['label' => 'Kelola Fakultas',  'style' => 'background-color: #F0FDFA; color: #0F766E; border: 1px solid #99F6E4;'],
        'mahasiswa'   => ['label' => 'Kelola Mahasiswa', 'style' => 'background-color: #F0F9FF; color: #0369A1; border: 1px solid #BAE6FD;'],
        'umum'        => ['label' => 'Umum / Ekspor',    'style' => 'background-color: #F1F5F9; color: #475569; border: 1px solid #CBD5E1;'],
        'general'     => ['label' => 'Umum / Ekspor',    'style' => 'background-color: #F1F5F9; color: #475569; border: 1px solid #CBD5E1;'],
    ];

    $hasActiveFilters = ($category !== 'all') || ($userId !== '') || ($role !== 'all') || ($search !== '') || ($startDate !== '') || ($endDate !== '');
@endphp

<div class="validator-page-container">

    <!-- Page Intro Header -->
    <div class="skmk-page-intro">
        <div>
            <h1 class="skmk-page-main-title">Log aktivitas sistem</h1>
            <p class="skmk-page-subtitle">Pantau rekaman login/logout, perubahan data, dan aktivitas validasi staf secara menyeluruh.</p>
        </div>
        <div>
            <a href="{{ route('activity_logs.export', request()->query()) }}" class="btn-secondary" style="display: inline-flex; align-items: center; gap: 7px; padding: 9px 15px; font-size: 13px; text-decoration: none; color: #3E2F30;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                <span>Ekspor CSV</span>
            </a>
        </div>
    </div>

    <!-- Card Utama Tabs + Filter + Tabel -->
    <div class="faq-table-container" style="padding: 0; overflow: visible;">

        <!-- Top Inline Tabs (Semua, Login & Logout, CRUD Data, Validasi Staf) -->
        <div style="padding: 16px 24px 0 24px; border-bottom: 1px solid #F3ECEC; display: flex; align-items: center; gap: 22px; flex-wrap: wrap;">
            <a href="{{ route('activity_logs.index', array_merge(request()->except('category', 'page'), ['category' => 'all'])) }}"
               style="padding-bottom: 12px; text-decoration: none; font-size: 13.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; border-bottom: 2px solid {{ $category === 'all' ? '#8B0D18' : 'transparent' }}; color: {{ $category === 'all' ? '#8B0D18' : '#6B5B5D' }};">
                <span>Semua aktivitas</span>
                <span style="background: {{ $category === 'all' ? '#FDF2F3' : '#F6F0F0' }}; color: {{ $category === 'all' ? '#8B0D18' : '#6B5B5D' }}; font-size: 11.5px; padding: 1px 8px; border-radius: 9999px;">{{ $countAll }}</span>
            </a>

            <a href="{{ route('activity_logs.index', array_merge(request()->except('page'), ['category' => 'auth'])) }}"
               style="padding-bottom: 12px; text-decoration: none; font-size: 13.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; border-bottom: 2px solid {{ $category === 'auth' ? '#8B0D18' : 'transparent' }}; color: {{ $category === 'auth' ? '#8B0D18' : '#6B5B5D' }};">
                <span>Login &amp; logout</span>
                <span style="background: {{ $category === 'auth' ? '#EFF6FF' : '#F6F0F0' }}; color: {{ $category === 'auth' ? '#1D4ED8' : '#6B5B5D' }}; font-size: 11.5px; padding: 1px 8px; border-radius: 9999px;">{{ $countAuth }}</span>
            </a>

            <a href="{{ route('activity_logs.index', array_merge(request()->except('page'), ['category' => 'crud'])) }}"
               style="padding-bottom: 12px; text-decoration: none; font-size: 13.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; border-bottom: 2px solid {{ $category === 'crud' ? '#8B0D18' : 'transparent' }}; color: {{ $category === 'crud' ? '#8B0D18' : '#6B5B5D' }};">
                <span>Kelola data</span>
                <span style="background: {{ $category === 'crud' ? '#FDF2F3' : '#F6F0F0' }}; color: {{ $category === 'crud' ? '#8B0D18' : '#6B5B5D' }}; font-size: 11.5px; padding: 1px 8px; border-radius: 9999px;">{{ $countCrud }}</span>
            </a>

            <a href="{{ route('activity_logs.index', array_merge(request()->except('page'), ['category' => 'validasi'])) }}"
               style="padding-bottom: 12px; text-decoration: none; font-size: 13.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; border-bottom: 2px solid {{ $category === 'validasi' ? '#8B0D18' : 'transparent' }}; color: {{ $category === 'validasi' ? '#8B0D18' : '#6B5B5D' }};">
                <span>Validasi staf</span>
                <span style="background: {{ $category === 'validasi' ? '#ECFDF5' : '#F6F0F0' }}; color: {{ $category === 'validasi' ? '#047857' : '#6B5B5D' }}; font-size: 11.5px; padding: 1px 8px; border-radius: 9999px;">{{ $countValidasi }}</span>
            </a>
        </div>

        <!-- Filter & Search Bar -->
        <div style="padding: 16px 24px; border-bottom: 1px solid #F3ECEC;">
            <form method="GET" action="{{ route('activity_logs.index') }}" id="logFilterForm" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                @if($category !== 'all')
                    <input type="hidden" name="category" value="{{ $category }}">
                @endif

                <!-- Cari teks / nama / IP -->
                <div class="faq-search-wrapper" style="flex: 1; min-width: 220px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#948486" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari detail aktivitas, nama staf, atau IP..."
                           class="faq-search-field"
                           autocomplete="off">
                </div>

                <!-- Filter Staf -->
                <div class="faq-select-wrapper" style="width: 195px;">
                    <select name="user_id" onchange="document.getElementById('logFilterForm').submit()" class="faq-category-dropdown">
                        <option value="">Semua pengguna</option>
                        <option value="system" {{ $userId === 'system' ? 'selected' : '' }}>Sistem / Tidak Terautentikasi</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ (string) $userId === (string) $u->id ? 'selected' : '' }}>
                                {{ $u->name }} ({{ $roleLabels[$u->role] ?? $u->role }})
                            </option>
                        @endforeach
                    </select>
                    <svg class="chevron-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#6B5B5D" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </div>

                <!-- Filter Peran -->
                <div class="faq-select-wrapper" style="width: 155px;">
                    <select name="role" onchange="document.getElementById('logFilterForm').submit()" class="faq-category-dropdown">
                        <option value="all" {{ $role === 'all' ? 'selected' : '' }}>Semua peran</option>
                        <option value="super_admin" {{ $role === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="validator" {{ $role === 'validator' ? 'selected' : '' }}>Validator</option>
                        <option value="data_entry" {{ $role === 'data_entry' ? 'selected' : '' }}>Data Entry</option>
                    </select>
                    <svg class="chevron-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#6B5B5D" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </div>

                <!-- Filter Rentang Tanggal -->
                <div style="display: inline-flex; align-items: center; gap: 8px; flex-wrap: nowrap; flex-shrink: 0;">
                    <input type="date" name="start_date" value="{{ $startDate }}" title="Dari tanggal"
                           style="height: 41px; padding: 0 10px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13px; color: #3E2F30; background: #FFFFFF; font-family: inherit;">
                    <span style="font-size: 12.5px; color: #948486; white-space: nowrap;">s/d</span>
                    <input type="date" name="end_date" value="{{ $endDate }}" title="Sampai tanggal"
                           style="height: 41px; padding: 0 10px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13px; color: #3E2F30; background: #FFFFFF; font-family: inherit;">
                </div>

                <!-- Jumlah Per Halaman -->
                <div class="faq-select-wrapper" style="width: 88px;">
                    <select name="per_page" title="Jumlah data per halaman" onchange="document.getElementById('logFilterForm').submit()" class="faq-category-dropdown">
                        @foreach([10, 15, 25, 50, 100] as $size)
                            <option value="{{ $size }}" {{ (int) $perPage === $size ? 'selected' : '' }}>
                                {{ $size }}
                            </option>
                        @endforeach
                    </select>
                    <svg class="chevron-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#6B5B5D" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </div>

                <button type="submit" class="btn-filter-search" style="padding: 9px 18px;">Terapkan</button>

                @if($hasActiveFilters)
                    <a href="{{ route('activity_logs.index') }}" class="btn-secondary" style="padding: 8px 13px; font-size: 12.5px; text-decoration: none; color: #6B5B5D;">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Tabel Log Aktivitas -->
        <div class="table-responsive">
            <table class="faq-custom-table">
                <thead>
                    <tr>
                        <th style="font-size: 11px; letter-spacing: 0.6px; text-transform: uppercase; color: #6B5B5D; padding: 12px 24px; width: 165px;">WAKTU</th>
                        <th style="font-size: 11px; letter-spacing: 0.6px; text-transform: uppercase; color: #6B5B5D; padding: 12px 18px; width: 190px;">PENGGUNA / STAF</th>
                        <th style="font-size: 11px; letter-spacing: 0.6px; text-transform: uppercase; color: #6B5B5D; padding: 12px 18px; width: 150px;">MODUL / KATEGORI</th>
                        <th style="font-size: 11px; letter-spacing: 0.6px; text-transform: uppercase; color: #6B5B5D; padding: 12px 24px;">DETAIL AKTIVITAS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        @php
                            $normType = $log->normalized_type;
                            $typeCfg = $typeConfigs[$normType] ?? [
                                'label' => ucfirst($normType),
                                'style' => 'background-color: #F1F5F9; color: #475569; border: 1px solid #CBD5E1;',
                            ];
                            $isFailedAuth = in_array($normType, ['autentikasi', 'auth'], true) && \Illuminate\Support\Str::contains($log->aktivitas, 'gagal');
                            if ($isFailedAuth) {
                                $typeCfg = [
                                    'label' => 'Login Gagal',
                                    'style' => 'background-color: #FDF2F2; color: #C93535; border: 1px solid #F5C6C6;',
                                ];
                            }
                        @endphp
                        <tr>
                            <td style="padding: 14px 24px; vertical-align: top;">
                                <div style="font-size: 13px; font-weight: 600; color: #1F1415;">
                                    {{ $log->created_at ? $log->created_at->format('d M Y, H:i:s') : '-' }}
                                </div>
                                <div style="font-size: 11.5px; color: #948486; margin-top: 2px;">
                                    {{ $log->created_at ? $log->created_at->diffForHumans() : '' }}
                                </div>
                            </td>

                            <td style="padding: 14px 18px; vertical-align: top;">
                                @if($log->user)
                                    <div style="font-size: 13.5px; font-weight: 600; color: #1F1415; margin-bottom: 4px;">
                                        {{ $log->user->name }}
                                    </div>
                                    <span style="display: inline-block; padding: 2px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600; {{ $roleBadgeStyles[$log->user->role] ?? 'background: #F1F5F9; color: #475569;' }}">
                                        {{ $roleLabels[$log->user->role] ?? ucfirst($log->user->role) }}
                                    </span>
                                @else
                                    <div style="font-size: 13px; font-weight: 500; color: #6B5B5D;">
                                        Sistem / Tamu
                                    </div>
                                    <span style="display: inline-block; padding: 2px 8px; border-radius: 9999px; font-size: 11px; font-weight: 600; background: #F6F0F0; color: #948486;">
                                        Tidak terautentikasi
                                    </span>
                                @endif
                            </td>

                            <td style="padding: 14px 18px; vertical-align: top;">
                                <span style="display: inline-block; padding: 4px 10px; border-radius: 9999px; font-size: 11.5px; font-weight: 600; white-space: nowrap; {{ $typeCfg['style'] }}">
                                    {{ $typeCfg['label'] }}
                                </span>
                            </td>

                            <td style="padding: 14px 24px; vertical-align: top;">
                                <div style="font-size: 13.5px; color: #3E2F30; line-height: 1.5; overflow-wrap: anywhere; word-break: break-word;">
                                    {{ $log->aktivitas }}
                                </div>
                                @if(!is_null($log->faq_id))
                                    <div style="font-size: 12.5px; color: #6B5B5D; margin-top: 3px; font-weight: 500;" @if($log->faq) title="{{ $log->faq->pertanyaan }}" @endif>
                                        faq id : {{ $log->faq_id }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 46px 24px; color: #948486; font-size: 13.5px;">
                                Tidak ada rekaman aktivitas yang sesuai dengan filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        @if($logs->hasPages() || $logs->total() > 0)
            <div class="table-pagination-footer">
                @if($logs->hasPages())
                    {{ $logs->links('vendor.pagination.custom') }}
                @else
                    <div class="pagination-summary">
                        Menampilkan <strong>1</strong>–<strong>{{ $logs->total() }}</strong> dari <strong>{{ $logs->total() }}</strong> log aktivitas
                    </div>
                @endif
            </div>
        @endif

    </div>
</div>
@endsection
