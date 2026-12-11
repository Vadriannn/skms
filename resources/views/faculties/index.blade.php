@extends('layouts.app', ['title' => 'Manajemen Fakultas & Prodi - SKMS'])

@section('content')
    <div class="page-header" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
        <div>
            <h1 class="page-title">Manajemen Fakultas &amp; Program Studi</h1>
            <p style="color: var(--text-muted); font-size: 13px; margin-top: 4px;">
                Kelola kode fakultas dan program studi untuk validasi NRP portal SKMS.
            </p>
        </div>
    </div>

    <!-- Info Format NRP UBAYA -->
    <div style="background: #FDF2F3; border: 1px solid #F1CFD3; border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-size: 12.5px; color: #5E0A12; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <div>
            <strong>Struktur NRP 9 Digit:</strong>
            <code style="background: #FFFFFF; padding: 2px 6px; border-radius: 4px; border: 1px solid #F1CFD3;">16</code> (Kode Fakultas) +
            <code style="background: #FFFFFF; padding: 2px 6px; border-radius: 4px; border: 1px solid #F1CFD3;">11</code> (Kode Prodi) +
            <code style="background: #FFFFFF; padding: 2px 6px; border-radius: 4px; border: 1px solid #F1CFD3;">24</code> (Angkatan 2024) +
            <code style="background: #FFFFFF; padding: 2px 6px; border-radius: 4px; border: 1px solid #F1CFD3;">013</code> (No. Urut)
        </div>
        <span style="color: #8B0D18; font-weight: 600;">Contoh: 161124013 &rarr; Fakultas Teknik, Teknik Sistem Informasi, 2024</span>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px; align-items: start;">
            <!-- Kolom Kiri: Form Fakultas & Form Prodi -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <!-- Form Tambah / Edit Fakultas -->
                <div class="section-card" style="padding: 22px;">
                    <h2 id="facultyFormTitle" style="font-size: 16px; font-weight: 600; color: var(--text-heading); margin-bottom: 14px;">
                        Tambah Fakultas Baru
                    </h2>

                    <form id="facultyForm" action="{{ route('faculties.store') }}" method="POST">
                        @csrf
                        <div id="facultyMethodSpoof"></div>

                        <div class="form-group" style="margin-bottom: 14px;">
                            <label style="display: block; font-weight: 500; font-size: 13px; color: var(--text-heading); margin-bottom: 6px;">
                                Kode Fakultas (2 Digit) <span style="color: var(--red-text);">*</span>
                            </label>
                            <input type="text" id="facultyKode" name="kode" value="{{ old('kode') }}" required maxlength="2" pattern="[0-9]{2}" inputmode="numeric" placeholder="Contoh: 16" style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: var(--radius-md); font-family: inherit; font-size: 14px;">
                            @error('kode')
                                <div style="color: var(--red-text); font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group" style="margin-bottom: 18px;">
                            <label style="display: block; font-weight: 500; font-size: 13px; color: var(--text-heading); margin-bottom: 6px;">
                                Nama Fakultas <span style="color: var(--red-text);">*</span>
                            </label>
                            <input type="text" id="facultyNama" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Fakultas Teknik" style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: var(--radius-md); font-family: inherit; font-size: 14px;">
                            @error('nama')
                                <div style="color: var(--red-text); font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div style="display: flex; gap: 8px;">
                            <button type="submit" id="facultySubmitBtn" class="btn-primary" style="flex: 1;">
                                Simpan Fakultas
                            </button>
                            <button type="button" id="facultyCancelBtn" onclick="resetFacultyForm()" class="btn-secondary" style="display: none;">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Form Tambah / Edit Program Studi -->
                <div class="section-card" style="padding: 22px;">
                    <h2 id="programFormTitle" style="font-size: 16px; font-weight: 600; color: var(--text-heading); margin-bottom: 14px;">
                        Tambah Program Studi
                    </h2>

                    <form id="programForm" action="{{ route('study_programs.store') }}" method="POST">
                        @csrf
                        <div id="programMethodSpoof"></div>

                        <div class="form-group" style="margin-bottom: 14px;">
                            <label style="display: block; font-weight: 500; font-size: 13px; color: var(--text-heading); margin-bottom: 6px;">
                                Fakultas <span style="color: var(--red-text);">*</span>
                            </label>
                            <select id="programFacultyId" name="faculty_id" class="select-filter" style="width: 100%;" required>
                                <option value="">-- Pilih Fakultas --</option>
                                @foreach($faculties as $fac)
                                    <option value="{{ $fac->id }}" {{ (string) old('faculty_id') === (string) $fac->id ? 'selected' : '' }}>
                                        [{{ $fac->kode }}] {{ $fac->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('faculty_id')
                                <div style="color: var(--red-text); font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group" style="margin-bottom: 14px;">
                            <label style="display: block; font-weight: 500; font-size: 13px; color: var(--text-heading); margin-bottom: 6px;">
                                Kode Program Studi (2 Digit) <span style="color: var(--red-text);">*</span>
                            </label>
                            <input type="text" id="programKode" name="kode" value="{{ old('kode') }}" required maxlength="2" pattern="[0-9]{2}" inputmode="numeric" placeholder="Contoh: 11" style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: var(--radius-md); font-family: inherit; font-size: 14px;">
                        </div>

                        <div class="form-group" style="margin-bottom: 18px;">
                            <label style="display: block; font-weight: 500; font-size: 13px; color: var(--text-heading); margin-bottom: 6px;">
                                Nama Program Studi <span style="color: var(--red-text);">*</span>
                            </label>
                            <input type="text" id="programNama" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Teknik Sistem Informasi" style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: var(--radius-md); font-family: inherit; font-size: 14px;">
                        </div>

                        <div style="display: flex; gap: 8px;">
                            <button type="submit" id="programSubmitBtn" class="btn-primary" style="flex: 1;">
                                Simpan Program Studi
                            </button>
                            <button type="button" id="programCancelBtn" onclick="resetProgramForm()" class="btn-secondary" style="display: none;">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Kolom Kanan: Tabel Fakultas & Program Studi -->
            <div class="section-card">
                <div class="section-card-header">
                    <h2>Daftar Fakultas &amp; Program Studi ({{ $faculties->count() }})</h2>
                </div>
                <div class="table-responsive">
                    <table class="app-table">
                        <thead>
                            <tr>
                                <th style="width: 70px;">Kode</th>
                                <th>Fakultas &amp; Program Studi</th>
                                <th style="text-align: center; width: 130px;">Aksi Fakultas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($faculties as $fac)
                                <tr>
                                    <td style="vertical-align: top;">
                                        <span class="badge" style="background: #FDF2F3; color: #8B0D18; border: 1px solid #F1CFD3; font-weight: 700; font-size: 13px;">
                                            {{ $fac->kode }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="font-weight: 700; color: var(--text-heading); font-size: 14.5px; margin-bottom: 8px;">
                                            {{ $fac->nama }}
                                        </div>

                                        @if($fac->studyPrograms->count() > 0)
                                            <div style="display: flex; flex-direction: column; gap: 6px; padding-left: 12px; border-left: 2px solid #F1CFD3;">
                                                @foreach($fac->studyPrograms as $prog)
                                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; background: #FAF8F7; padding: 6px 10px; border-radius: 6px; border: 1px solid #ECE4E5;">
                                                        <div style="font-size: 12.5px;">
                                                            <code style="background: #FFFFFF; padding: 1px 5px; border-radius: 4px; border: 1px solid #ECE4E5; font-weight: 700; color: #8B0D18;">{{ $fac->kode }}{{ $prog->kode }}</code>
                                                            <span style="font-weight: 600; color: #1F1415; margin-left: 6px;">{{ $prog->nama }}</span>
                                                        </div>
                                                        <div style="display: inline-flex; gap: 4px;">
                                                            <button type="button"
                                                                    onclick="editProgram({{ $prog->id }}, {{ $fac->id }}, '{{ $prog->kode }}', '{{ addslashes($prog->nama) }}')"
                                                                    class="btn-secondary"
                                                                    style="padding: 3px 8px; font-size: 11px;">
                                                                Edit
                                                            </button>
                                                            <form action="{{ route('study_programs.destroy', $prog) }}" method="POST" onsubmit="return confirm('Hapus program studi {{ addslashes($prog->nama) }}?');" style="margin: 0;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn-secondary" style="padding: 3px 8px; font-size: 11px; color: var(--red-text); border-color: var(--red-border);">
                                                                    Hapus
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div style="font-size: 12px; color: var(--text-muted); font-style: italic;">
                                                Belum ada program studi terdaftar.
                                            </div>
                                        @endif
                                    </td>
                                    <td style="text-align: center; vertical-align: top;">
                                        <div style="display: inline-flex; gap: 6px;">
                                            <button type="button"
                                                    onclick="editFaculty({{ $fac->id }}, '{{ $fac->kode }}', '{{ addslashes($fac->nama) }}')"
                                                    class="btn-secondary"
                                                    style="padding: 6px 10px; font-size: 12px;">
                                                Edit
                                            </button>
                                            <form action="{{ route('faculties.destroy', $fac) }}" method="POST" onsubmit="return confirm('Hapus fakultas {{ addslashes($fac->nama) }} beserta seluruh program studinya?');" style="margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-secondary" style="padding: 6px 10px; font-size: 12px; color: var(--red-text); border-color: var(--red-border);">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="text-align: center; padding: 36px; color: var(--text-muted);">
                                        Belum ada data fakultas. Silakan tambahkan fakultas melalui formulir di samping.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <script>
        function editFaculty(id, kode, nama) {
            document.getElementById('facultyFormTitle').innerText = 'Edit Fakultas';
            document.getElementById('facultyForm').action = '/faculties/' + id;
            document.getElementById('facultyMethodSpoof').innerHTML = '@method("PUT")';
            document.getElementById('facultyKode').value = kode;
            document.getElementById('facultyNama').value = nama;
            document.getElementById('facultySubmitBtn').innerText = 'Simpan Perubahan';
            document.getElementById('facultyCancelBtn').style.display = 'inline-flex';
            document.getElementById('facultyKode').focus();
        }

        function resetFacultyForm() {
            document.getElementById('facultyFormTitle').innerText = 'Tambah Fakultas Baru';
            document.getElementById('facultyForm').action = "{{ route('faculties.store') }}";
            document.getElementById('facultyMethodSpoof').innerHTML = '';
            document.getElementById('facultyKode').value = '';
            document.getElementById('facultyNama').value = '';
            document.getElementById('facultySubmitBtn').innerText = 'Simpan Fakultas';
            document.getElementById('facultyCancelBtn').style.display = 'none';
        }

        function editProgram(id, facultyId, kode, nama) {
            document.getElementById('programFormTitle').innerText = 'Edit Program Studi';
            document.getElementById('programForm').action = '/study-programs/' + id;
            document.getElementById('programMethodSpoof').innerHTML = '@method("PUT")';
            document.getElementById('programFacultyId').value = facultyId;
            document.getElementById('programKode').value = kode;
            document.getElementById('programNama').value = nama;
            document.getElementById('programSubmitBtn').innerText = 'Simpan Perubahan';
            document.getElementById('programCancelBtn').style.display = 'inline-flex';
            document.getElementById('programKode').focus();
        }

        function resetProgramForm() {
            document.getElementById('programFormTitle').innerText = 'Tambah Program Studi';
            document.getElementById('programForm').action = "{{ route('study_programs.store') }}";
            document.getElementById('programMethodSpoof').innerHTML = '';
            document.getElementById('programFacultyId').value = '';
            document.getElementById('programKode').value = '';
            document.getElementById('programNama').value = '';
            document.getElementById('programSubmitBtn').innerText = 'Simpan Program Studi';
            document.getElementById('programCancelBtn').style.display = 'none';
        }
    </script>
@endsection
