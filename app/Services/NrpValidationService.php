<?php

namespace App\Services;

use App\Models\Faculty;
use App\Models\Student;
use App\Models\StudyProgram;

class NrpValidationService
{
    /**
     * Validasi format NRP (9 digit), cocokkan kode fakultas & program studi di database,
     * serta pastikan NRP benar-benar terdaftar sebagai mahasiswa aktif.
     *
     * Struktur NRP (9 digit):
     * - 2 digit pertama (0..1): Kode Fakultas (contoh: 16 = Fakultas Teknik)
     * - 2 digit berikutnya (2..3): Kode Program Studi (contoh: 11 = Teknik Sistem Informasi)
     * - 2 digit berikutnya (4..5): Tahun Angkatan (contoh: 24 = 2024)
     * - 3 digit terakhir (6..8): Nomor urut mahasiswa
     */
    public function validateAndParse(string $nrp): array
    {
        $nrp = trim($nrp);

        if (!preg_match('/^[0-9]{9}$/', $nrp)) {
            return [
                'valid'   => false,
                'message' => 'NRP tidak valid. NRP mahasiswa UBAYA harus terdiri dari tepat 9 digit angka (contoh: 161124013).',
            ];
        }

        $kodeFakultas = substr($nrp, 0, 2);
        $kodeProdi    = substr($nrp, 2, 2);
        $kodeAngkatan = substr($nrp, 4, 2);
        $angkatan     = 2000 + (int) $kodeAngkatan;

        $faculty = Faculty::where('kode', $kodeFakultas)->first();
        if (!$faculty) {
            return [
                'valid'   => false,
                'message' => "Kode fakultas ({$kodeFakultas}) pada NRP {$nrp} tidak ditemukan di sistem.",
            ];
        }

        $studyProgram = StudyProgram::where('faculty_id', $faculty->id)
            ->where('kode', $kodeProdi)
            ->first();

        if (!$studyProgram) {
            return [
                'valid'   => false,
                'message' => "Kode program studi ({$kodeProdi}) untuk {$faculty->nama} tidak ditemukan di sistem.",
            ];
        }

        $student = Student::with(['faculty', 'studyProgram'])
            ->where('nrp', $nrp)
            ->where('is_active', true)
            ->first();

        if (!$student) {
            return [
                'valid'   => false,
                'message' => "NRP {$nrp} ({$faculty->nama} - {$studyProgram->nama}, Angkatan {$angkatan}) tidak terdaftar sebagai mahasiswa aktif.",
            ];
        }

        return [
            'valid'         => true,
            'nrp'           => $nrp,
            'student'       => $student,
            'faculty'       => $faculty,
            'study_program' => $studyProgram,
            'angkatan'      => $angkatan,
        ];
    }
}
