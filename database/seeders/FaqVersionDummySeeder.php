<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Faq;
use App\Models\FaqVersion;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class FaqVersionDummySeeder extends Seeder
{
    /**
     * Membuat data dummy beberapa versi FAQ berantai (v1 -> v2 -> v3)
     * agar fitur Riwayat Versi dapat langsung diuji oleh Staf, Validator, maupun Mahasiswa.
     */
    public function run(): void
    {
        $dataEntry = User::where('role', 'data_entry')->first() ?? User::first();
        $validator = User::where('role', 'validator')->first() ?? User::first();

        $catAkademik = Category::firstOrCreate(
            ['slug' => 'akademik'],
            ['nama' => 'Akademik']
        );
        $catCuti = Category::firstOrCreate(
            ['slug' => 'cuti-kelulusan'],
            ['nama' => 'Cuti & Kelulusan']
        );
        $catKeuangan = Category::firstOrCreate(
            ['slug' => 'keuangan-spp'],
            ['nama' => 'Keuangan & SPP']
        );

        // Bersihkan dummy versi sebelumnya jika seeder dijalankan ulang
        $dummyTitles = [
            'Bagaimana prosedur pengajuan cuti kuliah (Kebijakan 2024)?',
            'Bagaimana prosedur pengajuan cuti kuliah secara daring (Pembaruan 2025)?',
            'Bagaimana prosedur pengajuan cuti kuliah terbaru melalui MyUbaya (2026)?',
            'Apakah mahasiswa bisa mengajukan cicilan pembayaran SPP (Aturan Lama)?',
            'Bagaimana ketentuan terbaru cicilan dan penundaan pembayaran uang kuliah (SPP)?',
        ];
        Faq::whereIn('pertanyaan', $dummyTitles)->delete();

        // =====================================================================
        // RANTAI 1: PROSEDUR CUTI KULIAH (v1 -> v2 -> v3)
        // =====================================================================
        $t1Create = now()->subMonths(4);
        $t1Pub    = now()->subMonths(4)->addHours(3);
        $t1Deact  = now()->subMonths(2);

        $cutiV1 = Faq::create([
            'user_id'        => $dataEntry->id,
            'version_number' => 1,
            'pertanyaan'     => 'Bagaimana prosedur pengajuan cuti kuliah (Kebijakan 2024)?',
            'jawaban'        => "1. Mahasiswa mengambil formulir cuti kuliah fisik di loket Direktorat Administrasi Akademik (DAA).\n2. Meminta tanda tangan persetujuan Dosen Wali dan Ketua Program Studi.\n3. Mengembalikan formulir yang telah ditandatangani ke loket DAA beserta kartu mahasiswa.",
            'status'         => 'nonaktif',
            'views'          => 145,
            'helpful'        => 18,
            'not_helpful'    => 3,
            'deactivated_at' => $t1Deact,
            'deactivated_by' => $dataEntry->id,
            'created_at'     => $t1Create,
            'updated_at'     => $t1Deact,
        ]);
        $cutiV1->categories()->sync([$catAkademik->id, $catCuti->id]);

        Review::create([
            'faq_id'     => $cutiV1->id,
            'user_id'    => $validator->id,
            'keputusan'  => 'disetujui',
            'catatan'    => 'Sesuai prosedur DAA tahun 2024.',
            'created_at' => $t1Pub,
            'updated_at' => $t1Pub,
        ]);

        FaqVersion::create([
            'faq_id'              => $cutiV1->id,
            'version_number'      => 1,
            'pertanyaan'          => $cutiV1->pertanyaan,
            'jawaban'             => "Draf awal: Mahasiswa mengambil formulir cuti kuliah di DAA.",
            'categories_snapshot' => ['Akademik', 'Cuti & Kelulusan'],
            'status'              => 'draf',
            'change_type'         => 'dibuat',
            'change_note'         => 'Draf awal dibuat oleh ' . $dataEntry->name,
            'changed_by'          => $dataEntry->id,
            'changed_at'          => $t1Create,
        ]);

        FaqVersion::create([
            'faq_id'              => $cutiV1->id,
            'version_number'      => 2,
            'pertanyaan'          => $cutiV1->pertanyaan,
            'jawaban'             => $cutiV1->jawaban,
            'categories_snapshot' => ['Akademik', 'Cuti & Kelulusan'],
            'status'              => 'terbit',
            'change_type'         => 'disetujui',
            'change_note'         => 'Disetujui & dipublikasikan (Sesuai prosedur DAA tahun 2024)',
            'changed_by'          => $validator->id,
            'changed_at'          => $t1Pub,
        ]);

        FaqVersion::create([
            'faq_id'              => $cutiV1->id,
            'version_number'      => 3,
            'pertanyaan'          => $cutiV1->pertanyaan,
            'jawaban'             => $cutiV1->jawaban,
            'categories_snapshot' => ['Akademik', 'Cuti & Kelulusan'],
            'status'              => 'nonaktif',
            'change_type'         => 'dinonaktifkan',
            'change_note'         => 'Dinonaktifkan karena proses cuti beralih ke pengajuan daring.',
            'changed_by'          => $dataEntry->id,
            'changed_at'          => $t1Deact,
        ]);

        // --- Versi 2 Cuti Kuliah ---
        $t2Create = $t1Deact->copy()->addMinutes(15);
        $t2RevReq = $t2Create->copy()->addHours(2);
        $t2Resub  = $t2RevReq->copy()->addHours(3);
        $t2Pub    = $t2Resub->copy()->addHours(2);
        $t2Deact  = now()->subDays(14);

        $cutiV2 = Faq::create([
            'user_id'        => $dataEntry->id,
            'parent_faq_id'  => $cutiV1->id,
            'version_number' => 2,
            'pertanyaan'     => 'Bagaimana prosedur pengajuan cuti kuliah secara daring (Pembaruan 2025)?',
            'jawaban'        => "1. Login ke portal akademik mahasiswa dan pilih menu Pengajuan Cuti.\n2. Unggah surat permohonan cuti yang telah diketahui orang tua/wali dalam format PDF.\n3. Tunggu persetujuan Dosen Wali dan Kaprodi secara online maksimal 3 hari kerja sebelum batas akhir masa revisi KRS.",
            'status'         => 'nonaktif',
            'views'          => 230,
            'helpful'        => 32,
            'not_helpful'    => 2,
            'deactivated_at' => $t2Deact,
            'deactivated_by' => $dataEntry->id,
            'created_at'     => $t2Create,
            'updated_at'     => $t2Deact,
        ]);
        $cutiV2->categories()->sync([$catAkademik->id, $catCuti->id]);

        Review::create([
            'faq_id'     => $cutiV2->id,
            'user_id'    => $validator->id,
            'keputusan'  => 'revisi',
            'catatan'    => 'Mohon tambahkan informasi batas waktu pengajuan cuti dan format dokumen PDF.',
            'created_at' => $t2RevReq,
            'updated_at' => $t2RevReq,
        ]);
        Review::create([
            'faq_id'     => $cutiV2->id,
            'user_id'    => $validator->id,
            'keputusan'  => 'disetujui',
            'catatan'    => 'Revisi lengkap, disetujui untuk tayang.',
            'created_at' => $t2Pub,
            'updated_at' => $t2Pub,
        ]);

        FaqVersion::create([
            'faq_id'              => $cutiV2->id,
            'version_number'      => 1,
            'pertanyaan'          => $cutiV2->pertanyaan,
            'jawaban'             => "1. Login ke portal akademik.\n2. Isi form pengajuan cuti dan tunggu persetujuan.",
            'categories_snapshot' => ['Akademik', 'Cuti & Kelulusan'],
            'status'              => 'menunggu',
            'change_type'         => 'digantikan',
            'change_note'         => "Versi pengganti dibuat dari FAQ #{$cutiV1->id}",
            'changed_by'          => $dataEntry->id,
            'changed_at'          => $t2Create,
        ]);

        FaqVersion::create([
            'faq_id'              => $cutiV2->id,
            'version_number'      => 2,
            'pertanyaan'          => $cutiV2->pertanyaan,
            'jawaban'             => "1. Login ke portal akademik.\n2. Isi form pengajuan cuti dan tunggu persetujuan.",
            'categories_snapshot' => ['Akademik', 'Cuti & Kelulusan'],
            'status'              => 'menunggu',
            'change_type'         => 'direvisi',
            'change_note'         => 'Permintaan revisi ke-1 oleh Validator: Mohon tambahkan informasi batas waktu pengajuan cuti dan format dokumen PDF.',
            'changed_by'          => $validator->id,
            'changed_at'          => $t2RevReq,
        ]);

        FaqVersion::create([
            'faq_id'              => $cutiV2->id,
            'version_number'      => 3,
            'pertanyaan'          => $cutiV2->pertanyaan,
            'jawaban'             => $cutiV2->jawaban,
            'categories_snapshot' => ['Akademik', 'Cuti & Kelulusan'],
            'status'              => 'menunggu',
            'change_type'         => 'direvisi',
            'change_note'         => 'Revisi oleh ' . $dataEntry->name . ' dan diajukan kembali ke Validator',
            'changed_by'          => $dataEntry->id,
            'changed_at'          => $t2Resub,
        ]);

        FaqVersion::create([
            'faq_id'              => $cutiV2->id,
            'version_number'      => 4,
            'pertanyaan'          => $cutiV2->pertanyaan,
            'jawaban'             => $cutiV2->jawaban,
            'categories_snapshot' => ['Akademik', 'Cuti & Kelulusan'],
            'status'              => 'terbit',
            'change_type'         => 'disetujui',
            'change_note'         => 'Disetujui & dipublikasikan (Revisi lengkap, disetujui untuk tayang)',
            'changed_by'          => $validator->id,
            'changed_at'          => $t2Pub,
        ]);

        FaqVersion::create([
            'faq_id'              => $cutiV2->id,
            'version_number'      => 5,
            'pertanyaan'          => $cutiV2->pertanyaan,
            'jawaban'             => $cutiV2->jawaban,
            'categories_snapshot' => ['Akademik', 'Cuti & Kelulusan'],
            'status'              => 'nonaktif',
            'change_type'         => 'dinonaktifkan',
            'change_note'         => 'Dinonaktifkan karena pembaruan integrasi MyUbaya 2026.',
            'changed_by'          => $dataEntry->id,
            'changed_at'          => $t2Deact,
        ]);

        // --- Versi 3 Cuti Kuliah (BERLAKU SAAT INI) ---
        $t3Create = $t2Deact->copy()->addMinutes(20);
        $t3Pub    = $t3Create->copy()->addHours(1);

        $cutiV3 = Faq::create([
            'user_id'        => $dataEntry->id,
            'parent_faq_id'  => $cutiV2->id,
            'version_number' => 3,
            'pertanyaan'     => 'Bagaimana prosedur pengajuan cuti kuliah terbaru melalui MyUbaya (2026)?',
            'jawaban'        => "1. Masuk ke aplikasi atau portal MyUbaya menggunakan akun NRP aktif.\n2. Buka menu Layanan Akademik -> Permohonan Cuti Studi (minimal telah menempuh 2 semester dan bebas tanggungan keuangan).\n3. Pilih semester cuti, lengkapi alasan pengajuan, dan kirim permohonan tanpa perlu unggah berkas fisik.\n4. Persetujuan Dosen Wali, Kaprodi, dan DAA diproses otomatis secara berjenjang maksimal 2 hari kerja dengan notifikasi status langsung di MyUbaya.",
            'status'         => 'terbit',
            'views'          => 312,
            'helpful'        => 48,
            'not_helpful'    => 1,
            'created_at'     => $t3Create,
            'updated_at'     => $t3Pub,
        ]);
        $cutiV3->categories()->sync([$catAkademik->id, $catCuti->id]);

        Review::create([
            'faq_id'     => $cutiV3->id,
            'user_id'    => $validator->id,
            'keputusan'  => 'disetujui',
            'catatan'    => 'Pembaruan alur MyUbaya 2026 valid dan siap berlaku.',
            'created_at' => $t3Pub,
            'updated_at' => $t3Pub,
        ]);

        FaqVersion::create([
            'faq_id'              => $cutiV3->id,
            'version_number'      => 1,
            'pertanyaan'          => $cutiV3->pertanyaan,
            'jawaban'             => $cutiV3->jawaban,
            'categories_snapshot' => ['Akademik', 'Cuti & Kelulusan'],
            'status'              => 'menunggu',
            'change_type'         => 'digantikan',
            'change_note'         => "Versi pengganti dibuat dari FAQ #{$cutiV2->id}",
            'changed_by'          => $dataEntry->id,
            'changed_at'          => $t3Create,
        ]);

        FaqVersion::create([
            'faq_id'              => $cutiV3->id,
            'version_number'      => 2,
            'pertanyaan'          => $cutiV3->pertanyaan,
            'jawaban'             => $cutiV3->jawaban,
            'categories_snapshot' => ['Akademik', 'Cuti & Kelulusan'],
            'status'              => 'terbit',
            'change_type'         => 'disetujui',
            'change_note'         => 'Disetujui & dipublikasikan (Pembaruan alur MyUbaya 2026 valid dan siap berlaku)',
            'changed_by'          => $validator->id,
            'changed_at'          => $t3Pub,
        ]);

        // =====================================================================
        // RANTAI 2: CICILAN & PENUNDAAN SPP (v1 -> v2)
        // =====================================================================
        $s1Create = now()->subMonths(3);
        $s1Pub    = $s1Create->copy()->addHours(4);
        $s1Deact  = now()->subDays(10);

        $sppV1 = Faq::create([
            'user_id'        => $dataEntry->id,
            'version_number' => 1,
            'pertanyaan'     => 'Apakah mahasiswa bisa mengajukan cicilan pembayaran SPP (Aturan Lama)?',
            'jawaban'        => "Mahasiswa dapat mengajukan permohonan dispensasi cicilan SPP dalam 2 tahap pembayaran dengan mendatangi Bagian Keuangan dan menyerahkan surat pernyataan bermaterai dari orang tua.",
            'status'         => 'nonaktif',
            'views'          => 188,
            'helpful'        => 21,
            'not_helpful'    => 4,
            'deactivated_at' => $s1Deact,
            'deactivated_by' => $dataEntry->id,
            'created_at'     => $s1Create,
            'updated_at'     => $s1Deact,
        ]);
        $sppV1->categories()->sync([$catKeuangan->id]);

        Review::create([
            'faq_id'     => $sppV1->id,
            'user_id'    => $validator->id,
            'keputusan'  => 'disetujui',
            'catatan'    => 'Disetujui sesuai edaran keuangan semester lalu.',
            'created_at' => $s1Pub,
            'updated_at' => $s1Pub,
        ]);

        FaqVersion::create([
            'faq_id'              => $sppV1->id,
            'version_number'      => 1,
            'pertanyaan'          => $sppV1->pertanyaan,
            'jawaban'             => $sppV1->jawaban,
            'categories_snapshot' => ['Keuangan & SPP'],
            'status'              => 'terbit',
            'change_type'         => 'disetujui',
            'change_note'         => 'Disetujui & dipublikasikan sesuai edaran keuangan.',
            'changed_by'          => $validator->id,
            'changed_at'          => $s1Pub,
        ]);

        FaqVersion::create([
            'faq_id'              => $sppV1->id,
            'version_number'      => 2,
            'pertanyaan'          => $sppV1->pertanyaan,
            'jawaban'             => $sppV1->jawaban,
            'categories_snapshot' => ['Keuangan & SPP'],
            'status'              => 'nonaktif',
            'change_type'         => 'dinonaktifkan',
            'change_note'         => 'Diganti dengan skema cicilan 3 tahap terbaru.',
            'changed_by'          => $dataEntry->id,
            'changed_at'          => $s1Deact,
        ]);

        // --- Versi 2 Cicilan SPP (BERLAKU SAAT INI) ---
        $s2Create = $s1Deact->copy()->addMinutes(10);
        $s2Pub    = $s2Create->copy()->addHours(2);

        $sppV2 = Faq::create([
            'user_id'        => $dataEntry->id,
            'parent_faq_id'  => $sppV1->id,
            'version_number' => 2,
            'pertanyaan'     => 'Bagaimana ketentuan terbaru cicilan dan penundaan pembayaran uang kuliah (SPP)?',
            'jawaban'        => "1. Mulai semester berjalan, mahasiswa dapat mengajukan cicilan uang kuliah hingga 3 tahap (40% - 30% - 30%) secara langsung melalui menu Keuangan di MyUbaya.\n2. Pengajuan wajib dilakukan paling lambat 7 hari sebelum batas akhir pembayaran registrasi.\n3. Pembayaran tiap tahap dapat dilakukan melalui Virtual Account bank mitra tanpa perlu datang ke loket kampus.",
            'status'         => 'terbit',
            'views'          => 274,
            'helpful'        => 41,
            'not_helpful'    => 2,
            'created_at'     => $s2Create,
            'updated_at'     => $s2Pub,
        ]);
        $sppV2->categories()->sync([$catKeuangan->id]);

        Review::create([
            'faq_id'     => $sppV2->id,
            'user_id'    => $validator->id,
            'keputusan'  => 'disetujui',
            'catatan'    => 'Ketentuan cicilan 3 tahap sudah terverifikasi Bagian Keuangan.',
            'created_at' => $s2Pub,
            'updated_at' => $s2Pub,
        ]);

        FaqVersion::create([
            'faq_id'              => $sppV2->id,
            'version_number'      => 1,
            'pertanyaan'          => $sppV2->pertanyaan,
            'jawaban'             => $sppV2->jawaban,
            'categories_snapshot' => ['Keuangan & SPP'],
            'status'              => 'menunggu',
            'change_type'         => 'digantikan',
            'change_note'         => "Versi pengganti dibuat dari FAQ #{$sppV1->id}",
            'changed_by'          => $dataEntry->id,
            'changed_at'          => $s2Create,
        ]);

        FaqVersion::create([
            'faq_id'              => $sppV2->id,
            'version_number'      => 2,
            'pertanyaan'          => $sppV2->pertanyaan,
            'jawaban'             => $sppV2->jawaban,
            'categories_snapshot' => ['Keuangan & SPP'],
            'status'              => 'terbit',
            'change_type'         => 'disetujui',
            'change_note'         => 'Disetujui & dipublikasikan (Ketentuan cicilan 3 tahap sudah terverifikasi Bagian Keuangan)',
            'changed_by'          => $validator->id,
            'changed_at'          => $s2Pub,
        ]);

        $this->command?->info("Dummy versi FAQ berhasil dibuat: Cuti Kuliah (FAQ #{$cutiV1->id} -> #{$cutiV2->id} -> #{$cutiV3->id}) & Cicilan SPP (FAQ #{$sppV1->id} -> #{$sppV2->id}).");
    }
}
