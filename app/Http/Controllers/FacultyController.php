<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Faculty;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacultyController extends Controller
{
    /**
     * Tampilkan halaman Manajemen Fakultas dan Program Studi (Super Admin).
     */
    public function index()
    {
        $faculties = Faculty::with(['studyPrograms' => function ($q) {
            $q->orderBy('kode');
        }])
            ->withCount('studyPrograms')
            ->orderBy('kode')
            ->get();

        return view('faculties.index', compact('faculties'));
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
     * Hapus fakultas.
     */
    public function destroy(Faculty $faculty)
    {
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
        $label = "[{$studyProgram->kode}] {$studyProgram->nama}";
        $studyProgram->delete();

        ActivityLog::log(
            "Super Admin menghapus program studi: {$label}",
            'fakultas'
        );

        return redirect()->route('faculties.index', ['tab' => 'faculties'])
            ->with('success', "Program Studi {$label} berhasil dihapus.");
    }
}
