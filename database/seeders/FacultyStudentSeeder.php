<?php

namespace Database\Seeders;

use App\Models\Faculty;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class FacultyStudentSeeder extends Seeder
{
    /**
     * Seed data awal Fakultas dan Program Studi UBAYA.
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

        foreach ($facultiesData as $fData) {
            $faculty = Faculty::firstOrCreate(
                ['kode' => $fData['kode']],
                ['nama' => $fData['nama']]
            );

            foreach ($fData['programs'] as $pData) {
                StudyProgram::firstOrCreate(
                    ['faculty_id' => $faculty->id, 'kode' => $pData['kode']],
                    ['nama' => $pData['nama']]
                );
            }
        }
    }
}
