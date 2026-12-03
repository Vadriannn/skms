<?php

namespace Database\Seeders;

use App\Models\Faculty;
use App\Models\Student;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class FacultyStudentSeeder extends Seeder
{
    /**
     * Seed data awal Fakultas, Program Studi, dan Mahasiswa terdaftar UBAYA.
     */
    public function run(): void
    {
        $facultiesData = [
            [
                'kode' => '11',
                'nama' => 'Fakultas Farmasi',
                'programs' => [
                    ['kode' => '01', 'nama' => 'Farmasi'],
                ],
            ],
            [
                'kode' => '12',
                'nama' => 'Fakultas Hukum',
                'programs' => [
                    ['kode' => '01', 'nama' => 'Ilmu Hukum'],
                ],
            ],
            [
                'kode' => '13',
                'nama' => 'Fakultas Bisnis dan Ekonomika',
                'programs' => [
                    ['kode' => '01', 'nama' => 'Manajemen'],
                    ['kode' => '02', 'nama' => 'Akuntansi'],
                    ['kode' => '03', 'nama' => 'Ilmu Ekonomi'],
                ],
            ],
            [
                'kode' => '15',
                'nama' => 'Fakultas Psikologi',
                'programs' => [
                    ['kode' => '01', 'nama' => 'Psikologi'],
                ],
            ],
            [
                'kode' => '16',
                'nama' => 'Fakultas Teknik',
                'programs' => [
                    ['kode' => '01', 'nama' => 'Teknik Elektro'],
                    ['kode' => '02', 'nama' => 'Teknik Industri'],
                    ['kode' => '06', 'nama' => 'Teknik Informatika'],
                    ['kode' => '11', 'nama' => 'Teknik Sistem Informasi'],
                ],
            ],
        ];

        $facultyMap = [];
        $programMap = [];

        foreach ($facultiesData as $fData) {
            $faculty = Faculty::firstOrCreate(
                ['kode' => $fData['kode']],
                ['nama' => $fData['nama']]
            );
            $facultyMap[$fData['kode']] = $faculty;

            foreach ($fData['programs'] as $pData) {
                $program = StudyProgram::firstOrCreate(
                    ['faculty_id' => $faculty->id, 'kode' => $pData['kode']],
                    ['nama' => $pData['nama']]
                );
                $programMap[$fData['kode'] . $pData['kode']] = $program;
            }
        }

        // Data mahasiswa terdaftar untuk keperluan pengujian & penggunaan awal
        $studentsData = [
            ['nrp' => '161124013', 'nama' => 'Andi Pratama'],
            ['nrp' => '161124011', 'nama' => 'Siti Rahmawati'],
            ['nrp' => '160421001', 'nama' => 'Budi Santoso'],
            ['nrp' => '160422015', 'nama' => 'Dewi Lestari'],
            ['nrp' => '130123008', 'nama' => 'Rizky Maulana'],
            ['nrp' => '120124005', 'nama' => 'Nadia Putri'],
        ];

        foreach ($studentsData as $sData) {
            $nrp = $sData['nrp'];
            $fCode = substr($nrp, 0, 2);
            $pCode = substr($nrp, 2, 2);
            $angkatan = 2000 + (int) substr($nrp, 4, 2);

            $faculty = $facultyMap[$fCode] ?? null;
            $program = $programMap[$fCode . $pCode] ?? null;

            if ($faculty && $program) {
                Student::firstOrCreate(
                    ['nrp' => $nrp],
                    [
                        'nama'             => $sData['nama'],
                        'faculty_id'       => $faculty->id,
                        'study_program_id' => $program->id,
                        'angkatan'         => $angkatan,
                        'is_active'        => true,
                    ]
                );
            }
        }
    }
}
