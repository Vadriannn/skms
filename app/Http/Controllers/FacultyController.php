<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Faculty;
use App\Models\Student;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacultyController extends Controller
{
    /**
     * Tampilkan halaman Manajemen Fakultas, Program Studi, dan Mahasiswa Terdaftar (Super Admin).
     */
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'faculties'); // faculties | students
        $search = trim((string) $request->query('search', ''));

        $faculties = Faculty::with(['studyPrograms' => function ($q) {
            $q->withCount('students')->orderBy('kode');
        }])
            ->withCount(['studyPrograms', 'students'])
            ->orderBy('kode')
            ->get();

        $studentsQuery = Student::with(['faculty', 'studyProgram'])->latest();
        if ($search !== '') {
            $studentsQuery->where(function ($q) use ($search) {
                $q->where('nrp', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
            });
        }
        $students = $studentsQuery->paginate(15)->withQueryString();

        return view('faculties.index', compact('faculties', 'students', 'tab', 'search'));
    }

    /**
     * Simpan fakultas baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => ['required', 'regex:/^[0-9]{2}$/', 'unique:faculties,kode'],
            'nama' => ['required', 'string', 'max:150'],
        ], [
            'kode.required' => 'Kode fakultas wajib diisi.',
            'kode.regex'    => 'Kode fakultas harus tepat 2 digit angka (contoh: 16).',
            'kode.unique'   => 'Kode fakultas sudah digunakan oleh fakultas lain.',
            'nama.required' => 'Nama fakultas wajib diisi.',
            'nama.max'      => 'Nama fakultas maksimal 150 karakter.',
        ]);

        $faculty = Faculty::create([
            'kode' => $validated['kode'],
            'nama' => trim($validated['nama']),
        ]);

        ActivityLog::log(
            "Super Admin menambahkan fakultas baru: [{$faculty->kode}] {$faculty->nama}",
            'fakultas'
        );

        return redirect()->route('faculties.index', ['tab' => 'faculties'])
            ->with('success', "Fakultas [{$faculty->kode}] {$faculty->nama} berhasil ditambahkan!");
    }

    /**
     * Perbarui data fakultas.
     */
    public function update(Request $request, Faculty $faculty)
    {
        $validated = $request->validate([
            'kode' => ['required', 'regex:/^[0-9]{2}$/', Rule::unique('faculties', 'kode')->ignore($faculty->id)],
            'nama' => ['required', 'string', 'max:150'],
        ], [
            'kode.required' => 'Kode fakultas wajib diisi.',
            'kode.regex'    => 'Kode fakultas harus tepat 2 digit angka (contoh: 16).',
            'kode.unique'   => 'Kode fakultas sudah digunakan oleh fakultas lain.',
            'nama.required' => 'Nama fakultas wajib diisi.',
            'nama.max'      => 'Nama fakultas maksimal 150 karakter.',
        ]);

        $faculty->update([
            'kode' => $validated['kode'],
            'nama' => trim($validated['nama']),
        ]);

        ActivityLog::log(
            "Super Admin memperbarui fakultas: [{$faculty->kode}] {$faculty->nama}",
            'fakultas'
        );

        return redirect()->route('faculties.index', ['tab' => 'faculties'])
            ->with('success', "Fakultas [{$faculty->kode}] {$faculty->nama} berhasil diperbarui!");
    }

    /**
     * Hapus fakultas (jika tidak ada mahasiswa terdaftar).
     */
    public function destroy(Faculty $faculty)
    {
        if ($faculty->students()->exists()) {
            return redirect()->route('faculties.index', ['tab' => 'faculties'])
                ->with('error', "Fakultas [{$faculty->kode}] {$faculty->nama} tidak dapat dihapus karena masih memiliki mahasiswa terdaftar.");
        }

        $label = "[{$faculty->kode}] {$faculty->nama}";
        $faculty->delete();

        ActivityLog::log(
            "Super Admin menghapus fakultas: {$label}",
            'fakultas'
        );

        return redirect()->route('faculties.index', ['tab' => 'faculties'])
            ->with('success', "Fakultas {$label} berhasil dihapus.");
    }

    /**
     * Simpan program studi baru pada suatu fakultas.
     */
    public function storeStudyProgram(Request $request)
    {
        $validated = $request->validate([
            'faculty_id' => ['required', 'exists:faculties,id'],
            'kode'       => [
                'required',
                'regex:/^[0-9]{2}$/',
                Rule::unique('study_programs', 'kode')->where(function ($query) use ($request) {
                    return $query->where('faculty_id', $request->input('faculty_id'));
                }),
            ],
            'nama'       => ['required', 'string', 'max:150'],
        ], [
            'faculty_id.required' => 'Fakultas wajib dipilih.',
            'faculty_id.exists'   => 'Fakultas yang dipilih tidak valid.',
            'kode.required'       => 'Kode program studi wajib diisi.',
            'kode.regex'          => 'Kode program studi harus tepat 2 digit angka (contoh: 11).',
            'kode.unique'         => 'Kode program studi sudah digunakan pada fakultas tersebut.',
            'nama.required'       => 'Nama program studi wajib diisi.',
            'nama.max'            => 'Nama program studi maksimal 150 karakter.',
        ]);

        $program = StudyProgram::create([
            'faculty_id' => $validated['faculty_id'],
            'kode'       => $validated['kode'],
            'nama'       => trim($validated['nama']),
        ]);

        $faculty = Faculty::find($validated['faculty_id']);

        ActivityLog::log(
            "Super Admin menambahkan program studi baru: [{$faculty->kode}{$program->kode}] {$program->nama} ({$faculty->nama})",
            'fakultas'
        );

        return redirect()->route('faculties.index', ['tab' => 'faculties'])
            ->with('success', "Program Studi [{$program->kode}] {$program->nama} berhasil ditambahkan ke {$faculty->nama}!");
    }

    /**
     * Perbarui program studi.
     */
    public function updateStudyProgram(Request $request, StudyProgram $studyProgram)
    {
        $validated = $request->validate([
            'faculty_id' => ['required', 'exists:faculties,id'],
            'kode'       => [
                'required',
                'regex:/^[0-9]{2}$/',
                Rule::unique('study_programs', 'kode')
                    ->where(fn ($q) => $q->where('faculty_id', $request->input('faculty_id')))
                    ->ignore($studyProgram->id),
            ],
            'nama'       => ['required', 'string', 'max:150'],
        ], [
            'faculty_id.required' => 'Fakultas wajib dipilih.',
            'kode.required'       => 'Kode program studi wajib diisi.',
            'kode.regex'          => 'Kode program studi harus tepat 2 digit angka (contoh: 11).',
            'kode.unique'         => 'Kode program studi sudah digunakan pada fakultas tersebut.',
            'nama.required'       => 'Nama program studi wajib diisi.',
        ]);

        $studyProgram->update([
            'faculty_id' => $validated['faculty_id'],
            'kode'       => $validated['kode'],
            'nama'       => trim($validated['nama']),
        ]);

        ActivityLog::log(
            "Super Admin memperbarui program studi: [{$studyProgram->kode}] {$studyProgram->nama}",
            'fakultas'
        );

        return redirect()->route('faculties.index', ['tab' => 'faculties'])
            ->with('success', "Program Studi [{$studyProgram->kode}] {$studyProgram->nama} berhasil diperbarui!");
    }

    /**
     * Hapus program studi.
     */
    public function destroyStudyProgram(StudyProgram $studyProgram)
    {
        if ($studyProgram->students()->exists()) {
            return redirect()->route('faculties.index', ['tab' => 'faculties'])
                ->with('error', "Program Studi [{$studyProgram->kode}] {$studyProgram->nama} tidak dapat dihapus karena masih memiliki mahasiswa terdaftar.");
        }

        $label = "[{$studyProgram->kode}] {$studyProgram->nama}";
        $studyProgram->delete();

        ActivityLog::log(
            "Super Admin menghapus program studi: {$label}",
            'fakultas'
        );

        return redirect()->route('faculties.index', ['tab' => 'faculties'])
            ->with('success', "Program Studi {$label} berhasil dihapus.");
    }

    /**
     * Daftarkan NRP mahasiswa baru secara otomatis membaca kode fakultas, prodi, dan angkatan.
     */
    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            'nrp'  => ['required', 'regex:/^[0-9]{9}$/', 'unique:students,nrp'],
            'nama' => ['nullable', 'string', 'max:150'],
        ], [
            'nrp.required' => 'NRP mahasiswa wajib diisi.',
            'nrp.regex'    => 'NRP harus terdiri dari tepat 9 digit angka (contoh: 161124013).',
            'nrp.unique'   => 'NRP tersebut sudah terdaftar di sistem.',
        ]);

        $nrp = $validated['nrp'];
        $kodeFakultas = substr($nrp, 0, 2);
        $kodeProdi    = substr($nrp, 2, 2);
        $angkatan     = 2000 + (int) substr($nrp, 4, 2);

        $faculty = Faculty::where('kode', $kodeFakultas)->first();
        if (!$faculty) {
            return redirect()->route('faculties.index', ['tab' => 'students'])
                ->withInput()
                ->with('error', "Kode fakultas ({$kodeFakultas}) pada NRP {$nrp} belum terdaftar. Tambahkan fakultas terlebih dahulu.");
        }

        $program = StudyProgram::where('faculty_id', $faculty->id)
            ->where('kode', $kodeProdi)
            ->first();

        if (!$program) {
            return redirect()->route('faculties.index', ['tab' => 'students'])
                ->withInput()
                ->with('error', "Kode program studi ({$kodeProdi}) untuk {$faculty->nama} belum terdaftar. Tambahkan program studi terlebih dahulu.");
        }

        $student = Student::create([
            'nrp'              => $nrp,
            'nama'             => $validated['nama'] ? trim($validated['nama']) : null,
            'faculty_id'       => $faculty->id,
            'study_program_id' => $program->id,
            'angkatan'         => $angkatan,
            'is_active'        => true,
        ]);

        ActivityLog::log(
            "Super Admin mendaftarkan NRP mahasiswa: {$student->nrp} ({$faculty->nama} - {$program->nama}, Angkatan {$angkatan})",
            'mahasiswa'
        );

        return redirect()->route('faculties.index', ['tab' => 'students'])
            ->with('success', "Mahasiswa NRP {$student->nrp} ({$faculty->nama} - {$program->nama}, Angkatan {$angkatan}) berhasil didaftarkan!");
    }

    /**
     * Aktifkan / nonaktifkan status mahasiswa terdaftar.
     */
    public function toggleStudent(Student $student)
    {
        $student->update(['is_active' => !$student->is_active]);
        $statusLabel = $student->is_active ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLog::log(
            "Super Admin {$statusLabel} status mahasiswa NRP {$student->nrp}",
            'mahasiswa'
        );

        return redirect()->route('faculties.index', ['tab' => 'students'])
            ->with('success', "Status mahasiswa NRP {$student->nrp} berhasil {$statusLabel}.");
    }

    /**
     * Hapus data mahasiswa terdaftar.
     */
    public function destroyStudent(Student $student)
    {
        $nrp = $student->nrp;
        $student->delete();

        ActivityLog::log(
            "Super Admin menghapus data mahasiswa terdaftar NRP {$nrp}",
            'mahasiswa'
        );

        return redirect()->route('faculties.index', ['tab' => 'students'])
            ->with('success', "Data mahasiswa NRP {$nrp} berhasil dihapus.");
    }
}
