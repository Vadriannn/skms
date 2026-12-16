<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SKMS - Student Knowledge Management System' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>

    <div class="app-container">
        <!-- SIDEBAR -->
        <aside class="app-sidebar">
            <!-- Brand Header (SKMK Dual-Tone Book Logo) -->
            <div class="sidebar-header" style="padding: 22px 20px 14px 20px;">
                <svg width="34" height="34" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink: 0;">
                    <path d="M4 7.5C4 6.11929 5.11929 5 6.5 5C10.5 5 14.5 6.5 17.5 9V14.5L21 17.5L17.5 20.5V29.5C14.5 27 10.5 25.5 6.5 25.5C5.11929 25.5 4 24.3807 4 23V7.5Z" fill="#8B0D18"/>
                    <path d="M32 7.5C32 6.11929 30.8807 5 29.5 5C25.5 5 21.5 6.5 18.5 9V14L22 17.5L18.5 21V29.5C21.5 27 25.5 25.5 29.5 25.5C30.8807 25.5 32 24.3807 32 23V7.5Z" fill="#E5A032"/>
                </svg>
                <div style="display: flex; flex-direction: column; line-height: 1.15;">
                    <span class="brand-title" style="font-size: 19px; font-weight: 800; color: #1F1415; letter-spacing: -0.4px;">SKMS</span>
                    <span style="font-size: 11px; color: #6B5B5D; font-weight: 500; margin-top: 2px;">Knowledge, connected.</span>
                </div>
            </div>

            <div class="sidebar-scroll-nav">
                @php
                    $role = Auth::check() ? Auth::user()->role : null;
                @endphp
                <ul class="sidebar-menu">
                    <li>
                        <a href="{{ $role === 'validator' ? route('validator.dashboard') : route('dashboard') }}" class="sidebar-link {{ (request()->routeIs('dashboard*') || request()->routeIs('validator.dashboard')) ? 'active' : '' }}" style="padding: 10px 14px;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    @if($role === 'validator')
                        @php
                            $pendingCount = \App\Models\Faq::where('status', 'menunggu')->count();
                            $vUnhelpfulCount = \App\Models\Faq::unhelpful()->count();
                            $valInfoActive = request()->routeIs('faqs.index')
                                || request()->routeIs('validator.disetujui')
                                || request()->routeIs('validator.semua_faq')
                                || request()->routeIs('faqs.unhelpful');
                        @endphp
                        <li>
                            <a href="{{ route('validator.antrian') }}" class="sidebar-link {{ request()->routeIs('validator.antrian') || request()->routeIs('validator.faq.*') ? 'active' : '' }}" style="padding: 10px 14px;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M8 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2h-2"></path>
                                    <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                                    <line x1="9" y1="12" x2="15" y2="12"></line>
                                    <line x1="9" y1="16" x2="13" y2="16"></line>
                                </svg>
                                <span>Antrean validasi</span>
                                @if($pendingCount > 0)
                                    <span class="sidebar-badge">{{ $pendingCount }}</span>
                                @endif
                            </a>
                        </li>

                        <li class="sidebar-group {{ $valInfoActive ? 'is-open has-active' : '' }}">
                            <button type="button" class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)" aria-expanded="{{ $valInfoActive ? 'true' : 'false' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                </svg>
                                <span>Informasi &amp; Riwayat</span>
                                <span class="sidebar-group-meta">
                                    @if($vUnhelpfulCount > 0)
                                        <span class="sidebar-group-dot" title="{{ $vUnhelpfulCount }} FAQ dinilai kurang membantu"></span>
                                    @endif
                                    <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                </span>
                            </button>
                            <ul class="sidebar-submenu">
                                <li>
                                    <a href="{{ route('faqs.index') }}" class="sidebar-sublink {{ request()->routeIs('faqs.index') || request()->routeIs('validator.disetujui') ? 'active' : '' }}">
                                        <span>Daftar informasi</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('validator.semua_faq') }}" class="sidebar-sublink {{ request()->routeIs('validator.semua_faq') ? 'active' : '' }}">
                                        <span>Riwayat validasi</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('faqs.unhelpful') }}" class="sidebar-sublink {{ request()->routeIs('faqs.unhelpful') ? 'active' : '' }}">
                                        <span>FAQ tidak membantu</span>
                                        @if($vUnhelpfulCount > 0)
                                            <span class="sidebar-badge" style="background-color: #FDF2F2; color: #C93535;">{{ $vUnhelpfulCount }}</span>
                                        @endif
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li>
                            <a href="{{ route('analytics.performance') }}" class="sidebar-link {{ request()->routeIs('analytics.performance*') ? 'active' : '' }}" style="padding: 10px 14px;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                                </svg>
                                <span>Performa sistem</span>
                            </a>
                        </li>
                    @else
                        @php
                            $unhelpfulCount = \App\Models\Faq::unhelpful()->count();
                            $revisiCount = \App\Models\Faq::where('status', 'revisi')->count();
                            $pendingTicketCount = \App\Models\QuestionSubmission::where('status', 'menunggu')->count();

                            $faqGroupActive = request()->routeIs('faqs.*');
                            $analyticsGroupActive = request()->routeIs('analytics.*');
                            $adminGroupActive = request()->routeIs('users.*')
                                || request()->routeIs('categories.*')
                                || request()->routeIs('faculties.*')
                                || request()->routeIs('activity_logs.*');
                        @endphp

                        {{-- Grup 1: Manajemen FAQ --}}
                        <li class="sidebar-group {{ $faqGroupActive ? 'is-open has-active' : '' }}">
                            <button type="button" class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)" aria-expanded="{{ $faqGroupActive ? 'true' : 'false' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                </svg>
                                <span>Manajemen FAQ</span>
                                <span class="sidebar-group-meta">
                                    @if(($unhelpfulCount + $revisiCount) > 0)
                                        <span class="sidebar-group-dot" title="Ada FAQ perlu revisi atau kurang membantu"></span>
                                    @endif
                                    <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                </span>
                            </button>
                            <ul class="sidebar-submenu">
                                <li>
                                    <a href="{{ route('faqs.index') }}" class="sidebar-sublink {{ request()->routeIs('faqs.index') ? 'active' : '' }}">
                                        <span>Daftar informasi</span>
                                    </a>
                                </li>
                                @if(in_array($role, ['data_entry', 'super_admin']))
                                <li>
                                    <a href="{{ route('faqs.submissions') }}" class="sidebar-sublink {{ request()->routeIs('faqs.submissions') || request()->routeIs('faqs.create') || request()->routeIs('faqs.edit') || request()->routeIs('faqs.show') ? 'active' : '' }}">
                                        <span>Pengajuan &amp; draf</span>
                                        @if($revisiCount > 0)
                                            <span class="sidebar-badge" style="background-color: #FDF2F2; color: #C93535;" title="{{ $revisiCount }} FAQ perlu revisi">{{ $revisiCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                @endif
                                <li>
                                    <a href="{{ route('faqs.unhelpful') }}" class="sidebar-sublink {{ request()->routeIs('faqs.unhelpful') ? 'active' : '' }}">
                                        <span>FAQ tidak membantu</span>
                                        @if($unhelpfulCount > 0)
                                            <span class="sidebar-badge" style="background-color: #FDF2F2; color: #C93535;" title="{{ $unhelpfulCount }} FAQ dinilai kurang membantu (< 70%)">{{ $unhelpfulCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                @if(in_array($role, ['data_entry', 'super_admin']))
                                <li>
                                    <a href="{{ route('faqs.history') }}" class="sidebar-sublink {{ request()->routeIs('faqs.history') ? 'active' : '' }}">
                                        <span>Riwayat pengajuan</span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>

                        @if(in_array($role, ['data_entry', 'super_admin']))
                        {{-- Menu Langsung: Tiket Pertanyaan --}}
                        <li>
                            <a href="{{ route('questions.index') }}" class="sidebar-link {{ request()->routeIs('questions.*') ? 'active' : '' }}" style="padding: 10px 14px;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                    <line x1="9" y1="9" x2="15" y2="9"></line>
                                    <line x1="9" y1="13" x2="13" y2="13"></line>
                                </svg>
                                <span>Tiket pertanyaan</span>
                                @if($pendingTicketCount > 0)
                                    <span class="sidebar-badge" title="{{ $pendingTicketCount }} pertanyaan mahasiswa menunggu tanggapan">{{ $pendingTicketCount }}</span>
                                @endif
                            </a>
                        </li>

                        {{-- Grup 2: Analitik --}}
                        <li class="sidebar-group {{ $analyticsGroupActive ? 'is-open has-active' : '' }}">
                            <button type="button" class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)" aria-expanded="{{ $analyticsGroupActive ? 'true' : 'false' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                                </svg>
                                <span>Analitik</span>
                                <span class="sidebar-group-meta">
                                    <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                </span>
                            </button>
                            <ul class="sidebar-submenu">
                                <li>
                                    <a href="{{ route('analytics.performance') }}" class="sidebar-sublink {{ request()->routeIs('analytics.performance*') ? 'active' : '' }}">
                                        <span>Performa sistem</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('analytics.knowledge_gap') }}" class="sidebar-sublink {{ request()->routeIs('analytics.knowledge_gap*') ? 'active' : '' }}">
                                        <span>Kesenjangan pengetahuan</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif

                        @if($role === 'super_admin')
                        {{-- Grup 3: Administrasi (Khusus Super Admin) --}}
                        <li class="sidebar-group {{ $adminGroupActive ? 'is-open has-active' : '' }}">
                            <button type="button" class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)" aria-expanded="{{ $adminGroupActive ? 'true' : 'false' }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="14" width="7" height="7"></rect>
                                    <rect x="3" y="14" width="7" height="7"></rect>
                                </svg>
                                <span>Administrasi</span>
                                <span class="sidebar-group-meta">
                                    <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                </span>
                            </button>
                            <ul class="sidebar-submenu">
                                <li>
                                    <a href="{{ route('users.index') }}" class="sidebar-sublink {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                        <span>Kelola pengguna</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('categories.index') }}" class="sidebar-sublink {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                                        <span>Kategori</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('faculties.index') }}" class="sidebar-sublink {{ request()->routeIs('faculties.*') ? 'active' : '' }}">
                                        <span>Fakultas &amp; Prodi</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('activity_logs.index') }}" class="sidebar-sublink {{ request()->routeIs('activity_logs.*') ? 'active' : '' }}">
                                        <span>Log aktivitas</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif
                    @endif
                </ul>
            </div>

            <!-- Footer: Pengaturan akun & Logout -->
            <div class="sidebar-bottom-fixed">
                <div class="sidebar-footer" style="display: flex; flex-direction: column; gap: 6px; padding: 12px;">
                    <a href="{{ route('settings.profile') }}" class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" style="padding: 9px 12px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                        </svg>
                        <span>Pengaturan akun</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="sidebar-logout-btn" style="padding: 9px 12px;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- MAIN SECTION -->
        <main class="app-main">
            <!-- Topbar Breadcrumb & Profil Pengguna (Sesuai Mockup SKMK) -->
            <header class="app-topbar" style="min-height: 58px; background: #FFFFFF; border-bottom: 1px solid var(--border-color); padding: 0 36px; position: sticky; top: 0; z-index: 30;">
                <div class="topbar-left" style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--text-muted);">
                    <span>Ruang kerja</span>
                    <span style="color: var(--text-subtle);">&rsaquo;</span>
                    <span style="color: var(--text-heading); font-weight: 600;">
                        @php
                            $crumbTitle = 'Dashboard';
                            if (request()->routeIs('faqs.index')) $crumbTitle = 'Daftar informasi';
                            elseif (request()->routeIs('faqs.unhelpful')) $crumbTitle = 'FAQ tidak membantu';
                            elseif (request()->routeIs('faqs.submissions')) $crumbTitle = 'Pengajuan & draf';
                            elseif (request()->routeIs('faqs.create')) $crumbTitle = 'Tambah informasi';
                            elseif (request()->routeIs('faqs.edit')) $crumbTitle = 'Edit informasi';
                            elseif (request()->routeIs('faqs.show')) $crumbTitle = 'Detail FAQ';
                            elseif (request()->routeIs('faqs.history')) $crumbTitle = 'Riwayat pengajuan';
                            elseif (request()->routeIs('questions.index')) $crumbTitle = 'Tiket pertanyaan';
                            elseif (request()->routeIs('questions.show')) $crumbTitle = 'Detail tiket pertanyaan';
                            elseif (request()->routeIs('validator.antrian')) $crumbTitle = 'Antrean validasi';
                            elseif (request()->routeIs('validator.faq.*')) $crumbTitle = 'Detail FAQ';
                            elseif (request()->routeIs('validator.semua_faq')) $crumbTitle = 'Riwayat validasi';
                            elseif (request()->routeIs('users.*')) $crumbTitle = 'Kelola pengguna';
                            elseif (request()->routeIs('categories.*')) $crumbTitle = 'Kategori';
                            elseif (request()->routeIs('faculties.*')) $crumbTitle = 'Fakultas & Prodi';
                            elseif (request()->routeIs('activity_logs.*')) $crumbTitle = 'Log aktivitas';
                            elseif (request()->routeIs('analytics.performance*')) $crumbTitle = 'Analitik performa sistem';
                            elseif (request()->routeIs('analytics.knowledge_gap*')) $crumbTitle = 'Kesenjangan pengetahuan';
                            elseif (request()->routeIs('settings.*')) $crumbTitle = 'Pengaturan akun';
                        @endphp
                        {{ $crumbTitle }}
                    </span>
                </div>
                <div class="topbar-right" style="display: flex; align-items: center; gap: 18px;">
                    @auth
                        @php
                            $user = Auth::user();
                            $roleLabels = [
                                'super_admin' => 'Administrator utama',
                                'validator'   => 'Pengelola pengetahuan',
                                'data_entry'  => 'Penyusun informasi',
                            ];
                        @endphp
                        <a href="{{ route('skms.beranda') }}" target="_blank" title="Buka Portal Mahasiswa" style="color: var(--text-muted); display: inline-flex; align-items: center; gap: 5px; font-size: 12.5px; text-decoration: none; padding: 5px 10px; border-radius: 6px; border: 1px solid var(--border-color); background: var(--bg-page);">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                            <span>Portal Mahasiswa</span>
                        </a>
                        <a href="{{ route('settings.profile') }}" class="user-profile-badge" style="text-decoration: none; gap: 10px;">
                            <div class="user-info-text" style="text-align: right;">
                                <div class="user-info-name" style="font-size: 13px; font-weight: 700; color: var(--text-heading);">{{ $user->name }}</div>
                                <div class="user-info-role" style="font-size: 11.5px; color: var(--text-muted);">{{ $roleLabels[$user->role] ?? ucfirst($user->role) }}</div>
                            </div>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#948486" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </a>
                    @endauth
                </div>
            </header>

            <!-- Page Header Optional Hook -->
            @hasSection('topbar_left')
                <div style="padding: 24px 36px 0 36px; max-width: 1200px;">
                    @yield('topbar_left')
                </div>
            @endif

            <!-- Content Body -->
            <div class="content-body" style="padding: 22px 36px 40px 36px;">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
        function toggleSidebarGroup(btn) {
            const group = btn.closest('.sidebar-group');
            if (!group) return;
            const isOpen = group.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
    </script>
    @stack('scripts')
</body>
</html>
