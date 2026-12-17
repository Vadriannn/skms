@extends('layouts.app', [
    'title' => 'Detail & Penanganan Tiket #' . $ticket->id . ' - SKMS'
])

@push('styles')
<style>
    /* ── AJAX MODAL PILIH FAQ LAMA ─────────────────────────────────── */
    .ajax-faq-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(31, 20, 21, 0.55);
        backdrop-filter: blur(3px);
        z-index: 999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .ajax-faq-modal-backdrop.is-open {
        display: flex;
    }

    .ajax-faq-modal-dialog {
        background: #FFFFFF;
        border: 1px solid #ECE4E5;
        border-radius: 16px;
        width: 100%;
        max-width: 820px;
        max-height: 86vh;
        display: flex;
        flex-direction: column;
        box-shadow: 0 24px 48px -12px rgba(31, 20, 21, 0.25);
        overflow: hidden;
    }

    .ajax-faq-modal-header {
        padding: 20px 24px 16px;
        border-bottom: 1px solid #F3ECEC;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
    }

    .ajax-faq-modal-search-bar {
        padding: 14px 24px;
        background: #FAF8F7;
        border-bottom: 1px solid #F3ECEC;
    }

    .ajax-faq-modal-body {
        padding: 16px 24px;
        overflow-y: auto;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .ajax-faq-item {
        border: 1.5px solid #ECE4E5;
        border-radius: 12px;
        padding: 14px 18px;
        background: #FFFFFF;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .ajax-faq-item:hover {
        border-color: #E5A032;
        background: #FAFDFC;
    }

    .ajax-faq-item.is-selected {
        border-color: #8B0D18;
        background: #FDF2F3;
        box-shadow: 0 0 0 3px rgba(139, 13, 24, 0.12);
    }

    .ajax-faq-modal-footer {
        padding: 14px 24px;
        border-top: 1px solid #F3ECEC;
        background: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .kbd-hint {
        display: inline-block;
        padding: 2px 6px;
        font-size: 11px;
        font-weight: 700;
        color: #1F1415;
        background: #F6F0F0;
        border: 1px solid #D5E0DC;
        border-radius: 4px;
    }

    /* ── OPSI B: GAYA 3 TAB TERFOKUS ───────────────────────────────── */
    .ticket-tab-bar {
        display: flex;
        gap: 6px;
        padding: 6px;
        background: #F6F0F0;
        border-radius: 11px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .ticket-tab-btn {
        flex: 1;
        min-width: 140px;
        padding: 10px 14px;
        border: 1px solid transparent;
        border-radius: 8px;
        background: transparent;
        color: #6B5B5D;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        transition: all 0.15s ease;
    }

    .ticket-tab-btn:hover {
        color: #1F1415;
        background: rgba(255, 255, 255, 0.65);
    }

    .ticket-tab-btn.is-active {
        background: #FFFFFF;
        color: #8B0D18;
        border-color: #ECE4E5;
        box-shadow: 0 2px 6px rgba(31, 20, 21, 0.06);
    }

    .ticket-tab-btn.is-active[data-tab="direct"] {
        color: #047857;
    }

    .ticket-tab-badge {
        font-size: 10.5px;
        font-weight: 800;
        padding: 1px 7px;
        border-radius: 999px;
        background: #FDF2F3;
        color: #8B0D18;
        border: 1px solid #F1CFD3;
    }

    .ticket-tab-panel {
        display: none;
    }

    .ticket-tab-panel.is-active {
        display: block;
    }

    .ticket-meta-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 9px 0;
        border-bottom: 1px solid #F3ECEC;
        font-size: 12.5px;
    }

    .ticket-meta-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .ticket-meta-label {
        color: #6B5B5D;
        flex-shrink: 0;
    }

    .ticket-meta-value {
        color: #1F1415;
        font-weight: 600;
        text-align: right;
        word-break: break-word;
    }

    .direct-reply-meta-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 16px;
    }

    @media (max-width: 768px) {
        .direct-reply-meta-grid {
            grid-template-columns: 1fr;
        }
    }

    .compact-rec-card {
        border: 1px solid #ECE4E5;
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 10px;
        background: #FAFBFB;
        transition: border-color 0.15s ease, background 0.15s ease;
    }

    .compact-rec-card:last-child {
        margin-bottom: 0;
    }

    .compact-rec-card:hover {
        border-color: #E5A032;
        background: #FFFFFF;
    }

    .compact-rec-details summary {
        font-size: 12px;
        font-weight: 600;
        color: #8B0D18;
        cursor: pointer;
        user-select: none;
        list-style: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 6px;
    }

    .compact-rec-details summary::-webkit-details-marker {
        display: none;
    }

    .compact-rec-details summary::before {
        content: '▸';
        font-size: 11px;
        transition: transform 0.15s ease;
    }

    .compact-rec-details[open] summary::before {
        transform: rotate(90deg);
    }

    .compact-rec-snippet {
        margin-top: 8px;
        font-size: 12px;
        color: #574A4C;
        line-height: 1.55;
        background: #FFFFFF;
        border: 1px solid #ECE4E5;
        border-radius: 8px;
        padding: 9px 11px;
        max-height: 140px;
        overflow-y: auto;
    }
</style>
@endpush

@section('content')
@php
    $initialSelectedFaq = $publishedFaqs->firstWhere('id', (int) old('faq_id', $ticket->faq_id));
    $defaultTab = ($errors->has('direct_reply') || $errors->has('foto_lampiran') || $errors->has('link_video') || ($errors->has('note') && !old('faq_id')))
        ? 'direct'
        : 'link';
    $studentFollowupCount = $ticket->student_followup_count;
    $maxStudentFollowups = \App\Models\QuestionSubmission::MAX_STUDENT_FOLLOWUPS;
@endphp

<div class="validator-page-container">

    <!-- Back Link & Page Header -->
    <div style="margin-bottom: 20px;">
        <a href="{{ route('questions.index') }}" style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: #8B0D18; text-decoration: none; margin-bottom: 10px;">
            <span>&larr;</span>
            <span>Kembali ke antrean tiket pertanyaan</span>
        </a>
        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <h1 class="skmk-page-main-title" style="margin: 0;">Penanganan tiket pertanyaan</h1>
            <span style="background: #F6F0F0; color: #6B5B5D; border: 1px solid #ECE4E5; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 6px;">
                Tiket #{{ $ticket->id }}
            </span>
        </div>
        <p class="skmk-page-subtitle" style="margin-top: 4px;">
            Kaitkan pertanyaan mahasiswa dengan FAQ lama yang relevan atau buat draf FAQ baru dari tiket ini.
        </p>
    </div>

    <!-- 2-Column Layout -->
    <div class="validator-detail-container">
        <!-- ── KOLOM KIRI: PERTANYAAN MAHASISWA & FORM JAWAB LANGSUNG ── -->
        <div class="validator-detail-main">

            <!-- Kartu Pertanyaan Mahasiswa -->
            <div style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 14px; padding: 24px 26px; margin-bottom: 20px;">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding-bottom: 14px; margin-bottom: 16px; border-bottom: 1px solid #F3ECEC;">
                    <div style="font-size: 12.5px; color: #6B5B5D;">
                        Diajukan oleh <strong style="color: #1F1415;">{{ $ticket->nrp ? 'NRP ' . $ticket->nrp : 'Anonim (Tanpa NRP)' }}</strong>
                        &bull; {{ $ticket->created_at->format('d F Y, H:i') }}
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        @if($ticket->status === 'terjawab')
                            <span style="background: #FDF2F3; color: #8B0D18; border: 1px solid #F1CFD3; font-size: 11.5px; font-weight: 700; padding: 3px 10px; border-radius: 999px;">
                                &bull; Terjawab
                            </span>
                        @else
                            <span style="background: #FFF4EB; color: #B4690E; border: 1px solid #F5DFB0; font-size: 11.5px; font-weight: 700; padding: 3px 10px; border-radius: 999px;">
                                Menunggu tanggapan
                            </span>
                            @if($ticket->is_followup)
                                <span style="background: #EEF2FF; color: #3730A3; border: 1px solid #C7D2FE; font-size: 11.5px; font-weight: 700; padding: 3px 10px; border-radius: 999px;">
                                    Pertanyaan Lanjutan (Follow-Up)
                                </span>
                            @endif
                            @if($ticket->is_overdue)
                                <span style="background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; font-size: 11.5px; font-weight: 700; padding: 3px 10px; border-radius: 999px;">
                                    Terlambat (Batas: {{ $ticket->due_at->format('d M Y, H:i') }} WIB)
                                </span>
                            @endif
                        @endif
                    </div>
                </div>

                <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: #948486; margin-bottom: 6px;">
                    PERTANYAAN MAHASISWA
                </div>
                <div style="font-size: 18px; font-weight: 700; color: #1F1415; line-height: 1.45; margin-bottom: 18px; overflow-wrap: anywhere; word-break: break-word;">
                    {{ $ticket->pertanyaan }}
                </div>
            </div>

            @if($ticket->note || $ticket->faq || $ticket->foto_lampiran || $ticket->link_video)
                <!-- Kartu Riwayat Tanggapan Staf (Jika Sudah Pernah Ditangani) -->
                <div style="background: #FDF2F3; border: 1px solid #F1CFD3; border-radius: 14px; padding: 20px 24px; margin-bottom: 20px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-bottom: 8px;">
                        <span style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #8B0D18;">
                            HASIL PENANGANAN TIKET
                        </span>
                        @if($ticket->user)
                            <span style="font-size: 12px; color: #6B5B5D;">
                                Ditangani oleh <strong>{{ $ticket->user->name }}</strong>
                            </span>
                        @endif
                    </div>

                    @if($ticket->note)
                        <div style="font-size: 13.5px; color: #1F1415; line-height: 1.6; margin-bottom: 12px; overflow-wrap: anywhere; word-break: break-word;">
                            {!! nl2br(e($ticket->note)) !!}
                        </div>
                    @endif

                    @if($ticket->foto_lampiran)
                        <div style="background: #FFFFFF; border: 1px solid #F1CFD3; border-radius: 10px; padding: 12px 14px; margin-bottom: 12px;">
                            <div style="font-size: 11px; font-weight: 700; color: #8B0D18; text-transform: uppercase; margin-bottom: 8px;">
                                Lampiran Foto ({{ $ticket->foto_nama_asli ?: 'Foto Jawaban' }})
                            </div>
                            <a href="{{ route('skms.tiket.foto', $ticket->id) }}" target="_blank" style="display: inline-block;">
                                <img src="{{ route('skms.tiket.foto', $ticket->id) }}"
                                     alt="{{ $ticket->foto_nama_asli ?: 'Foto Jawaban' }}"
                                     style="max-width: 100%; max-height: 280px; border-radius: 8px; border: 1px solid #ECE4E5; display: block;">
                            </a>
                        </div>
                    @endif

                    @if($ticket->link_video)
                        <div style="background: #FFFFFF; border: 1px solid #F1CFD3; border-radius: 10px; padding: 10px 14px; margin-bottom: 12px; font-size: 13px;">
                            <span style="font-size: 11px; font-weight: 700; color: #8B0D18; text-transform: uppercase; display: block; margin-bottom: 4px;">
                                Tautan Video
                            </span>
                            <a href="{{ $ticket->link_video }}" target="_blank" rel="noopener noreferrer" style="color: #8B0D18; font-weight: 600; word-break: break-all;">
                                {{ $ticket->link_video }}
                            </a>
                        </div>
                    @endif

                    @if($ticket->faq)
                        <div style="background: #FFFFFF; border: 1px solid #F1CFD3; border-radius: 10px; padding: 12px 14px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                            <div>
                                <div style="font-size: 11px; font-weight: 700; color: #8B0D18; text-transform: uppercase;">
                                    FAQ Tertaut (#{{ $ticket->faq->id }} &bull; {{ ucfirst($ticket->faq->status) }})
                                </div>
                                <div style="font-size: 13.5px; font-weight: 700; color: #1F1415; margin-top: 2px;">
                                    &ldquo;{{ $ticket->faq->pertanyaan }}&rdquo;
                                </div>
                            </div>
                            <a href="{{ route('faqs.show', $ticket->faq->id) }}" class="skmk-link-action" style="font-size: 12.5px;">
                                <span>Lihat Detail FAQ</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            @if($ticket->followups->count() > 0)
                <!-- Kartu Kronologi Pertanyaan Lanjutan (Di Bawah Bagian Riwayat) -->
                <div style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 14px; padding: 20px 24px; margin-bottom: 20px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap; margin-bottom: 12px;">
                        <h3 style="font-size: 14.5px; font-weight: 700; color: #1F1415; margin: 0;">
                            Kronologi Lanjutan
                        </h3>
                        <span style="background: #EEF2FF; color: #3730A3; border: 1px solid #C7D2FE; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px;">
                            {{ $ticket->followups->count() }} riwayat
                        </span>
                    </div>

                    @foreach($ticket->followups as $item)
                        <div style="padding: 11px 13px; border-radius: 10px; margin-bottom: {{ $loop->last ? '0' : '10px' }}; border: 1px solid {{ $item->sender_type === 'student' ? '#C7D2FE' : '#F1CFD3' }}; background: {{ $item->sender_type === 'student' ? '#F5F7FF' : '#FDF2F3' }};">
                            <div style="font-size: 11px; font-weight: 700; color: {{ $item->sender_type === 'student' ? '#3730A3' : '#8B0D18' }}; margin-bottom: 4px;">
                                {{ $item->sender_type === 'student' ? 'Mahasiswa (NRP ' . $ticket->nrp . ')' : 'Staf (' . ($item->user?->name ?? 'Staf') . ')' }}
                                &bull; {{ $item->created_at->format('d M Y, H:i') }}
                            </div>
                            @if($item->message)
                                <div style="font-size: 13px; color: #1F1415; line-height: 1.5; word-break: break-word;">
                                    {!! nl2br(e($item->message)) !!}
                                </div>
                            @endif
                            @if($item->faq)
                                <div style="font-size: 11.5px; color: #8B0D18; font-weight: 600; margin-top: 4px;">
                                    FAQ #{{ $item->faq->id }}: {{ $item->faq->pertanyaan }}
                                </div>
                            @endif
                            @if($item->link_video)
                                <div style="font-size: 11.5px; margin-top: 4px; word-break: break-all;">
                                    <a href="{{ $item->link_video }}" target="_blank" style="color: #8B0D18;">{{ $item->link_video }}</a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Kartu Panel Tindak Lanjut Tiket (Gaya 3 Tab) -->
            <div style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 14px; padding: 24px 26px;">
                <div style="margin-bottom: 14px;">
                    <h3 style="font-size: 15.5px; font-weight: 700; color: #1F1415; margin: 0 0 4px;">
                        Tindak Lanjut Tiket
                    </h3>
                    <p style="font-size: 12.5px; color: #6B5B5D; margin: 0;">
                        Pilih salah satu metode penanganan di bawah ini untuk menyelesaikan pertanyaan mahasiswa.
                    </p>
                </div>

                <!-- Tab Bar -->
                <div class="ticket-tab-bar" role="tablist">
                    <button type="button"
                            class="ticket-tab-btn {{ $defaultTab === 'link' ? 'is-active' : '' }}"
                            data-tab="link"
                            role="tab"
                            aria-selected="{{ $defaultTab === 'link' ? 'true' : 'false' }}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                        </svg>
                        <span>Kaitkan FAQ Lama</span>
                        @if($similarCandidates->count() > 0)
                            <span class="ticket-tab-badge">{{ $similarCandidates->count() }}</span>
                        @endif
                    </button>

                    <button type="button"
                            class="ticket-tab-btn {{ $defaultTab === 'direct' ? 'is-active' : '' }}"
                            data-tab="direct"
                            role="tab"
                            aria-selected="{{ $defaultTab === 'direct' ? 'true' : 'false' }}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                        <span>Jawab Langsung</span>
                    </button>

                    <button type="button"
                            class="ticket-tab-btn {{ $defaultTab === 'draft' ? 'is-active' : '' }}"
                            data-tab="draft"
                            role="tab"
                            aria-selected="{{ $defaultTab === 'draft' ? 'true' : 'false' }}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>Buat Draf FAQ Baru</span>
                    </button>
                </div>

                <!-- ── TAB 1: KAITKAN FAQ LAMA + REKOMENDASI SERUPA ── -->
                <div class="ticket-tab-panel {{ $defaultTab === 'link' ? 'is-active' : '' }}" id="tabPanel-link" role="tabpanel">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 16px;">
                        <p style="font-size: 12.5px; color: #6B5B5D; margin: 0;">
                            Pilih dari rekomendasi otomatis di bawah atau cari manual di seluruh repositori FAQ terbit.
                        </p>
                        <button type="button"
                                id="btnOpenAjaxFaqModal"
                                style="padding: 9px 14px; background: #FDF2F3; color: #8B0D18; border: 1.5px solid #E5A032; border-radius: 9px; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit; display: inline-flex; align-items: center; gap: 7px; flex-shrink: 0;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <span id="btnOpenModalLabel">{{ $initialSelectedFaq ? 'Ganti Pilihan FAQ...' : 'Cari Semua FAQ...' }}</span>
                        </button>
                    </div>

                    <form action="{{ route('questions.link_faq', $ticket->id) }}" method="POST" id="linkFaqForm">
                        @csrf
                        <input type="hidden" name="faq_id" id="selectedFaqIdInput" value="{{ $initialSelectedFaq?->id ?? '' }}">

                        <!-- Kotak Preview FAQ Terpilih -->
                        <div id="selectedFaqCardBox" style="display: {{ $initialSelectedFaq ? 'block' : 'none' }}; background: #FFF7F7; border: 1.5px solid #8B0D18; border-radius: 10px; padding: 14px 16px; margin-bottom: 14px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 4px;">
                                <span id="selectedFaqBadgeText" style="font-size: 11px; font-weight: 800; color: #8B0D18; text-transform: uppercase;">
                                    {{ $initialSelectedFaq ? 'FAQ #' . $initialSelectedFaq->id . ' • ' . ($initialSelectedFaq->categories->pluck('nama')->join(', ') ?: 'Umum') : '' }}
                                </span>
                                <span style="font-size: 11px; font-weight: 700; color: #8B0D18;">✓ Terpilih</span>
                            </div>
                            <div id="selectedFaqQuestionText" style="font-size: 13.5px; font-weight: 700; color: #1F1415; line-height: 1.4; margin-bottom: 6px;">
                                {{ $initialSelectedFaq?->pertanyaan ?? '' }}
                            </div>
                            <div id="selectedFaqAnswerText" style="font-size: 12px; color: #6B5B5D; line-height: 1.5; max-height: 110px; overflow-y: auto; border-top: 1px dashed #F1CFD3; padding-top: 6px; white-space: pre-line;">{{ $initialSelectedFaq?->jawaban ?? '' }}</div>
                        </div>

                        @error('faq_id')
                            <div style="color: #DC2626; font-size: 12px; margin-bottom: 10px;">{{ $message }}</div>
                        @enderror

                        <!-- Catatan Opsional & Tombol Simpan (Muncul begitu FAQ dipilih) -->
                        <div id="linkFaqSubmitArea" style="display: {{ $initialSelectedFaq ? 'block' : 'none' }}; background: #FAF8F7; border: 1px solid #ECE4E5; border-radius: 10px; padding: 14px 16px; margin-bottom: 18px;">
                            <div style="margin-bottom: 12px;">
                                <label for="link_faq_note" style="display: block; font-size: 12.5px; font-weight: 600; color: #1F1415; margin-bottom: 5px;">
                                    Catatan Tambahan untuk Mahasiswa <span style="color: #948486; font-weight: 500;">(Opsional)</span>
                                </label>
                                <textarea id="link_faq_note"
                                          name="note"
                                          rows="2"
                                          placeholder="Tambahkan arahan singkat jika perlu (misal: ikuti langkah MSS karena perkuliahan sudah berjalan)..."
                                          style="width: 100%; padding: 9px 12px; border: 1px solid var(--border-color); border-radius: 8px; font-family: inherit; font-size: 12.5px; line-height: 1.45; resize: vertical; background: #FFFFFF;">{{ old('note', $ticket->faq_id ? $ticket->note : '') }}</textarea>
                            </div>

                            <div style="display: flex; justify-content: flex-end;">
                                <button type="submit"
                                        id="submitLinkFaqBtn"
                                        class="btn-filter-search"
                                        style="padding: 10px 20px; display: inline-flex; align-items: center; gap: 8px;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                                    </svg>
                                    <span>{{ $ticket->status === 'terjawab' ? 'Perbarui Tautan FAQ' : 'Simpan & Selesaikan Tiket' }}</span>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Daftar Rekomendasi FAQ Serupa (Ringkas) -->
                    <div style="font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #948486; margin-bottom: 10px;">
                        Rekomendasi FAQ Serupa ({{ $similarCandidates->count() }} kandidat)
                    </div>

                    @forelse($similarCandidates as $cand)
                        @php
                            $candFaq = $cand['faq'];
                            $candPct = $cand['percentage'] ?? (round(($cand['score'] ?? 0) * 100, 1) . '%');
                            $candCats = $candFaq->categories->pluck('nama')->join(', ') ?: 'Umum';
                        @endphp
                        <div class="compact-rec-card">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 6px; flex-wrap: wrap;">
                                <div style="display: flex; align-items: center; gap: 7px; flex-wrap: wrap;">
                                    <span style="font-size: 12px; font-weight: 800; color: #8B0D18;">FAQ #{{ $candFaq->id }}</span>
                                    <span style="font-size: 11px; padding: 1px 8px; border-radius: 999px; background: #FDF2F3; color: #8B0D18; font-weight: 600;">
                                        {{ $candCats }}
                                    </span>
                                    <span style="background: #FFF4EB; color: #B4690E; border: 1px solid #F5DFB0; font-size: 11px; font-weight: 700; padding: 1px 7px; border-radius: 5px;">
                                        {{ $candPct }} mirip
                                    </span>
                                </div>

                                <button type="button"
                                        class="btn-quick-pick-tfidf"
                                        data-id="{{ $candFaq->id }}"
                                        data-question="{{ $candFaq->pertanyaan }}"
                                        data-answer="{{ $candFaq->jawaban }}"
                                        data-cats="{{ $candCats }}"
                                        style="padding: 5px 12px; background: #FDF2F3; color: #8B0D18; border: 1px solid #F1CFD3; border-radius: 7px; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit; flex-shrink: 0;">
                                    Pilih FAQ Ini
                                </button>
                            </div>

                            <div style="font-size: 13.5px; font-weight: 700; color: #1F1415; line-height: 1.4;">
                                &ldquo;{{ $candFaq->pertanyaan }}&rdquo;
                            </div>

                            <details class="compact-rec-details">
                                <summary>Lihat cuplikan jawaban</summary>
                                <div class="compact-rec-snippet">
                                    {!! nl2br(e($candFaq->jawaban)) !!}
                                </div>
                            </details>
                        </div>
                    @empty
                        <div style="background: #FAF8F7; border: 1px dashed #D5E0DC; border-radius: 10px; padding: 18px; text-align: center; font-size: 12.5px; color: #6B5B5D; line-height: 1.5;">
                            Tidak ditemukan rekomendasi otomatis. Klik <strong>Cari Semua FAQ...</strong> di atas atau beralih ke tab <strong>Jawab Langsung</strong> / <strong>Buat Draf FAQ Baru</strong>.
                        </div>
                    @endforelse
                </div>

                <!-- ── TAB 2: JAWAB LANGSUNG (TANPA FAQ) ── -->
                <div class="ticket-tab-panel {{ $defaultTab === 'direct' ? 'is-active' : '' }}" id="tabPanel-direct" role="tabpanel">
                    <p style="font-size: 12.5px; color: #6B5B5D; margin: 0 0 16px; line-height: 1.5;">
                        Balas pertanyaan mahasiswa secara langsung melalui email menggunakan teks, foto, dan/atau link video tanpa membuat atau menautkan FAQ.
                    </p>

                    <form action="{{ route('questions.reply_direct', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        @error('direct_reply')
                            <div style="background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; border-radius: 8px; padding: 8px 12px; font-size: 12px; margin-bottom: 12px;">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="form-group" style="margin-bottom: 14px;">
                            <label for="direct_note" style="display: block; font-size: 12.5px; font-weight: 600; color: #1F1415; margin-bottom: 6px;">
                                Jawaban Teks <span style="color: #DC2626;">*</span>
                            </label>
                            <textarea id="direct_note"
                                      name="note"
                                      rows="5"
                                      required
                                      placeholder="Tulis jawaban lengkap dan jelas untuk mahasiswa..."
                                      style="width: 100%; padding: 11px 14px; border: 1px solid var(--border-color); border-radius: 9px; font-family: inherit; font-size: 13.5px; line-height: 1.55; resize: vertical;">{{ old('note', $ticket->faq_id ? '' : $ticket->note) }}</textarea>
                            @error('note')
                                <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="direct-reply-meta-grid">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="direct_foto" style="display: block; font-size: 12.5px; font-weight: 600; color: #1F1415; margin-bottom: 6px;">
                                    Lampiran Foto (Opsional, Maks 5 MB)
                                </label>
                                <input type="file"
                                       id="direct_foto"
                                       name="foto_lampiran"
                                       accept="image/jpeg,image/png,image/webp"
                                       style="width: 100%; padding: 8px 10px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 12.5px; background: #FAF8F7;">
                                @if($ticket->foto_lampiran)
                                    <div style="font-size: 11.5px; color: #047857; margin-top: 4px;">
                                        Foto saat ini: <strong>{{ $ticket->foto_nama_asli ?: basename($ticket->foto_lampiran) }}</strong>
                                    </div>
                                @endif
                                @error('foto_lampiran')
                                    <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="direct_video" style="display: block; font-size: 12.5px; font-weight: 600; color: #1F1415; margin-bottom: 6px;">
                                    Link Video (Opsional)
                                </label>
                                <input type="url"
                                       id="direct_video"
                                       name="link_video"
                                       value="{{ old('link_video', $ticket->link_video) }}"
                                       placeholder="https://youtube.com/watch?v=..."
                                       style="width: 100%; padding: 9px 12px; border: 1px solid var(--border-color); border-radius: 8px; font-family: inherit; font-size: 13px;">
                                @error('link_video')
                                    <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div style="display: flex; justify-content: flex-end;">
                            <button type="submit"
                                    style="padding: 11px 22px; background: #047857; color: #FFFFFF; border: none; border-radius: 9px; font-size: 13px; font-weight: 700; cursor: pointer; font-family: inherit; display: inline-flex; align-items: center; gap: 8px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="22" y1="2" x2="11" y2="13"></line>
                                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                </svg>
                                <span>{{ ($ticket->status === 'terjawab' && !$ticket->faq_id) ? 'Perbarui Jawaban Langsung' : 'Kirim Jawaban Langsung' }}</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- ── TAB 3: BUAT DRAF FAQ BARU ── -->
                <div class="ticket-tab-panel {{ $defaultTab === 'draft' ? 'is-active' : '' }}" id="tabPanel-draft" role="tabpanel">
                    <div style="background: #FDF2F3; border: 1px solid #F1CFD3; border-radius: 12px; padding: 20px 22px;">
                        <h4 style="font-size: 14.5px; font-weight: 700; color: #8B0D18; margin: 0 0 8px;">
                            Jadikan Pertanyaan Ini sebagai FAQ Resmi Baru
                        </h4>
                        <p style="font-size: 13px; color: #3E2F30; line-height: 1.6; margin: 0 0 14px;">
                            Gunakan opsi ini jika pertanyaan mahasiswa bersifat umum dan bermanfaat bagi mahasiswa lain di portal SKMS.
                        </p>
                        <ul style="font-size: 12.5px; color: #574A4C; line-height: 1.65; margin: 0 0 18px; padding-left: 18px;">
                            <li>Pertanyaan mahasiswa akan terisi otomatis pada formulir pembuatan FAQ baru.</li>
                            <li>Draf FAQ akan masuk ke antrean pemeriksaan <strong>Validator</strong> sebelum dipublikasikan.</li>
                            <li>Setelah disetujui Validator, tiket ini otomatis berubah menjadi <strong>Terjawab</strong> dan email notifikasi dikirim ke mahasiswa.</li>
                        </ul>

                        <a href="{{ route('faqs.create', ['from_ticket' => $ticket->id]) }}"
                           style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 20px; background: #8B0D18; color: #FFFFFF; border-radius: 9px; font-size: 13px; font-weight: 700; text-decoration: none;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            <span>Buat Draf FAQ Baru dari Tiket Ini</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- ── KOLOM KANAN: INFO TIKET ── -->
        <aside class="validator-detail-actions">

            <!-- KARTU 1: RINGKASAN INFO & SLA TIKET -->
            <div style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 14px; padding: 20px;">
                <h3 style="font-size: 14.5px; font-weight: 700; color: #1F1415; margin: 0 0 12px;">
                    Informasi & SLA Tiket
                </h3>

                <div class="ticket-meta-row">
                    <span class="ticket-meta-label">Nomor Tiket</span>
                    <span class="ticket-meta-value">#{{ $ticket->id }}</span>
                </div>

                <div class="ticket-meta-row">
                    <span class="ticket-meta-label">Status</span>
                    <span class="ticket-meta-value">
                        @if($ticket->status === 'terjawab')
                            <span style="color: #047857;">Terjawab</span>
                        @else
                            <span style="color: #B4690E;">Menunggu tanggapan</span>
                        @endif
                    </span>
                </div>

                <div class="ticket-meta-row">
                    <span class="ticket-meta-label">Penanya</span>
                    <span class="ticket-meta-value">{{ $ticket->nrp ? 'NRP ' . $ticket->nrp : 'Anonim' }}</span>
                </div>

                @if($ticket->nrp)
                    <div class="ticket-meta-row">
                        <span class="ticket-meta-label">Email</span>
                        <span class="ticket-meta-value" style="color: #8B0D18; font-size: 12px;">{{ $ticket->student_email }}</span>
                    </div>
                @endif

                <div class="ticket-meta-row">
                    <span class="ticket-meta-label">Diajukan</span>
                    <span class="ticket-meta-value">{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                </div>

                <div class="ticket-meta-row">
                    <span class="ticket-meta-label">Batas SLA (3×24 jam)</span>
                    <span class="ticket-meta-value" style="color: {{ $ticket->is_overdue ? '#DC2626' : '#047857' }};">
                        {{ $ticket->due_at->format('d M Y, H:i') }} WIB
                        @if($ticket->is_overdue)
                            <div style="font-size: 11px; font-weight: 700;">(Terlambat)</div>
                        @endif
                    </span>
                </div>

                <div class="ticket-meta-row">
                    <span class="ticket-meta-label">Pertanyaan Lanjutan</span>
                    <span class="ticket-meta-value">{{ $studentFollowupCount }} / {{ $maxStudentFollowups }} kali</span>
                </div>

                @if($ticket->user)
                    <div class="ticket-meta-row">
                        <span class="ticket-meta-label">Ditangani Oleh</span>
                        <span class="ticket-meta-value">{{ $ticket->user->name }}</span>
                    </div>
                @endif
            </div>

        </aside>
    </div>

</div>

<!-- ─── MODAL AJAX PENCARIAN & PEMILIHAN FAQ LAMA ─────────────────────────── -->
<div class="ajax-faq-modal-backdrop" id="ajaxFaqModalBackdrop">
    <div class="ajax-faq-modal-dialog" role="dialog" aria-modal="true">
        <div class="ajax-faq-modal-header">
            <div>
                <h3 style="font-size: 17px; font-weight: 800; color: #1F1415; margin: 0 0 4px;">
                    Pilih FAQ Lama untuk Dikaitkan ke Tiket #{{ $ticket->id }}
                </h3>
            </div>
            <button type="button" id="btnCloseAjaxFaqModal" style="background: #FAF8F7; border: 1px solid #ECE4E5; width: 32px; height: 32px; border-radius: 8px; font-size: 18px; color: #6B5B5D; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;">
                &times;
            </button>
        </div>

        <div class="ajax-faq-modal-search-bar">
            <div class="faq-search-wrapper" style="background: #FFFFFF; width: 100%;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#8B0D18" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text"
                       id="ajaxFaqSearchInput"
                       class="faq-search-field"
                       placeholder="Cari pertanyaan, isi jawaban lengkap, kategori, atau nomor #ID FAQ..."
                       autocomplete="off">
                <span id="ajaxFaqLoadingText" style="font-size: 12px; color: #8B0D18; font-weight: 600; display: none; padding-right: 10px;">
                    Memuat...
                </span>
            </div>
        </div>

        <div class="ajax-faq-modal-body" id="ajaxFaqResultsList">
            <!-- Diisi secara dinamis melalui AJAX -->
        </div>

        <div class="ajax-faq-modal-footer">
            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                <button type="button" id="btnCancelAjaxFaqModal" class="btn-secondary" style="padding: 8px 16px; font-size: 12.5px;">
                    Batal
                </button>
                <button type="button" id="btnConfirmAjaxFaqSelection" class="btn-filter-search" style="padding: 9px 18px; font-size: 12.5px;" disabled>
                    Pilih FAQ
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const searchUrl = "{{ route('questions.search_faqs') }}";
    const backdrop = document.getElementById('ajaxFaqModalBackdrop');
    const btnOpen = document.getElementById('btnOpenAjaxFaqModal');
    const btnOpenLabel = document.getElementById('btnOpenModalLabel');
    const btnClose = document.getElementById('btnCloseAjaxFaqModal');
    const btnCancel = document.getElementById('btnCancelAjaxFaqModal');
    const btnConfirm = document.getElementById('btnConfirmAjaxFaqSelection');
    const searchInput = document.getElementById('ajaxFaqSearchInput');
    const loadingText = document.getElementById('ajaxFaqLoadingText');
    const resultsList = document.getElementById('ajaxFaqResultsList');

    const hiddenIdInput = document.getElementById('selectedFaqIdInput');
    const selectedBox = document.getElementById('selectedFaqCardBox');
    const selectedBadge = document.getElementById('selectedFaqBadgeText');
    const selectedQuestion = document.getElementById('selectedFaqQuestionText');
    const selectedAnswer = document.getElementById('selectedFaqAnswerText');
    const submitArea = document.getElementById('linkFaqSubmitArea');

    let fetchedFaqs = [];
    let activeIndex = -1;
    let searchTimer = null;

    function escapeHtml(str) {
        if (!str) return '';
        const d = document.createElement('div');
        d.textContent = str;
        return d.innerHTML;
    }

    function applyChosenFaq(faq) {
        if (!faq) return;
        const cats = Array.isArray(faq.categories) && faq.categories.length > 0
            ? faq.categories.join(', ')
            : (faq.cats || 'Umum');

        hiddenIdInput.value = faq.id;
        selectedBadge.textContent = `FAQ #${faq.id} • ${cats}`;
        selectedQuestion.textContent = faq.pertanyaan;
        selectedAnswer.textContent = faq.jawaban;

        selectedBox.style.display = 'block';
        submitArea.style.display = 'block';
        btnOpenLabel.textContent = 'Ganti Pilihan FAQ Lama...';
        closeModal();
    }

    function highlightItem(idx) {
        const items = Array.from(resultsList.querySelectorAll('.ajax-faq-item'));
        if (items.length === 0) {
            activeIndex = -1;
            btnConfirm.disabled = true;
            return;
        }

        if (idx < 0) idx = 0;
        if (idx >= items.length) idx = items.length - 1;
        activeIndex = idx;

        items.forEach((el, i) => {
            if (i === activeIndex) {
                el.classList.add('is-selected');
                el.scrollIntoView({ block: 'nearest' });
            } else {
                el.classList.remove('is-selected');
            }
        });

        btnConfirm.disabled = activeIndex < 0;
    }

    function renderFaqItems(faqs) {
        fetchedFaqs = faqs || [];
        resultsList.innerHTML = '';

        if (fetchedFaqs.length === 0) {
            activeIndex = -1;
            btnConfirm.disabled = true;
            resultsList.innerHTML = `
                <div style="padding: 36px 20px; text-align: center; color: #6B5B5D; font-size: 13.5px;">
                    Tidak ditemukan FAQ terbit yang cocok dengan kata kunci pencarian Anda.
                </div>
            `;
            return;
        }

        const currentSelectedId = parseInt(hiddenIdInput.value || '0', 10);
        let initialIdx = 0;

        fetchedFaqs.forEach((faq, idx) => {
            if (faq.id === currentSelectedId) {
                initialIdx = idx;
            }
            const catsHtml = (faq.categories && faq.categories.length > 0)
                ? faq.categories.map(c => `<span class="category-pill">${escapeHtml(c)}</span>`).join(' ')
                : `<span class="category-pill">Umum</span>`;

            const item = document.createElement('div');
            item.className = 'ajax-faq-item';
            item.dataset.index = idx;
            item.innerHTML = `
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 6px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <span style="font-size: 12px; font-weight: 800; color: #8B0D18; background: #FDF2F3; padding: 2px 8px; border-radius: 6px;">
                            FAQ #${faq.id}
                        </span>
                        ${catsHtml}
                    </div>
                </div>
                <div style="font-size: 14.5px; font-weight: 700; color: #1F1415; margin-bottom: 8px; line-height: 1.4;">
                    ${escapeHtml(faq.pertanyaan)}
                </div>
                <div style="background: #FAF8F7; border: 1px solid #ECE4E5; border-radius: 8px; padding: 10px 12px; font-size: 12.5px; color: #3E2F30; line-height: 1.6; max-height: 130px; overflow-y: auto; white-space: pre-line;">${escapeHtml(faq.jawaban)}</div>
            `;

            item.addEventListener('click', function () {
                highlightItem(idx);
            });

            item.addEventListener('dblclick', function () {
                highlightItem(idx);
                applyChosenFaq(fetchedFaqs[idx]);
            });

            resultsList.appendChild(item);
        });

        highlightItem(initialIdx);
    }

    async function fetchFaqsAjax(queryText) {
        loadingText.style.display = 'inline';
        try {
            const url = new URL(searchUrl, window.location.origin);
            if (queryText) url.searchParams.set('q', queryText);
            const res = await fetch(url.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data.success) {
                renderFaqItems(data.faqs);
            }
        } catch (err) {
            console.error(err);
        } finally {
            loadingText.style.display = 'none';
        }
    }

    function openModal() {
        backdrop.classList.add('is-open');
        searchInput.focus();
        fetchFaqsAjax(searchInput.value.trim());
    }

    function closeModal() {
        backdrop.classList.remove('is-open');
    }

    if (btnOpen) btnOpen.addEventListener('click', openModal);
    if (btnClose) btnClose.addEventListener('click', closeModal);
    if (btnCancel) btnCancel.addEventListener('click', closeModal);

    if (btnConfirm) {
        btnConfirm.addEventListener('click', function () {
            if (activeIndex >= 0 && fetchedFaqs[activeIndex]) {
                applyChosenFaq(fetchedFaqs[activeIndex]);
            }
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            if (searchTimer) clearTimeout(searchTimer);
            const val = this.value.trim();
            searchTimer = setTimeout(() => {
                fetchFaqsAjax(val);
            }, 220);
        });
    }

    // Navigasi Keyboard (Panah Atas/Bawah, Enter untuk Pilih, Escape untuk Tutup)
    document.addEventListener('keydown', function (e) {
        if (!backdrop.classList.contains('is-open')) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            highlightItem(activeIndex + 1);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            highlightItem(activeIndex - 1);
        } else if (e.key === 'Enter') {
            if (activeIndex >= 0 && fetchedFaqs[activeIndex]) {
                e.preventDefault();
                applyChosenFaq(fetchedFaqs[activeIndex]);
            }
        } else if (e.key === 'Escape') {
            e.preventDefault();
            closeModal();
        }
    });

    backdrop.addEventListener('click', function (e) {
        if (e.target === backdrop) closeModal();
    });

    // Switcher 3 Tab Tindak Lanjut Tiket
    const tabButtons = document.querySelectorAll('.ticket-tab-btn');
    const tabPanels = document.querySelectorAll('.ticket-tab-panel');

    function activateTab(tabName) {
        tabButtons.forEach(btn => {
            const isActive = btn.dataset.tab === tabName;
            btn.classList.toggle('is-active', isActive);
            btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
        tabPanels.forEach(panel => {
            panel.classList.toggle('is-active', panel.id === 'tabPanel-' + tabName);
        });
    }

    tabButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            activateTab(this.dataset.tab);
        });
    });

    // Tombol cepat dari kartu rekomendasi FAQ serupa
    document.querySelectorAll('.btn-quick-pick-tfidf').forEach(btn => {
        btn.addEventListener('click', function () {
            activateTab('link');
            applyChosenFaq({
                id: this.dataset.id,
                pertanyaan: this.dataset.question,
                jawaban: this.dataset.answer,
                cats: this.dataset.cats
            });
            selectedBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });
})();
</script>
@endpush
