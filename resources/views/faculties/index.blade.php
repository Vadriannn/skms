@extends('layouts.app', ['title' => 'Manajemen Fakultas & Prodi - SKMS'])

@push('styles')
<style>
    .fp-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        flex-shrink: 0;
    }

    .fp-btn-primary {
        width: auto !important;
        padding: 9px 16px !important;
        font-size: 14px !important;
        line-height: 1.25;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
    }

    .fp-summary-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        background: #FFFFFF;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg, 12px);
        padding: 14px 20px;
        margin-bottom: 20px;
    }

    .fp-stats {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        font-size: 13px;
        color: var(--text-muted);
    }

    .fp-stat-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .fp-stat-item strong {
        color: var(--text-heading);
        font-size: 14px;
    }

    .fp-nrp-hint {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: var(--text-muted);
        background: #FAF8F7;
        border: 1px solid #ECE4E5;
        padding: 6px 12px;
        border-radius: 999px;
    }

    .fp-nrp-code {
        display: inline-flex;
        align-items: center;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 12.5px;
        background: #FFFFFF;
        border: 1px solid #E6D8DA;
        border-radius: 6px;
        overflow: hidden;
        line-height: 1.2;
    }

    .fp-nrp-code .code-fac {
        padding: 3px 6px;
        background: #FDF2F3;
        color: #8B0D18;
        font-weight: 700;
        border-right: 1px solid #F1CFD3;
    }

    .fp-nrp-code .code-prodi {
        padding: 3px 6px;
        background: #FFFFFF;
        color: #1F1415;
        font-weight: 600;
    }

    .fp-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .fp-faculty-card {
        background: #FFFFFF;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg, 12px);
        overflow: hidden;
    }

    .fp-faculty-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 16px 20px;
        background: #FCFBFB;
        border-bottom: 1px solid #EFE7E8;
    }

    .fp-faculty-identity {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .fp-faculty-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        height: 34px;
        padding: 0 10px;
        border-radius: 8px;
        background: #FDF2F3;
        color: #8B0D18;
        border: 1px solid #F1CFD3;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-weight: 700;
        font-size: 14px;
    }

    .fp-faculty-name {
        font-size: 15.5px;
        font-weight: 700;
        color: var(--text-heading);
        margin: 0;
    }

    .fp-prodi-count {
        font-size: 12px;
        color: var(--text-muted);
        background: #F3EEF0;
        padding: 2px 9px;
        border-radius: 999px;
        font-weight: 600;
    }

    .fp-faculty-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .fp-btn-add-prodi {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        font-size: 12.5px;
        font-weight: 600;
        color: #8B0D18;
        background: #FDF2F3;
        border: 1px solid #F1CFD3;
        border-radius: var(--radius-md, 8px);
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .fp-btn-add-prodi:hover {
        background: #FAE4E6;
        border-color: #E3B3B9;
    }

    .fp-divider-v {
        width: 1px;
        height: 20px;
        background: #E5DCDF;
        margin: 0 2px;
    }

    .fp-faculty-body {
        padding: 14px 20px 18px 20px;
    }

    .fp-prodi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
        gap: 10px;
    }

    .fp-prodi-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        background: #FAF8F7;
        border: 1px solid #ECE4E5;
        border-radius: 8px;
        transition: border-color 0.15s ease, background 0.15s ease;
    }

    .fp-prodi-item:hover {
        border-color: #DCCACF;
        background: #FFFFFF;
    }

    .fp-prodi-info {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .fp-prodi-name {
        font-size: 13.5px;
        font-weight: 600;
        color: #1F1415;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .fp-prodi-actions {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        flex-shrink: 0;
    }

    .fp-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: 1px solid transparent;
        background: transparent;
        color: #6B5B5D;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .fp-icon-btn:hover {
        background: #F1EAEB;
        border-color: #E2D6D8;
        color: #1F1415;
    }

    .fp-icon-btn.danger:hover {
        background: #FDF2F2;
        border-color: #F4CACA;
        color: #C93535;
    }

    .fp-empty-prodi {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        border: 1px dashed #DFCFD1;
        border-radius: 8px;
        background: #FCFAFA;
        font-size: 13px;
        color: var(--text-muted);
    }

    /* Modal */
    .fp-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(24, 15, 16, 0.45);
        backdrop-filter: blur(2px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        z-index: 1000;
    }

    .fp-modal-backdrop.is-open {
        display: flex;
    }

    .fp-modal {
        width: 100%;
        max-width: 460px;
        background: #FFFFFF;
        border-radius: 14px;
        border: 1px solid var(--border-color);
        box-shadow: 0 20px 45px rgba(24, 15, 16, 0.2);
        overflow: hidden;
        animation: fpModalIn 0.16s ease-out;
    }

    @keyframes fpModalIn {
        from { opacity: 0; transform: translateY(8px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .fp-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 22px;
        border-bottom: 1px solid #EFE7E8;
    }

    .fp-modal-header h2 {
        margin: 0;
        font-size: 16.5px;
        font-weight: 700;
        color: var(--text-heading);
    }

    .fp-modal-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: none;
        background: transparent;
        color: var(--text-muted);
        cursor: pointer;
        font-size: 20px;
        line-height: 1;
    }

    .fp-modal-close:hover {
        background: #F4EEEE;
        color: var(--text-heading);
    }

    .fp-modal-body {
        padding: 20px 22px;
    }

    .fp-modal-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding: 14px 22px;
        background: #FCFBFB;
        border-top: 1px solid #EFE7E8;
    }

    .fp-input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md, 8px);
        font-family: inherit;
        font-size: 14px;
        background: #FFFFFF;
        color: var(--text-heading);
    }

    .fp-input:focus {
        outline: none;
        border-color: #8B0D18;
        box-shadow: 0 0 0 3px rgba(139, 13, 24, 0.1);
    }

    .fp-field-help {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 5px;
    }

    .fp-field-error {
        color: var(--red-text);
        font-size: 12px;
        margin-top: 5px;
        font-weight: 500;
    }

    .fp-nrp-preview {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        background: #FDF7F7;
        border: 1px solid #F1D7DA;
        border-radius: 8px;
        margin-top: 10px;
        font-size: 12.5px;
        color: #5E4346;
    }

    .fp-nrp-preview strong {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 14px;
        color: #8B0D18;
        letter-spacing: 0.5px;
    }

    @media (max-width: 640px) {
        .fp-prodi-grid {
            grid-template-columns: 1fr;
        }
        .fp-faculty-header {
            padding: 14px 16px;
        }
        .fp-faculty-body {
            padding: 12px 16px 16px 16px;
        }
    }
</style>
@endpush

@section('content')
    @php
        $totalPrograms = $faculties->sum('study_programs_count');
    @endphp

    <div class="page-header" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; margin-bottom: 18px;">
        <div>
            <h1 class="page-title">Manajemen Fakultas &amp; Program Studi</h1>
            <p style="color: var(--text-muted); font-size: 13px; margin-top: 4px;">
                Kelola kode fakultas (2 digit) dan kode program studi (2 digit) sebagai 4 digit awal validasi NRP mahasiswa.
            </p>
        </div>
        <div class="fp-header-actions">
            <button type="button" onclick="openCreateFacultyModal()" class="btn-primary fp-btn-primary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>Tambah Fakultas</span>
            </button>
            @if($faculties->count() > 0)
                <button type="button" onclick="openCreateProgramModal()" class="btn-secondary" style="display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    <span>Tambah Prodi</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Ringkasan & Penjelasan Format Kode -->
    <div class="fp-summary-bar">
        <div class="fp-stats">
            <span class="fp-stat-item">
                <strong>{{ $faculties->count() }}</strong> Fakultas
            </span>
            <span style="color: #D9CBD0;">&bull;</span>
            <span class="fp-stat-item">
                <strong>{{ $totalPrograms }}</strong> Program Studi
            </span>
        </div>
        <div class="fp-nrp-hint" title="4 digit awal NRP dibentuk dari 2 digit kode fakultas diikuti 2 digit kode program studi">
            <span>Format awalan NRP:</span>
            <span class="fp-nrp-code">
                <span class="code-fac">16</span>
                <span class="code-prodi">11</span>
            </span>
            <span>= Kode Fakultas + Kode Prodi</span>
        </div>
    </div>

    <!-- Daftar Fakultas & Program Studi -->
    <div class="fp-list">
        @forelse($faculties as $fac)
            <div class="fp-faculty-card">
                <div class="fp-faculty-header">
                    <div class="fp-faculty-identity">
                        <span class="fp-faculty-badge" title="Kode Fakultas">{{ $fac->kode }}</span>
                        <div style="min-width: 0;">
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <h2 class="fp-faculty-name">{{ $fac->nama }}</h2>
                                <span class="fp-prodi-count">{{ $fac->studyPrograms->count() }} Prodi</span>
                            </div>
                        </div>
                    </div>

                    <div class="fp-faculty-actions">
                        <button type="button"
                                onclick="openCreateProgramModal({{ $fac->id }})"
                                class="fp-btn-add-prodi"
                                title="Tambah program studi ke {{ $fac->nama }}">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            <span>Tambah Prodi</span>
                        </button>

                        <span class="fp-divider-v" aria-hidden="true"></span>

                        <button type="button"
                                onclick="openEditFacultyModal({{ $fac->id }}, '{{ $fac->kode }}', '{{ addslashes($fac->nama) }}')"
                                class="btn-secondary"
                                style="padding: 6px 11px; font-size: 12.5px;"
                                title="Edit nama atau kode fakultas">
                            Edit Fakultas
                        </button>

                        <form action="{{ route('faculties.destroy', $fac) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus fakultas {{ addslashes($fac->nama) }} beserta {{ $fac->studyPrograms->count() }} program studi di dalamnya?');"
                              style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn-secondary"
                                    style="padding: 6px 11px; font-size: 12.5px; color: var(--red-text); border-color: var(--red-border);"
                                    title="Hapus fakultas beserta seluruh program studinya">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <div class="fp-faculty-body">
                    @if($fac->studyPrograms->count() > 0)
                        <div class="fp-prodi-grid">
                            @foreach($fac->studyPrograms as $prog)
                                <div class="fp-prodi-item">
                                    <div class="fp-prodi-info">
                                        <span class="fp-nrp-code" title="Awalan NRP: {{ $fac->kode }}{{ $prog->kode }} (Fakultas {{ $fac->kode }} + Prodi {{ $prog->kode }})">
                                            <span class="code-fac">{{ $fac->kode }}</span>
                                            <span class="code-prodi">{{ $prog->kode }}</span>
                                        </span>
                                        <span class="fp-prodi-name" title="{{ $prog->nama }}">{{ $prog->nama }}</span>
                                    </div>

                                    <div class="fp-prodi-actions">
                                        <button type="button"
                                                onclick="openEditProgramModal({{ $prog->id }}, {{ $fac->id }}, '{{ $prog->kode }}', '{{ addslashes($prog->nama) }}')"
                                                class="fp-icon-btn"
                                                title="Edit prodi {{ $prog->nama }}"
                                                aria-label="Edit {{ $prog->nama }}">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </button>

                                        <form action="{{ route('study_programs.destroy', $prog) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus program studi {{ addslashes($prog->nama) }} ({{ $fac->kode }}{{ $prog->kode }})?');"
                                              style="margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="fp-icon-btn danger"
                                                    title="Hapus prodi {{ $prog->nama }}"
                                                    aria-label="Hapus {{ $prog->nama }}">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                                    <path d="M10 11v6"></path>
                                                    <path d="M14 11v6"></path>
                                                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="fp-empty-prodi">
                            <span>Belum ada program studi pada fakultas ini.</span>
                            <button type="button" onclick="openCreateProgramModal({{ $fac->id }})" class="fp-btn-add-prodi">
                                + Tambah Prodi Pertama
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="section-card" style="text-align: center; padding: 48px 24px;">
                <p style="font-size: 15px; font-weight: 600; color: var(--text-heading); margin-bottom: 6px;">
                    Belum ada data fakultas
                </p>
                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 18px;">
                    Tambahkan fakultas terlebih dahulu, lalu daftarkan program studi di dalamnya.
                </p>
                <button type="button" onclick="openCreateFacultyModal()" class="btn-primary fp-btn-primary">
                    + Tambah Fakultas Pertama
                </button>
            </div>
        @endforelse
    </div>

    <!-- Modal Tambah / Edit Fakultas -->
    <div id="facultyModal" class="fp-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="facultyModalTitle">
        <div class="fp-modal">
            <div class="fp-modal-header">
                <h2 id="facultyModalTitle">Tambah Fakultas Baru</h2>
                <button type="button" class="fp-modal-close" onclick="closeModal('facultyModal')" aria-label="Tutup">&times;</button>
            </div>
            <form id="facultyForm" action="{{ old('_form_type') === 'faculty' && old('_form_action') ? old('_form_action') : route('faculties.store') }}" method="POST">
                @csrf
                <div id="facultyMethodSpoof">
                    @if(old('_form_type') === 'faculty' && old('_form_method') === 'PUT')
                        @method('PUT')
                    @endif
                </div>
                <input type="hidden" name="_form_type" value="faculty">
                <input type="hidden" id="facultyFormAction" name="_form_action" value="{{ old('_form_type') === 'faculty' ? old('_form_action', route('faculties.store')) : route('faculties.store') }}">
                <input type="hidden" id="facultyFormMethod" name="_form_method" value="{{ old('_form_type') === 'faculty' ? old('_form_method', 'POST') : 'POST' }}">

                <div class="fp-modal-body">
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label for="facultyKode" style="display: block; font-weight: 600; font-size: 13px; color: var(--text-heading); margin-bottom: 6px;">
                            Kode Fakultas (2 Digit) <span style="color: var(--red-text);">*</span>
                        </label>
                        <input type="text"
                               id="facultyKode"
                               name="kode"
                               class="fp-input"
                               value="{{ old('_form_type') === 'faculty' ? old('kode') : '' }}"
                               required
                               maxlength="2"
                               pattern="[0-9]{2}"
                               inputmode="numeric"
                               placeholder="Contoh: 16">
                        <div class="fp-field-help">2 digit pertama NRP mahasiswa pada fakultas ini.</div>
                        @error('kode', 'faculty')
                            <div class="fp-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 4px;">
                        <label for="facultyNama" style="display: block; font-weight: 600; font-size: 13px; color: var(--text-heading); margin-bottom: 6px;">
                            Nama Fakultas <span style="color: var(--red-text);">*</span>
                        </label>
                        <input type="text"
                               id="facultyNama"
                               name="nama"
                               class="fp-input"
                               value="{{ old('_form_type') === 'faculty' ? old('nama') : '' }}"
                               required
                               placeholder="Contoh: Fakultas Teknik">
                        @error('nama', 'faculty')
                            <div class="fp-field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="fp-modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('facultyModal')">Batal</button>
                    <button type="submit" id="facultySubmitBtn" class="btn-primary fp-btn-primary">Simpan Fakultas</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah / Edit Program Studi -->
    <div id="programModal" class="fp-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="programModalTitle">
        <div class="fp-modal">
            <div class="fp-modal-header">
                <h2 id="programModalTitle">Tambah Program Studi</h2>
                <button type="button" class="fp-modal-close" onclick="closeModal('programModal')" aria-label="Tutup">&times;</button>
            </div>
            <form id="programForm" action="{{ old('_form_type') === 'program' && old('_form_action') ? old('_form_action') : route('study_programs.store') }}" method="POST">
                @csrf
                <div id="programMethodSpoof">
                    @if(old('_form_type') === 'program' && old('_form_method') === 'PUT')
                        @method('PUT')
                    @endif
                </div>
                <input type="hidden" name="_form_type" value="program">
                <input type="hidden" id="programFormAction" name="_form_action" value="{{ old('_form_type') === 'program' ? old('_form_action', route('study_programs.store')) : route('study_programs.store') }}">
                <input type="hidden" id="programFormMethod" name="_form_method" value="{{ old('_form_type') === 'program' ? old('_form_method', 'POST') : 'POST' }}">

                <div class="fp-modal-body">
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label for="programFacultyId" style="display: block; font-weight: 600; font-size: 13px; color: var(--text-heading); margin-bottom: 6px;">
                            Fakultas <span style="color: var(--red-text);">*</span>
                        </label>
                        <select id="programFacultyId" name="faculty_id" class="select-filter" style="width: 100%;" required onchange="updateNrpPreview()">
                            <option value="" data-kode="">-- Pilih Fakultas --</option>
                            @foreach($faculties as $fac)
                                <option value="{{ $fac->id }}"
                                        data-kode="{{ $fac->kode }}"
                                        {{ old('_form_type') === 'program' && (string) old('faculty_id') === (string) $fac->id ? 'selected' : '' }}>
                                    [{{ $fac->kode }}] {{ $fac->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('faculty_id', 'program')
                            <div class="fp-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label for="programKode" style="display: block; font-weight: 600; font-size: 13px; color: var(--text-heading); margin-bottom: 6px;">
                            Kode Program Studi (2 Digit) <span style="color: var(--red-text);">*</span>
                        </label>
                        <input type="text"
                               id="programKode"
                               name="kode"
                               class="fp-input"
                               value="{{ old('_form_type') === 'program' ? old('kode') : '' }}"
                               required
                               maxlength="2"
                               pattern="[0-9]{2}"
                               inputmode="numeric"
                               placeholder="Contoh: 11"
                               oninput="updateNrpPreview()">
                        <div class="fp-field-help">Masukkan 2 digit kode prodi saja (tanpa kode fakultas).</div>
                        @error('kode', 'program')
                            <div class="fp-field-error">{{ $message }}</div>
                        @enderror

                        <div class="fp-nrp-preview">
                            <span>Preview awalan NRP:</span>
                            <strong id="nrpPreviewValue">____xxxxx</strong>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 4px;">
                        <label for="programNama" style="display: block; font-weight: 600; font-size: 13px; color: var(--text-heading); margin-bottom: 6px;">
                            Nama Program Studi <span style="color: var(--red-text);">*</span>
                        </label>
                        <input type="text"
                               id="programNama"
                               name="nama"
                               class="fp-input"
                               value="{{ old('_form_type') === 'program' ? old('nama') : '' }}"
                               required
                               placeholder="Contoh: Teknik Sistem Informasi">
                        @error('nama', 'program')
                            <div class="fp-field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="fp-modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('programModal')">Batal</button>
                    <button type="submit" id="programSubmitBtn" class="btn-primary fp-btn-primary">Simpan Program Studi</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const facultyStoreUrl = "{{ route('faculties.store') }}";
    const programStoreUrl = "{{ route('study_programs.store') }}";

    function openModal(id) {
        document.getElementById(id).classList.add('is-open');
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('is-open');
    }

    function openCreateFacultyModal() {
        document.getElementById('facultyModalTitle').innerText = 'Tambah Fakultas Baru';
        document.getElementById('facultyForm').action = facultyStoreUrl;
        document.getElementById('facultyFormAction').value = facultyStoreUrl;
        document.getElementById('facultyFormMethod').value = 'POST';
        document.getElementById('facultyMethodSpoof').innerHTML = '';
        document.getElementById('facultyKode').value = '';
        document.getElementById('facultyNama').value = '';
        document.getElementById('facultySubmitBtn').innerText = 'Simpan Fakultas';
        openModal('facultyModal');
        setTimeout(() => document.getElementById('facultyKode').focus(), 50);
    }

    function openEditFacultyModal(id, kode, nama) {
        const updateUrl = '/faculties/' + id;
        document.getElementById('facultyModalTitle').innerText = 'Edit Fakultas';
        document.getElementById('facultyForm').action = updateUrl;
        document.getElementById('facultyFormAction').value = updateUrl;
        document.getElementById('facultyFormMethod').value = 'PUT';
        document.getElementById('facultyMethodSpoof').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('facultyKode').value = kode;
        document.getElementById('facultyNama').value = nama;
        document.getElementById('facultySubmitBtn').innerText = 'Simpan Perubahan';
        openModal('facultyModal');
        setTimeout(() => document.getElementById('facultyNama').focus(), 50);
    }

    function openCreateProgramModal(facultyId = '') {
        document.getElementById('programModalTitle').innerText = 'Tambah Program Studi';
        document.getElementById('programForm').action = programStoreUrl;
        document.getElementById('programFormAction').value = programStoreUrl;
        document.getElementById('programFormMethod').value = 'POST';
        document.getElementById('programMethodSpoof').innerHTML = '';
        document.getElementById('programFacultyId').value = facultyId ? String(facultyId) : '';
        document.getElementById('programKode').value = '';
        document.getElementById('programNama').value = '';
        document.getElementById('programSubmitBtn').innerText = 'Simpan Program Studi';
        updateNrpPreview();
        openModal('programModal');
        setTimeout(() => {
            if (facultyId) {
                document.getElementById('programKode').focus();
            } else {
                document.getElementById('programFacultyId').focus();
            }
        }, 50);
    }

    function openEditProgramModal(id, facultyId, kode, nama) {
        const updateUrl = '/study-programs/' + id;
        document.getElementById('programModalTitle').innerText = 'Edit Program Studi';
        document.getElementById('programForm').action = updateUrl;
        document.getElementById('programFormAction').value = updateUrl;
        document.getElementById('programFormMethod').value = 'PUT';
        document.getElementById('programMethodSpoof').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('programFacultyId').value = String(facultyId);
        document.getElementById('programKode').value = kode;
        document.getElementById('programNama').value = nama;
        document.getElementById('programSubmitBtn').innerText = 'Simpan Perubahan';
        updateNrpPreview();
        openModal('programModal');
        setTimeout(() => document.getElementById('programNama').focus(), 50);
    }

    function updateNrpPreview() {
        const select = document.getElementById('programFacultyId');
        const selectedOption = select.options[select.selectedIndex];
        const facKode = selectedOption ? (selectedOption.getAttribute('data-kode') || '__') : '__';
        const rawProdi = (document.getElementById('programKode').value || '').replace(/[^0-9]/g, '');
        const prodiKode = rawProdi.padEnd(2, '_').slice(0, 2);
        document.getElementById('nrpPreviewValue').innerText = `${facKode}${prodiKode}xxxxx`;
    }

    // Tutup modal saat klik backdrop atau tekan Escape
    ['facultyModal', 'programModal'].forEach((modalId) => {
        const backdrop = document.getElementById(modalId);
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) closeModal(modalId);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeModal('facultyModal');
            closeModal('programModal');
        }
    });

    // Buka otomatis modal terkait jika ada error validasi dari server
    @if($errors->faculty->any())
        document.getElementById('facultyModalTitle').innerText = "{{ old('_form_method') === 'PUT' ? 'Edit Fakultas' : 'Tambah Fakultas Baru' }}";
        document.getElementById('facultySubmitBtn').innerText = "{{ old('_form_method') === 'PUT' ? 'Simpan Perubahan' : 'Simpan Fakultas' }}";
        openModal('facultyModal');
    @elseif($errors->program->any())
        document.getElementById('programModalTitle').innerText = "{{ old('_form_method') === 'PUT' ? 'Edit Program Studi' : 'Tambah Program Studi' }}";
        document.getElementById('programSubmitBtn').innerText = "{{ old('_form_method') === 'PUT' ? 'Simpan Perubahan' : 'Simpan Program Studi' }}";
        updateNrpPreview();
        openModal('programModal');
    @endif
</script>
@endpush
