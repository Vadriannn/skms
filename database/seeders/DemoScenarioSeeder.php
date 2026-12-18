<?php

namespace Database\Seeders;

use App\Models\DuplicateLog;
use App\Models\Faq;
use App\Models\FaqVersion;
use App\Models\QuestionSubmission;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoScenarioSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tiket Overdue (terlambat > 3x24 jam hari kerja) dengan NRP 161124006
        $overdueQuestion = 'Bagaimana cara mengajukan permohonan pindah kelas paralel setelah masa perwalian KRS berakhir?';
        if (!QuestionSubmission::where('nrp', '161124006')->where('pertanyaan', $overdueQuestion)->exists()) {
            $overdueTicket = new QuestionSubmission([
                'nrp'         => '161124006',
                'pertanyaan'  => $overdueQuestion,
                'status'      => 'menunggu',
                'is_followup' => false,
            ]);
            $overdueTicket->created_at = now()->subDays(7);
            $overdueTicket->updated_at = now()->subDays(7);
            $overdueTicket->save();
        }

        // 2. Tiket Pertanyaan Mahasiswa (Tepat Waktu) dengan NRP 161124006
        $normalQuestion = 'Apakah surat keterangan aktif kuliah untuk keperluan beasiswa eksternal bisa diurus secara online?';
        if (!QuestionSubmission::where('nrp', '161124006')->where('pertanyaan', $normalQuestion)->exists()) {
            $normalTicket = new QuestionSubmission([
                'nrp'         => '161124006',
                'pertanyaan'  => $normalQuestion,
                'status'      => 'menunggu',
                'is_followup' => false,
            ]);
            $normalTicket->created_at = now()->subHours(2);
            $normalTicket->updated_at = now()->subHours(2);
            $normalTicket->save();
        }

        // 3. FAQ Pending (menunggu validasi) yang terindikasi duplikat di atas 60%
        $dataEntry = User::where('role', 'data_entry')->first() ?? User::first();
        $similarFaq = Faq::with('categories')
            ->where('status', 'terbit')
            ->where('pertanyaan', 'like', '%cuti%')
            ->first()
            ?? Faq::with('categories')->where('status', 'terbit')->first();

        if ($dataEntry && $similarFaq) {
            $dupQuestion = 'Bagaimana prosedur dan syarat pengajuan cuti kuliah Berhenti Studi Sementara (BSS) di UBAYA?';
            $pendingFaq = Faq::where('pertanyaan', $dupQuestion)->where('status', 'menunggu')->first();

            if (!$pendingFaq) {
                $pendingFaq = Faq::create([
                    'user_id'        => $dataEntry->id,
                    'version_number' => 1,
                    'pertanyaan'     => $dupQuestion,
                    'jawaban'        => "Mahasiswa yang ingin mengajukan cuti kuliah Berhenti Studi Sementara (BSS) dapat mengajukan permohonan melalui portal my.ubaya.ac.id sebelum perkuliahan semester berjalan dimulai.\n\nSyarat utama:\n1. Bukan mahasiswa baru semester 1.\n2. Telah berkonsultasi dengan Dosen Wali (Academic Advisor).\n3. Melampirkan persetujuan orang tua/wali.",
                    'status'         => 'menunggu',
                    'views'          => 0,
                    'helpful'        => 0,
                    'not_helpful'    => 0,
                ]);

                if ($similarFaq->categories->isNotEmpty()) {
                    $pendingFaq->categories()->sync($similarFaq->categories->pluck('id')->all());
                }

                FaqVersion::create([
                    'faq_id'              => $pendingFaq->id,
                    'version_number'      => 1,
                    'pertanyaan'          => $pendingFaq->pertanyaan,
                    'jawaban'             => $pendingFaq->jawaban,
                    'categories_snapshot' => $similarFaq->categories->pluck('nama')->values()->all(),
                    'status'              => 'menunggu',
                    'change_type'         => 'diajukan',
                    'change_note'         => 'Diajukan untuk validasi oleh ' . $dataEntry->name,
                    'changed_by'          => $dataEntry->id,
                    'changed_at'          => now(),
                ]);
            }

            if (!DuplicateLog::where('faq_id', $pendingFaq->id)->exists()) {
                DuplicateLog::create([
                    'faq_id'         => $pendingFaq->id,
                    'similar_faq_id' => $similarFaq->id,
                    'score'          => 0.78,
                    'checked_at'     => now(),
                ]);
            }
        }

        // 4. Contoh FAQ Terbit yang Kurang Membantu (rasio membantu < 70%) untuk menu "FAQ tidak membantu"
        if ($dataEntry) {
            $unhelpfulSamples = [
                [
                    'pertanyaan'  => 'Bagaimana prosedur peminjaman ruang kelas di luar jam perkuliahan?',
                    'jawaban'     => 'Silakan menghubungi bagian sarana dan prasarana fakultas untuk informasi peminjaman ruangan.',
                    'views'       => 48,
                    'helpful'     => 2,
                    'not_helpful' => 8, // 20% membantu
                ],
                [
                    'pertanyaan'  => 'Bagaimana cara mengurus penggantian Kartu Tanda Mahasiswa (KTM) yang hilang?',
                    'jawaban'     => 'Mahasiswa dapat melapor ke bagian kemahasiswaan untuk pengurusan KTM pengganti.',
                    'views'       => 63,
                    'helpful'     => 3,
                    'not_helpful' => 5, // 37.5% membantu
                ],
            ];

            $defaultCategoryIds = $similarFaq && $similarFaq->categories->isNotEmpty()
                ? $similarFaq->categories->take(1)->pluck('id')->all()
                : [];

            foreach ($unhelpfulSamples as $sample) {
                $existing = Faq::where('pertanyaan', $sample['pertanyaan'])->first();
                if (!$existing) {
                    $faq = Faq::create([
                        'user_id'        => $dataEntry->id,
                        'version_number' => 1,
                        'pertanyaan'     => $sample['pertanyaan'],
                        'jawaban'        => $sample['jawaban'],
                        'status'         => 'terbit',
                        'views'          => $sample['views'],
                        'helpful'        => $sample['helpful'],
                        'not_helpful'    => $sample['not_helpful'],
                    ]);

                    if (!empty($defaultCategoryIds)) {
                        $faq->categories()->sync($defaultCategoryIds);
                    }
                }
            }
        }
    }
}
