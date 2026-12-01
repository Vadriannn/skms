<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Faq;
use App\Models\User;
use Illuminate\Database\Seeder;

class UbayaPedomanFaqSeeder extends Seeder
{
    /**
     * Seeder komprehensif berbasis Pedoman Mahasiswa Universitas Surabaya (UBAYA)
     * (https://web.ubaya.ac.id/admik/pedomanmahasiswa/)
     * untuk memudahkan pengujian relevansi pencarian TF-IDF & filter multi-kategori.
     *
     * Idempoten: menggunakan firstOrCreate/updateOrCreate sehingga aman dijalankan berulang
     * tanpa menghapus data FAQ atau tiket yang sudah ada.
     */
    public function run(): void
    {
        $author = User::where('role', 'data_entry')->first()
            ?? User::where('role', 'super_admin')->first()
            ?? User::first();

        if (!$author) {
            $this->command?->error('Tidak ada user di tabel users. Jalankan UsersSeeder terlebih dahulu.');
            return;
        }

        // 1. Pastikan seluruh kategori resmi Pedoman Mahasiswa tersedia
        $categoryDefinitions = [
            ['nama' => 'Akademik', 'slug' => 'akademik'],
            ['nama' => 'Registrasi & KRS', 'slug' => 'registrasi-krs'],
            ['nama' => 'Cuti & Kelulusan', 'slug' => 'cuti-kelulusan'],
            ['nama' => 'Keuangan & SPP', 'slug' => 'keuangan-spp'],
            ['nama' => 'Kemahasiswaan', 'slug' => 'kemahasiswaan'],
            ['nama' => 'Layanan & Fasilitas', 'slug' => 'layanan-fasilitas'],
            ['nama' => 'Tata Tertib & Kode Etik', 'slug' => 'tata-tertib-kode-etik'],
        ];

        $categories = [];
        foreach ($categoryDefinitions as $cat) {
            $categories[$cat['slug']] = Category::firstOrCreate(
                ['slug' => $cat['slug']],
                ['nama' => $cat['nama']]
            );
        }

        // 2. Daftar 65 FAQ berbasis Pedoman Mahasiswa UBAYA
        $faqs = [
            // ── A. REGISTRASI, PERWALIAN & KRS (11 FAQ) ─────────────────────────
            [
                'pertanyaan' => 'Bagaimana cara melakukan perwalian dan pengisian KRS online di UBAYA?',
                'jawaban' => "Pengisian rencana studi (KRS) dan perwalian dilakukan setiap awal semester melalui portal my.ubaya.ac.id sesuai jadwal di Kalender Akademik:\n"
                    . "1. Pastikan kewajiban administrasi keuangan (UPP) semester berjalan sudah lunas agar akses perwalian terbuka.\n"
                    . "2. Login ke portal my.ubaya.ac.id menggunakan akun mahasiswa (sNRP).\n"
                    . "3. Buka menu Akademik lalu pilih Perwalian / Rencana Studi (KRS).\n"
                    . "4. Pilih mata kuliah dan kelas paralel yang sesuai kurikulum serta tidak bentrok jadwal.\n"
                    . "5. Konsultasikan rencana studi dengan Academic Advisor (Dosen Wali) bila diperlukan, kemudian lakukan finalisasi KRS.",
                'views' => 185,
                'helpful' => 42,
                'cats' => ['registrasi-krs', 'akademik'],
            ],
            [
                'pertanyaan' => 'Apakah KRS yang sudah diisi bisa diubah saat masa batal tambah?',
                'jawaban' => "Ya, mata kuliah yang sudah diambil pada saat perwalian dapat diubah pada periode Batal Tambah (Revisi KRS) sesuai jadwal Kalender Akademik UBAYA:\n"
                    . "1. Login ke portal my.ubaya.ac.id pada periode Batal Tambah.\n"
                    . "2. Pilih mata kuliah yang ingin dibatalkan atau ditambahkan selama kuota kelas masih tersedia dan tidak melampaui batas SKS maksimal.\n"
                    . "3. Pastikan perubahan tidak melanggar prasyarat mata kuliah.\n"
                    . "4. Simpan perubahan dan cek kembali jadwal kuliah terbaru di KSS/KRS Anda.",
                'views' => 152,
                'helpful' => 36,
                'cats' => ['registrasi-krs', 'akademik'],
            ],
            [
                'pertanyaan' => 'Siapa saja mahasiswa yang wajib berkonsultasi dengan Academic Advisor saat perwalian?',
                'jawaban' => "Berdasarkan Pedoman Mahasiswa UBAYA, konsultasi dengan Academic Advisor (Dosen Wali) sangat dianjurkan bagi seluruh mahasiswa, dan bersifat wajib bagi:\n"
                    . "1. Mahasiswa yang memiliki Indeks Prestasi Semester (IPS) di bawah 2,00.\n"
                    . "2. Mahasiswa yang capaian SKS kumulatifnya berada di bawah ambang minimum evaluasi studi (misalnya kurang dari 9 SKS di akhir semester 1, 18 SKS di akhir semester 2, atau 27 SKS di akhir semester 3).\n"
                    . "3. Mahasiswa yang berada pada masa peringatan atau mendekati batas evaluasi masa studi.\n"
                    . "4. Mahasiswa yang berencana mengambil cuti studi (BSS/MSS) atau konversi kegiatan MBKM.",
                'views' => 74,
                'helpful' => 19,
                'cats' => ['registrasi-krs', 'akademik'],
            ],
            [
                'pertanyaan' => 'Berapa batas maksimal SKS yang boleh diambil per semester di UBAYA?',
                'jawaban' => "Beban studi maksimal (jumlah SKS) yang boleh ditempuh mahasiswa pada semester berikutnya ditentukan oleh Indeks Prestasi Semester (IPS) terakhir:\n"
                    . "1. IPS 3,00 – 4,00 berhak mengambil hingga 24 SKS.\n"
                    . "2. IPS 2,50 – 2,99 dapat mengambil maksimal 20 – 21 SKS.\n"
                    . "3. IPS 2,00 – 2,49 dapat mengambil maksimal 18 SKS.\n"
                    . "4. IPS di bawah 2,00 dibatasi maksimal 12 – 15 SKS dan wajib berkonsultasi dengan Academic Advisor.\n"
                    . "Khusus mahasiswa baru semester 1, paket mata kuliah dan beban SKS ditetapkan langsung oleh program studi.",
                'views' => 138,
                'helpful' => 31,
                'cats' => ['registrasi-krs', 'akademik'],
            ],
            [
                'pertanyaan' => 'Bagaimana ketentuan pengambilan Semester Antara atau Semester Pendek di UBAYA?',
                'jawaban' => "Selain semester reguler (Gasal dan Genap), UBAYA dapat menyelenggarakan Semester Antara (Semester Pendek) pada masa jeda antar semester reguler:\n"
                    . "1. Ditujukan untuk membantu mahasiswa memperbaiki nilai mata kuliah tertentu atau mempercepat masa studi.\n"
                    . "2. Jumlah beban SKS maksimal pada Semester Antara dibatasi (umumnya maksimal 9 SKS sesuai ketentuan fakultas).\n"
                    . "3. Daftar mata kuliah yang dibuka, kuota minimum kelas, jadwal pendaftaran, dan tarif biaya per SKS diumumkan oleh masing-masing fakultas sebelum semester antara dimulai.",
                'views' => 112,
                'helpful' => 27,
                'cats' => ['registrasi-krs', 'akademik'],
            ],
            [
                'pertanyaan' => 'Apa yang harus dilakukan jika terlambat atau gagal mengisi KRS saat jadwal perwalian?',
                'jawaban' => "Jika mahasiswa terlambat melakukan perwalian atau mengalami kendala sistem saat pengisian KRS:\n"
                    . "1. Segera periksa apakah ada tagihan UPP yang belum terverifikasi lunas di my.ubaya.ac.id.\n"
                    . "2. Hubungi staf Tata Usaha (TU) Fakultas atau Direktorat Administrasi Akademik (DAA) sebelum masa Batal Tambah berakhir.\n"
                    . "3. Ajukan permohonan perwalian susulan sesuai ketentuan fakultas dengan melampirkan bukti kendala atau persetujuan Academic Advisor.\n"
                    . "4. Mahasiswa yang tidak melakukan perwalian hingga batas akhir tanpa pengajuan cuti (BSS) berisiko berstatus tidak aktif pada semester tersebut.",
                'views' => 89,
                'helpful' => 22,
                'cats' => ['registrasi-krs'],
            ],
            [
                'pertanyaan' => 'Cara melihat jadwal kuliah, ruang kelas, dan KHS online di my.ubaya.ac.id',
                'jawaban' => "Seluruh informasi jadwal perkuliahan dan hasil studi tersedia secara daring di portal my.ubaya.ac.id:\n"
                    . "1. Login ke https://my.ubaya.ac.id menggunakan akun sNRP dan kata sandi Anda.\n"
                    . "2. Untuk melihat jadwal kuliah dan ruang kelas, buka menu Akademik > Jadwal Kuliah / Kartu Studi Semester (KSS).\n"
                    . "3. Untuk melihat nilai mata kuliah, IPS, dan IPK setiap semester, buka menu Akademik > Kartu Hasil Studi (KHS) atau Transkrip Sementara.\n"
                    . "4. Pastikan Anda telah mengisi kuesioner EDOM agar seluruh nilai KHS dapat ditampilkan penuh.",
                'views' => 104,
                'helpful' => 25,
                'cats' => ['registrasi-krs', 'layanan-fasilitas'],
            ],
            [
                'pertanyaan' => 'Bagaimana ketentuan mengambil mata kuliah lintas program studi atau lintas fakultas di UBAYA?',
                'jawaban' => "Mahasiswa UBAYA diperbolehkan mengambil mata kuliah pilihan lintas program studi maupun lintas fakultas sesuai kebijakan kurikulum dan MBKM internal:\n"
                    . "1. Pastikan mata kuliah tujuan dibuka untuk mahasiswa lintas prodi pada jadwal perwalian.\n"
                    . "2. Konsultasikan terlebih dahulu dengan Academic Advisor dan Ketua Program Studi (Kaprodi) asal agar SKS dapat diakui dalam kurikulum.\n"
                    . "3. Daftarkan mata kuliah tersebut saat periode perwalian/batal tambah atau melalui mekanisme administrasi fakultas.",
                'views' => 53,
                'helpful' => 11,
                'cats' => ['registrasi-krs', 'akademik'],
            ],
            [
                'pertanyaan' => 'Apa syarat registrasi ulang mahasiswa aktif setiap awal semester?',
                'jawaban' => "Setiap mahasiswa aktif UBAYA wajib melakukan registrasi ulang pada awal semester Gasal maupun Genap agar tetap terdaftar secara sah:\n"
                    . "1. Melunasi kewajiban keuangan (UPP) sesuai tenggat waktu di Kalender Akademik.\n"
                    . "2. Menyelesaikan kewajiban administratif atau bebas tanggungan jika ada (misalnya denda perpustakaan).\n"
                    . "3. Mengikuti proses perwalian dan mengisi KRS online melalui my.ubaya.ac.id.",
                'views' => 67,
                'helpful' => 15,
                'cats' => ['registrasi-krs', 'keuangan-spp'],
            ],
            [
                'pertanyaan' => 'Apa yang dimaksud mata kuliah prasyarat dan bagaimana aturannya saat mengambil KRS?',
                'jawaban' => "Mata kuliah prasyarat adalah mata kuliah dasar yang harus ditempuh atau diluluskan terlebih dahulu sebelum mahasiswa diizinkan mengambil mata kuliah lanjutan:\n"
                    . "1. Prasyarat Tempuh berarti mahasiswa cukup pernah mengambil mata kuliah prasyarat (tidak harus lulus, namun tetap sesuai aturan prodi).\n"
                    . "2. Prasyarat Lulus berarti mahasiswa wajib memperoleh nilai minimal lulus (misal C atau D sesuai ketentuan prodi) pada mata kuliah prasyarat.\n"
                    . "3. Sistem KRS online secara otomatis akan menolak pendaftaran mata kuliah jika prasyarat belum terpenuhi.",
                'views' => 61,
                'helpful' => 14,
                'cats' => ['registrasi-krs', 'akademik'],
            ],
            [
                'pertanyaan' => 'Berapa total beban SKS minimal untuk lulus program Sarjana (S1) di UBAYA?',
                'jawaban' => "Sesuai Pedoman Mahasiswa UBAYA dan standar nasional pendidikan tinggi:\n"
                    . "1. Program Sarjana (S1) menempuh beban studi minimal 144 SKS yang dirancang untuk diselesaikan dalam 8 semester (4 tahun).\n"
                    . "2. Program Diploma Tiga (D3) di Politeknik UBAYA menempuh minimal 108 SKS dalam masa studi normal 6 semester (3 tahun).\n"
                    . "3. Rincian mata kuliah wajib universitas, wajib fakultas, wajib prodi, dan pilihan dapat dilihat pada bab masing-masing fakultas di Buku Pedoman Mahasiswa.",
                'views' => 84,
                'helpful' => 21,
                'cats' => ['akademik', 'cuti-kelulusan'],
            ],

            // ── B. PERKULIAHAN, PRESENSI, PENILAIAN & UJIAN (12 FAQ) ────────────
            [
                'pertanyaan' => 'Bagaimana ketentuan kehadiran kuliah dan pencatatan presensi digital di UBAYA?',
                'jawaban' => "Kehadiran mahasiswa dalam setiap sesi perkuliahan dicatat secara digital melalui sistem presensi UBAYA dan dapat dipantau di my.ubaya.ac.id:\n"
                    . "1. Mahasiswa wajib hadir tepat waktu sesuai jadwal perkuliahan serta melakukan verifikasi presensi sesuai metode yang digunakan dosen.\n"
                    . "2. Persentase kehadiran minimum (umumnya minimal 75% dari total pertemuan) menjadi syarat mengikuti Ujian Akhir Semester (EAS) sesuai ketentuan fakultas.\n"
                    . "3. Ketidakhadiran karena sakit atau tugas resmi universitas harus segera dilaporkan ke bagian administrasi fakultas disertai bukti sah.",
                'views' => 118,
                'helpful' => 29,
                'cats' => ['akademik'],
            ],
            [
                'pertanyaan' => 'Bagaimana cara melakukan tinjau silang presensi jika kehadiran kuliah tidak tercatat?',
                'jawaban' => "Apabila terdapat kesalahan atau ketidaksesuaian rekam kehadiran pada portal my.ubaya.ac.id, mahasiswa dapat mengajukan tinjau silang presensi:\n"
                    . "1. Segera cek riwayat presensi di menu Akademik portal my.ubaya.ac.id setelah perkuliahan berlangsung.\n"
                    . "2. Konfirmasikan kepada dosen pengampu mata kuliah terkait kehadiran Anda pada pertemuan tersebut.\n"
                    . "3. Datangi atau hubungi bagian Tata Usaha (TU) Fakultas masing-masing sebelum batas waktu rekap presensi pra-ujian untuk proses verifikasi dan perbaikan data presensi.",
                'views' => 79,
                'helpful' => 18,
                'cats' => ['akademik', 'layanan-fasilitas'],
            ],
            [
                'pertanyaan' => 'Apa saja syarat dan prosedur pengajuan Ujian Susulan ETS dan EAS di UBAYA?',
                'jawaban' => "Ujian susulan untuk Evaluasi Tengah Semester (ETS/UTS) maupun Evaluasi Akhir Semester (EAS/UAS) hanya diberikan bagi mahasiswa dengan alasan sah sesuai Pedoman Mahasiswa:\n"
                    . "1. Sakit yang mengharuskan rawat inap atau istirahat total (dibuktikan dengan surat keterangan dokter/rumah sakit resmi).\n"
                    . "2. Mendapat musibah atau duka cita keluarga inti.\n"
                    . "3. Menjalankan tugas resmi dari Universitas Surabaya, pemerintah daerah, atau negara (disertai surat tugas resmi).\n"
                    . "4. Menjalankan ibadah haji atau kondisi khusus yang disetujui pimpinan fakultas.\n"
                    . "Pengajuan dilakukan dengan mengisi formulir ujian susulan dan melampirkan bukti resmi ke TU Fakultas sesuai tenggat waktu yang ditetapkan (umumnya maksimal 2–3 hari kerja setelah jadwal ujian).",
                'views' => 164,
                'helpful' => 41,
                'cats' => ['akademik'],
            ],
            [
                'pertanyaan' => 'Bagaimana skala nilai huruf dan bobot nilai yang berlaku di UBAYA?',
                'jawaban' => "Keberhasilan belajar mahasiswa pada setiap mata kuliah dinyatakan dalam Nilai Huruf (NH) dan bobot angka sebagai berikut:\n"
                    . "1. A = bobot 4,0 (Istimewa / Sangat Baik Sekali)\n"
                    . "2. AB = bobot 3,5 (Amat Baik)\n"
                    . "3. B = bobot 3,0 (Baik)\n"
                    . "4. BC = bobot 2,5 (Lebih dari Cukup)\n"
                    . "5. C = bobot 2,0 (Cukup)\n"
                    . "6. D = bobot 1,0 (Kurang)\n"
                    . "7. E = bobot 0,0 (Gagal / Tidak Lulus)\n"
                    . "Rentang Nilai Akhir (NA) angka untuk masing-masing nilai huruf ditetapkan berdasarkan komponen penilaian CPMK pada silabus/RPS mata kuliah.",
                'views' => 131,
                'helpful' => 33,
                'cats' => ['akademik'],
            ],
            [
                'pertanyaan' => 'Bagaimana cara menghitung IPS dan IPK di Universitas Surabaya?',
                'jawaban' => "Perhitungan Indeks Prestasi didasarkan pada bobot nilai huruf dikalikan jumlah SKS tiap mata kuliah:\n"
                    . "1. Indeks Prestasi Semester (IPS) dihitung dari jumlah (Bobot Nilai × SKS) dibagi total SKS yang diambil pada satu semester tertentu.\n"
                    . "2. Indeks Prestasi Kumulatif (IPK) dihitung dari seluruh mata kuliah yang pernah ditempuh sejak semester pertama hingga semester terakhir.\n"
                    . "3. Jika mahasiswa mengulang mata kuliah yang sama, perhitungan IPK mengacu pada aturan nilai terbaik atau nilai terakhir sesuai ketentuan kurikulum fakultas di Pedoman Mahasiswa.",
                'views' => 92,
                'helpful' => 23,
                'cats' => ['akademik'],
            ],
            [
                'pertanyaan' => 'Bagaimana aturan mengulang mata kuliah untuk memperbaiki nilai di UBAYA?',
                'jawaban' => "Mahasiswa diperbolehkan mengulang mata kuliah untuk memperbaiki nilai dengan ketentuan:\n"
                    . "1. Mata kuliah yang mendapat nilai E wajib diulang pada semester reguler atau semester antara berikutnya.\n"
                    . "2. Mata kuliah dengan nilai D atau C juga dapat diulang untuk meningkatkan IPK sesuai batas yang diizinkan fakultas.\n"
                    . "3. Pengambilan ulang mata kuliah didaftarkan kembali pada saat perwalian KRS dan tetap diperhitungkan dalam kuota beban SKS semester berjalan.",
                'views' => 86,
                'helpful' => 20,
                'cats' => ['akademik', 'registrasi-krs'],
            ],
            [
                'pertanyaan' => 'Kapan jadwal pengisian kuesioner Evaluasi Dosen oleh Mahasiswa (EDOM) dan apakah wajib?',
                'jawaban' => "Evaluasi Dosen oleh Mahasiswa (EDOM) merupakan umpan balik resmi untuk meningkatkan kualitas pembelajaran di UBAYA:\n"
                    . "1. EDOM dibuka menjelang akhir perkuliahan setiap semester (sekitar 2 minggu sebelum EAS/UAS).\n"
                    . "2. Pengisian dilakukan secara daring dan rahasia melalui portal my.ubaya.ac.id.\n"
                    . "3. Mahasiswa wajib mengisi EDOM untuk seluruh mata kuliah yang diikuti agar akses Kartu Ujian atau tampilan nilai KHS tidak terkunci.",
                'views' => 97,
                'helpful' => 24,
                'cats' => ['akademik', 'layanan-fasilitas'],
            ],
            [
                'pertanyaan' => 'Apa saja tata tertib yang wajib dipatuhi saat mengikuti ujian ETS dan EAS?',
                'jawaban' => "Selama mengikuti Evaluasi Tengah Semester (ETS) dan Evaluasi Akhir Semester (EAS), mahasiswa wajib mematuhi tata tertib ujian:\n"
                    . "1. Hadir tepat waktu di ruang ujian dengan berpakaian rapi, sopan, berkerah, dan bersepatu.\n"
                    . "2. Membawa Kartu Tanda Mahasiswa (KTM) atau kartu ujian yang sah.\n"
                    . "3. Meletakkan tas, buku, catatan, dan perangkat elektronik (HP/smartwatch) di tempat yang ditentukan pengawas kecuali untuk ujian bersifat open book.\n"
                    . "4. Dilarang keras bekerja sama, menyontek, atau menggunakan joki ujian karena akan dikenakan sanksi pelanggaran norma akademik.",
                'views' => 76,
                'helpful' => 17,
                'cats' => ['akademik', 'tata-tertib-kode-etik'],
            ],
            [
                'pertanyaan' => 'Bagaimana ketentuan evaluasi studi tahap awal (semester 1, 2, dan 3) di UBAYA?',
                'jawaban' => "UBAYA melakukan evaluasi keberhasilan studi secara berkala pada akhir setiap semester untuk memastikan mahasiswa dapat menyelesaikan studi tepat waktu:\n"
                    . "1. Evaluasi meliputi capaian jumlah SKS kumulatif minimum serta Indeks Prestasi Kumulatif (IPK/IPKm).\n"
                    . "2. Mahasiswa yang belum mencapai SKS minimal (misalnya < 9 SKS akhir semester 1, < 18 SKS akhir semester 2, atau < 27 SKS akhir semester 3) atau IPS < 2,00 wajib menjalani bimbingan akademik dengan Academic Advisor.\n"
                    . "3. Evaluasi kelanjutan studi secara tegas juga dilakukan pada akhir tahun kedua (semester 4) sesuai standar masing-masing program studi.",
                'views' => 68,
                'helpful' => 15,
                'cats' => ['akademik'],
            ],
            [
                'pertanyaan' => 'Berapa batas masa studi normal dan maksimal mahasiswa S1 di UBAYA?',
                'jawaban' => "Ketentuan lama studi mahasiswa Universitas Surabaya adalah sebagai berikut:\n"
                    . "1. Program Sarjana (S1): masa studi normal 8 semester (4 tahun) dan batas masa studi maksimal 14 semester (7 tahun).\n"
                    . "2. Program Diploma Tiga (D3): masa studi normal 6 semester (3 tahun) dan batas masa studi maksimal 10 semester (5 tahun).\n"
                    . "3. Mulai angkatan/semester Gasal 2021/2022, semester cuti studi (BSS/MSS) tetap diperhitungkan dalam batas masa studi maksimal.",
                'views' => 115,
                'helpful' => 28,
                'cats' => ['akademik', 'cuti-kelulusan'],
            ],
            [
                'pertanyaan' => 'Apa penyebab mahasiswa dapat dikenakan status Berhenti Studi Tetap (Drop Out / DO)?',
                'jawaban' => "Mahasiswa dapat dikenakan status Berhenti Studi Tetap (Drop Out / DO) apabila memenuhi salah satu kondisi berikut:\n"
                    . "1. Tidak memenuhi batas minimal perolehan SKS atau IPK pada tahap evaluasi studi yang ditetapkan universitas/fakultas.\n"
                    . "2. Melewati batas maksimal masa studi (lebih dari 14 semester untuk S1) tanpa menyelesaikan seluruh kewajiban kelulusan.\n"
                    . "3. Tidak melakukan registrasi ulang/perwalian berturut-turut tanpa status cuti resmi (mangkir).\n"
                    . "4. Melakukan pelanggaran berat terhadap Kode Etik atau Norma Akademik UBAYA.",
                'views' => 72,
                'helpful' => 16,
                'cats' => ['akademik', 'tata-tertib-kode-etik'],
            ],
            [
                'pertanyaan' => 'Bagaimana prosedur pindah program studi (mutasi internal) dan alih kredit di UBAYA?',
                'jawaban' => "Mahasiswa aktif UBAYA yang ingin berpindah program studi antar jurusan/fakultas dapat mengajukan mutasi internal:\n"
                    . "1. Mengajukan surat permohonan pindah program studi secara tertulis kepada pimpinan fakultas/universitas sebelum batas waktu perencanaan studi semester berikutnya.\n"
                    . "2. Mendapat persetujuan dari orang tua/wali, Kaprodi asal, serta Kaprodi/Dekan fakultas tujuan.\n"
                    . "3. Mata kuliah yang telah lulus sebelumnya dapat diajukan untuk alih kredit/konversi apabila materi sepadan dan memenuhi nilai minimal (umumnya minimal B sesuai ketentuan prodi tujuan, maksimal 50% total SKS).\n"
                    . "4. Mahasiswa akan memperoleh NRP baru sesuai program studi tujuan apabila permohonan disetujui.",
                'views' => 81,
                'helpful' => 19,
                'cats' => ['akademik', 'registrasi-krs'],
            ],

            // ── C. CUTI STUDI (BSS/MSS), SKRIPSI, YUDISIUM & WISUDA (11 FAQ) ────
            [
                'pertanyaan' => 'Bagaimana cara pengajuan cuti kuliah Berhenti Studi Sementara (BSS) di UBAYA?',
                'jawaban' => "Berhenti Studi Sementara (BSS) adalah cuti kuliah yang diajukan SEBELUM perkuliahan semester berjalan dimulai:\n"
                    . "1. Pastikan Anda bukan mahasiswa baru semester 1 dan telah menyelesaikan kewajiban administrasi sebelumnya.\n"
                    . "2. Ajukan permohonan BSS secara daring melalui portal my.ubaya.ac.id paling lambat sebelum perkuliahan dimulai (umumnya Jumat sebelum pekan pertama kuliah sesuai Kalender Akademik).\n"
                    . "3. Lengkapi persetujuan orang tua/wali dan berkonsultasilah dengan Academic Advisor (Dosen Wali) untuk validasi.\n"
                    . "4. Mahasiswa yang permohonan BSS-nya disetujui dibebaskan dari pembayaran UPP pada semester cuti tersebut.",
                'views' => 196,
                'helpful' => 48,
                'cats' => ['cuti-kelulusan', 'akademik'],
            ],
            [
                'pertanyaan' => 'Bagaimana cara pengajuan cuti kuliah Mundur Studi Sementara (MSS) saat semester sudah berjalan?',
                'jawaban' => "Mundur Studi Sementara (MSS) adalah pengajuan cuti studi apabila perkuliahan semester berjalan sudah dimulai:\n"
                    . "1. Pengajuan MSS dapat dilakukan mulai awal masa perkuliahan hingga batas maksimal pekan terakhir perkuliahan (Pekan XIV) sesuai Kalender Akademik.\n"
                    . "2. Isi formulir pengajuan MSS melalui my.ubaya.ac.id disertai alasan jelas dan persetujuan orang tua/wali.\n"
                    . "3. Dapatkan persetujuan dari Academic Advisor dan Pimpinan Fakultas/DAA.\n"
                    . "4. Mahasiswa yang mengambil MSS tetap berkewajiban menyelesaikan pembayaran UPP yang jatuh tempo sampai tanggal pengajuan MSS disetujui.",
                'views' => 142,
                'helpful' => 34,
                'cats' => ['cuti-kelulusan', 'akademik'],
            ],
            [
                'pertanyaan' => 'Apa perbedaan Berhenti Studi Sementara (BSS) dan Mundur Studi Sementara (MSS) di UBAYA?',
                'jawaban' => "Perbedaan utama antara BSS dan MSS terletak pada waktu pengajuan dan konsekuensi biaya UPP:\n"
                    . "1. Waktu pengajuan: BSS diajukan SEBELUM perkuliahan dimulai, sedangkan MSS diajukan SETELAH perkuliahan semester berjalan (hingga Pekan XIV).\n"
                    . "2. Biaya UPP: Mahasiswa dengan status BSS dibebaskan dari pembayaran UPP semester tersebut, sedangkan pada MSS mahasiswa tetap wajib membayar UPP hingga tanggal pengajuan disetujui.\n"
                    . "3. Keduanya sama-sama membatalkan status perkuliahan pada semester terkait dan diperhitungkan dalam kuota cuti maksimal.",
                'views' => 129,
                'helpful' => 32,
                'cats' => ['cuti-kelulusan', 'keuangan-spp'],
            ],
            [
                'pertanyaan' => 'Berapa kali maksimal mengambil cuti studi (BSS/MSS) dan apakah memotong masa studi?',
                'jawaban' => "Berdasarkan ketentuan Pedoman Mahasiswa UBAYA:\n"
                    . "1. Mahasiswa dapat mengambil cuti studi (gabungan BSS dan MSS) maksimal sebanyak 4 (empat) semester selama seluruh masa studi.\n"
                    . "2. Pengambilan cuti studi tidak diperbolehkan lebih dari 2 (dua) semester berturut-turut.\n"
                    . "3. Mulai semester Gasal 2021/2022, masa cuti BSS maupun MSS tetap diperhitungkan ke dalam batas maksimal masa studi mahasiswa (14 semester untuk S1).",
                'views' => 98,
                'helpful' => 24,
                'cats' => ['cuti-kelulusan'],
            ],
            [
                'pertanyaan' => 'Apakah mahasiswa baru semester 1 boleh mengajukan cuti kuliah BSS atau MSS?',
                'jawaban' => "Tidak. Berdasarkan Pedoman Mahasiswa Universitas Surabaya, mahasiswa baru pada semester pertama (semester 1) belum diperkenankan mengambil cuti studi baik Berhenti Studi Sementara (BSS) maupun Mundur Studi Sementara (MSS). Pengajuan cuti baru dapat dilakukan mulai semester 2 kecuali terdapat kondisi kahar/medis luar biasa dengan persetujuan khusus pimpinan universitas.",
                'views' => 77,
                'helpful' => 19,
                'cats' => ['cuti-kelulusan'],
            ],
            [
                'pertanyaan' => 'Bagaimana prosedur aktif kuliah kembali setelah selesai masa cuti studi BSS atau MSS?',
                'jawaban' => "Setelah masa cuti BSS/MSS berakhir, mahasiswa wajib melakukan proses aktif kembali agar bisa mengikuti perkuliahan semester berikutnya:\n"
                    . "1. Lakukan pembayaran UPP sesuai jadwal registrasi semester baru pada Kalender Akademik.\n"
                    . "2. Pastikan status akademik pada portal my.ubaya.ac.id telah kembali aktif (hubungi DAA atau TU Fakultas bila masih berstatus cuti).\n"
                    . "3. Lakukan konsultasi dengan Academic Advisor dan ikuti jadwal perwalian KRS online seperti mahasiswa aktif lainnya.",
                'views' => 83,
                'helpful' => 20,
                'cats' => ['cuti-kelulusan', 'registrasi-krs'],
            ],
            [
                'pertanyaan' => 'Bagaimana syarat pendaftaran Skripsi / Tugas Akhir dan unggah mandiri ke Perpustakaan UBAYA?',
                'jawaban' => "Prosedur penyelesaian Tugas Akhir / Skripsi hingga unggah mandiri di UBAYA meliputi:\n"
                    . "1. Memenuhi persyaratan SKS tempuh, IPK minimum, dan kelulusan mata kuliah prasyarat (seperti Metodologi Penelitian) sesuai panduan program studi.\n"
                    . "2. Mengambil mata kuliah Tugas Akhir/Skripsi pada KRS dan menjalani bimbingan hingga dinyatakan layak sidang.\n"
                    . "3. Setelah lulus sidang dan menyelesaikan revisi yang disahkan pembimbing serta penguji, mahasiswa wajib melakukan unggah mandiri naskah akhir ke repositori digital Perpustakaan UBAYA (digilib.ubaya.ac.id) untuk memperoleh surat Bebas Pustaka.",
                'views' => 121,
                'helpful' => 29,
                'cats' => ['cuti-kelulusan', 'akademik'],
            ],
            [
                'pertanyaan' => 'Apa saja syarat kelulusan dan pendaftaran Yudisium program Sarjana UBAYA?',
                'jawaban' => "Mahasiswa dinyatakan lulus studi melalui rapat Yudisium Fakultas apabila telah memenuhi seluruh persyaratan berikut:\n"
                    . "1. Telah menyelesaikan seluruh beban SKS wajib dan pilihan sesuai kurikulum prodi (minimal 144 SKS untuk S1).\n"
                    . "2. Mencapai IPK minimal 2,00, tidak memiliki nilai E, dan memenuhi batas maksimal nilai D sesuai ketentuan prodi.\n"
                    . "3. Lulus sidang Tugas Akhir/Skripsi beserta revisi dan telah mengunggah naskah akhir ke Perpustakaan UBAYA.\n"
                    . "4. Memenuhi syarat poin kemahasiswaan/kompetensi bahasa (TOEFL/ELPT) bila dipersyaratkan serta bebas tanggungan keuangan dan perpustakaan.",
                'views' => 147,
                'helpful' => 37,
                'cats' => ['cuti-kelulusan', 'akademik'],
            ],
            [
                'pertanyaan' => 'Bagaimana tata cara pendaftaran Wisuda Universitas Surabaya?',
                'jawaban' => "Mahasiswa yang telah dinyatakan lulus Yudisium wajib mendaftar upacara Wisuda melalui portal resmi UBAYA:\n"
                    . "1. Pastikan status kelulusan Yudisium sudah terbit dan tercatat di Direktorat Administrasi Akademik (DAA).\n"
                    . "2. Login ke portal pendaftaran wisuda UBAYA (my.ubaya.ac.id / wisuda.ubaya.ac.id) sesuai periode Gasal atau Genap.\n"
                    . "3. Verifikasi data diri untuk penulisan ijazah (nama lengkap, tempat/tanggal lahir, NIK) dan unggah pas foto resmi serta bukti Bebas Pustaka.\n"
                    . "4. Selesaikan pembayaran biaya wisuda, pilih ukuran toga, dan ikuti jadwal gladi bersih yang diumumkan panitia.",
                'views' => 178,
                'helpful' => 45,
                'cats' => ['cuti-kelulusan', 'kemahasiswaan'],
            ],
            [
                'pertanyaan' => 'Apa syarat mendapatkan predikat kelulusan Cumlaude (Dengan Pujian) di UBAYA?',
                'jawaban' => "Predikat kelulusan Dengan Pujian (Cumlaude) diberikan kepada lulusan program Sarjana (S1) yang memenuhi kriteria Pedoman Mahasiswa UBAYA:\n"
                    . "1. Mencapai Indeks Prestasi Kumulatif (IPK) akhir di atas 3,50 (untuk Summa Cum Laude mengacu batas IPK tertinggi yang ditetapkan universitas).\n"
                    . "2. Menyelesaikan masa studi tepat waktu (maksimal 8 semester / 4 tahun atau maksimal n + 1 tahun sesuai ketentuan periode kelulusan).\n"
                    . "3. Tidak pernah terkena sanksi pelanggaran norma akademik atau kode etik selama masa studi.\n"
                    . "4. Memenuhi syarat nilai minimum mata kuliah (tidak ada nilai D/E sesuai aturan fakultas).",
                'views' => 156,
                'helpful' => 39,
                'cats' => ['cuti-kelulusan', 'akademik'],
            ],
            [
                'pertanyaan' => 'Bagaimana cara pengambilan dan legalisir ijazah, transkrip nilai, serta SKPI di UBAYA?',
                'jawaban' => "Pengambilan dan legalisir dokumen kelulusan dilayani oleh Direktorat Administrasi Akademik (DAA) UBAYA:\n"
                    . "1. Ijazah asli, Transkrip Akademik, dan Surat Keterangan Pendamping Ijazah (SKPI) dapat diambil setelah wisuda dengan membawa identitas diri dan bukti bebas tanggungan.\n"
                    . "2. Untuk layanan legalisir ijazah dan transkrip (baik cetak maupun legalisir digital), ajukan permohonan melalui portal layanan alumni/DAA UBAYA.\n"
                    . "3. Unggah hasil pindai (scan) ijazah dan transkrip asli dengan jelas serta selesaikan biaya administrasi legalisir sesuai ketentuan.",
                'views' => 109,
                'helpful' => 26,
                'cats' => ['cuti-kelulusan', 'layanan-fasilitas'],
            ],

            // ── D. KEUANGAN, UPP, USP & BEASISWA (9 FAQ) ────────────────────────
            [
                'pertanyaan' => 'Apa perbedaan Uang Sumbangan Pendidikan (USP) dan Uang Penyelenggaraan Pendidikan (UPP) di UBAYA?',
                'jawaban' => "Komponen utama biaya pendidikan di Universitas Surabaya terdiri atas USP dan UPP:\n"
                    . "1. USP (Uang Sumbangan Pendidikan) adalah dana pengembangan pendidikan yang dibayarkan satu kali saat awal masuk menjadi mahasiswa baru (atau sesuai skema angsuran mahasiswa baru yang disepakati).\n"
                    . "2. UPP (Uang Penyelenggaraan Pendidikan) adalah biaya operasional pendidikan rutin yang dibayarkan setiap semester selama mahasiswa berstatus aktif.\n"
                    . "Rincian jadwal pembayaran dan nominal tagihan dapat dipantau melalui menu Keuangan di portal my.ubaya.ac.id.",
                'views' => 126,
                'helpful' => 30,
                'cats' => ['keuangan-spp'],
            ],
            [
                'pertanyaan' => 'Bagaimana tata cara dan jadwal pembayaran UPP / SPP per semester di UBAYA?',
                'jawaban' => "Pembayaran UPP setiap semester dilakukan sebelum batas waktu yang tertera pada Kalender Akademik UBAYA:\n"
                    . "1. Cek nominal tagihan dan nomor Virtual Account (VA) pribadi pada portal my.ubaya.ac.id menu Keuangan.\n"
                    . "2. Lakukan pembayaran melalui ATM, mobile banking, internet banking, atau teller bank mitra resmi UBAYA menggunakan nomor Virtual Account tersebut.\n"
                    . "3. Simpan bukti transfer dan pastikan status tagihan di my.ubaya.ac.id berubah menjadi Lunas sebelum jadwal perwalian KRS dibuka.",
                'views' => 149,
                'helpful' => 36,
                'cats' => ['keuangan-spp'],
            ],
            [
                'pertanyaan' => 'Apa konsekuensi dan denda jika terlambat membayar UPP / SPP melewati batas waktu?',
                'jawaban' => "Keterlambatan pembayaran UPP melampaui tanggal jatuh tempo pada Kalender Akademik berdampak pada:\n"
                    . "1. Akses perwalian KRS online, pencetakan kartu ujian (ETS/EAS), atau layanan akademik tertentu di my.ubaya.ac.id dapat terblokir sementara hingga pelunasan tercatat.\n"
                    . "2. Mahasiswa dapat dikenakan biaya administrasi / denda keterlambatan sesuai ketentuan Bagian Keuangan UBAYA.\n"
                    . "3. Jika mengalami kendala keuangan mendesak, segera ajukan permohonan dispensasi/angsuran sebelum tanggal jatuh tempo berakhir.",
                'views' => 134,
                'helpful' => 31,
                'cats' => ['keuangan-spp'],
            ],
            [
                'pertanyaan' => 'Apakah mahasiswa yang cuti studi (BSS atau MSS) tetap harus membayar UPP?',
                'jawaban' => "Kewajiban pembayaran UPP saat cuti studi bergantung pada jenis cuti yang diambil:\n"
                    . "1. Jika mengambil BSS (Berhenti Studi Sementara) sebelum perkuliahan dimulai dan disetujui, mahasiswa DIBEBASKAN dari pembayaran UPP pada semester tersebut.\n"
                    . "2. Jika mengambil MSS (Mundur Studi Sementara) setelah perkuliahan berjalan, mahasiswa tetap WAJIB membayar UPP hingga tanggal pengajuan MSS disetujui.",
                'views' => 91,
                'helpful' => 23,
                'cats' => ['keuangan-spp', 'cuti-kelulusan'],
            ],
            [
                'pertanyaan' => 'Bagaimana cara mengajukan dispensasi penundaan atau cicilan pembayaran UPP?',
                'jawaban' => "Mahasiswa yang mengalami kendala ekonomi dapat mengajukan permohonan angsuran atau penundaan pembayaran UPP:\n"
                    . "1. Siapkan surat permohonan dispensasi pembayaran yang ditandatangani oleh mahasiswa dan orang tua/wali beserta alasan yang jelas.\n"
                    . "2. Ajukan permohonan tersebut melalui portal layanan keuangan / Direktorat Keuangan UBAYA (atau melalui rekomendasi Fakultas/DPK) sebelum batas jatuh tempo pembayaran berakhir.\n"
                    . "3. Jika disetujui, penuhi jadwal cicilan sesuai kesepakatan agar hak akademik tetap aktif.",
                'views' => 117,
                'helpful' => 28,
                'cats' => ['keuangan-spp'],
            ],
            [
                'pertanyaan' => 'Apa saja jenis beasiswa yang tersedia bagi mahasiswa aktif UBAYA?',
                'jawaban' => "Universitas Surabaya menyediakan beragam program beasiswa bagi mahasiswa aktif dalam masa studi normal, antara lain:\n"
                    . "1. Beasiswa Prestasi Akademik (berdasarkan pencapaian IPK tinggi dan keaktifan kemahasiswaan).\n"
                    . "2. Beasiswa Kegiatan Penalaran dan Keilmuan (misalnya prestasi PKM, karya tulis ilmiah, dan kompetisi akademik).\n"
                    . "3. Beasiswa Prestasi Olahraga dan Seni (bagi mahasiswa berprestasi di tingkat regional, nasional, maupun internasional).\n"
                    . "4. Beasiswa bantuan biaya pendidikan (ekonomi) serta beasiswa kerja sama mitra eksternal dan pemerintah (seperti KIP Kuliah / mitra perusahaan).",
                'views' => 162,
                'helpful' => 40,
                'cats' => ['keuangan-spp', 'kemahasiswaan'],
            ],
            [
                'pertanyaan' => 'Bagaimana syarat dan cara mendaftar beasiswa mahasiswa aktif di DPK UBAYA?',
                'jawaban' => "Pendaftaran beasiswa internal UBAYA dibuka setiap semester melalui Direktorat Pengembangan Kemahasiswaan (DPK):\n"
                    . "1. Pantau pengumuman periode pendaftaran di situs dpk.ubaya.ac.id dan portal my.ubaya.ac.id.\n"
                    . "2. Pastikan memenuhi syarat utama: berstatus mahasiswa aktif dalam masa studi normal, memenuhi IPK minimum sesuai skema beasiswa, serta memiliki keaktifan/poin kegiatan kemahasiswaan pada semester sebelumnya.\n"
                    . "3. Lengkapi formulir pendaftaran online dan unggah dokumen pendukung (transkrip nilai, sertifikat prestasi/keaktifan, serta dokumen ekonomi bila mendaftar beasiswa bantuan).\n"
                    . "4. Ikuti tahap verifikasi berkas dan wawancara (jika dipersyaratkan).",
                'views' => 145,
                'helpful' => 35,
                'cats' => ['keuangan-spp', 'kemahasiswaan'],
            ],
            [
                'pertanyaan' => 'Bagaimana ketentuan biaya kuliah jika mahasiswa mengundurkan diri permanen dari UBAYA?',
                'jawaban' => "Mahasiswa yang bermaksud mengundurkan diri secara permanen (berhenti studi atas permintaan sendiri) wajib mengajukan surat permohonan resmi dengan persetujuan orang tua/wali melalui Fakultas dan DAA. Pengembalian biaya pendidikan (jika ada) mengikuti ketentuan waktu pengajuan dan peraturan keuangan Universitas Surabaya yang berlaku pada tahun akademik tersebut.",
                'views' => 58,
                'helpful' => 12,
                'cats' => ['keuangan-spp', 'cuti-kelulusan'],
            ],
            [
                'pertanyaan' => 'Bagaimana cara mengecek rincian tagihan dan bukti pelunasan keuangan di my.ubaya.ac.id?',
                'jawaban' => "Mahasiswa dapat memantau seluruh riwayat transaksi keuangan secara mandiri:\n"
                    . "1. Masuk ke portal my.ubaya.ac.id menggunakan akun mahasiswa.\n"
                    . "2. Pilih menu Keuangan > Tagihan & Pembayaran.\n"
                    . "3. Anda dapat melihat status lunas/belum lunas untuk USP, UPP, biaya semester antara, maupun denda, serta mencetak riwayat pembayaran untuk keperluan administrasi.",
                'views' => 75,
                'helpful' => 18,
                'cats' => ['keuangan-spp', 'layanan-fasilitas'],
            ],

            // ── E. KEMAHASISWAAN, ORMAWA, UKM, POIN & MBKM (9 FAQ) ──────────────
            [
                'pertanyaan' => 'Apa saja Organisasi Kemahasiswaan (Ormawa) yang ada di Universitas Surabaya?',
                'jawaban' => "Sesuai Pedoman Mahasiswa UBAYA, wadah pengembangan kepemimpinan, penalaran, minat, dan bakat mahasiswa dikoordinir oleh Direktorat Pengembangan Kemahasiswaan (DPK) meliputi:\n"
                    . "1. Tingkat Universitas: Majelis Perwakilan Mahasiswa (MPM), Badan Eksekutif Mahasiswa Universitas Surabaya (BEM-US), dan Unit Kegiatan Mahasiswa (UKM).\n"
                    . "2. Tingkat Fakultas & Program Studi: Dewan Perwakilan Mahasiswa Fakultas (DPMF), Badan Eksekutif Mahasiswa Fakultas (BEMF), Himpunan Mahasiswa Jurusan/Program Studi (HMJ/KSM), serta kelompok studi keilmuan.",
                'views' => 108,
                'helpful' => 27,
                'cats' => ['kemahasiswaan'],
            ],
            [
                'pertanyaan' => 'Bagaimana cara bergabung dengan Unit Kegiatan Mahasiswa (UKM) di UBAYA?',
                'jawaban' => "UBAYA memiliki beragam Unit Kegiatan Mahasiswa (UKM) di bidang olahraga, seni & budaya, penalaran, kerohanian, hingga kegiatan sosial/pecinta alam:\n"
                    . "1. Mahasiswa baru dapat mengenal seluruh UKM melalui ajang pameran UKM saat masa orientasi (MOB) atau melihat daftar resminya di dpk.ubaya.ac.id.\n"
                    . "2. Daftar langsung saat periode open recruitment UKM di awal semester Gasal maupun Genap.\n"
                    . "3. Mengikuti kegiatan UKM secara aktif akan menambah poin kemahasiswaan dan membuka peluang beasiswa prestasi olahraga/seni/penalaran.",
                'views' => 136,
                'helpful' => 34,
                'cats' => ['kemahasiswaan'],
            ],
            [
                'pertanyaan' => 'Apa itu Poin Kemahasiswaan (kegiatan ko-kurikuler dan ekstrakurikuler) di UBAYA?',
                'jawaban' => "Poin Kemahasiswaan adalah bentuk apresiasi resmi Universitas Surabaya atas keaktifan mahasiswa di luar perkuliahan kelas (kegiatan ko-kurikuler dan ekstrakurikuler):\n"
                    . "1. Poin diperoleh dari keikutsertaan sebagai peserta, panitia, pengurus Ormawa/UKM, lomba akademik/non-akademik, seminar, maupun pengabdian masyarakat.\n"
                    . "2. Akumulasi poin menjadi salah satu komponen penilaian beasiswa internal UBAYA.\n"
                    . "3. Seluruh poin tercatat dalam Transkrip Poin Non-Akademik yang memperkuat portofolio lulusan dan Surat Keterangan Pendamping Ijazah (SKPI).",
                'views' => 124,
                'helpful' => 31,
                'cats' => ['kemahasiswaan'],
            ],
            [
                'pertanyaan' => 'Bagaimana cara klaim dan input poin kegiatan kemahasiswaan di DPK UBAYA?',
                'jawaban' => "Mahasiswa dapat mengajukan pencatatan poin kemahasiswaan secara mandiri melalui layanan DPK UBAYA:\n"
                    . "1. Siapkan bukti keikutsertaan/prestasi resmi berupa e-sertifikat, piagam, atau surat tugas kegiatan.\n"
                    . "2. Akses tautan pengajuan poin DPK UBAYA (ubaya.id/inputpoin atau melalui portal dpk.ubaya.ac.id).\n"
                    . "3. Isi detail nama kegiatan, peran (peserta/panitia/juara), dan unggah bukti dokumen.\n"
                    . "4. Tunggu proses verifikasi oleh staf DPK agar poin masuk ke rekap poin mahasiswa Anda.",
                'views' => 119,
                'helpful' => 29,
                'cats' => ['kemahasiswaan', 'layanan-fasilitas'],
            ],
            [
                'pertanyaan' => 'Bagaimana cara mencetak Transkrip Poin Non-Akademik untuk kelulusan atau SKPI?',
                'jawaban' => "Untuk memperoleh Transkrip Poin Non-Akademik sebagai pendukung yudisium, beasiswa, atau portofolio karier:\n"
                    . "1. Pastikan seluruh sertifikat kegiatan sudah diinput dan terverifikasi oleh DPK UBAYA.\n"
                    . "2. Ajukan permohonan cetak Transkrip Poin melalui tautan resmi DPK (ubaya.id/transkrippoin atau portal dpk.ubaya.ac.id).\n"
                    . "3. Cek kesesuaian daftar kegiatan dan total poin, lalu unduh atau ambil dokumen yang telah disahkan DPK.",
                'views' => 87,
                'helpful' => 21,
                'cats' => ['kemahasiswaan', 'cuti-kelulusan'],
            ],
            [
                'pertanyaan' => 'Bagaimana prosedur pengajuan izin kegiatan dan dana organisasi kemahasiswaan ke DPK?',
                'jawaban' => "Pengurus Ormawa/UKM yang akan menyelenggarakan kegiatan kemahasiswaan wajib mengajukan proposal ke DPK UBAYA:\n"
                    . "1. Susun proposal kegiatan lengkap dengan rincian anggaran, jadwal, panitia, dan persetujuan pembina Ormawa/fakultas.\n"
                    . "2. Serahkan pengajuan izin kegiatan dan permohonan dana ke DPK sesuai batas waktu pengajuan sebelum hari pelaksanaan.\n"
                    . "3. Setelah kegiatan selesai, pengurus wajib menyerahkan Laporan Pertanggungjawaban (LPJ) kegiatan dan keuangan sesuai tenggat waktu DPK.",
                'views' => 56,
                'helpful' => 13,
                'cats' => ['kemahasiswaan'],
            ],
            [
                'pertanyaan' => 'Bagaimana ketentuan dan cara mengikuti program MBKM di Universitas Surabaya?',
                'jawaban' => "Mahasiswa UBAYA dapat mengikuti program Merdeka Belajar Kampus Merdeka (MBKM) baik skema flagship Kemendikbudristek maupun MBKM mandiri UBAYA:\n"
                    . "1. Skema mencakup Magang & Studi Independen Bersertifikat (MSIB), Pertukaran Mahasiswa Merdeka (PMM), Kampus Mengajar, Kewirausahaan, hingga Proyek Kemanusiaan.\n"
                    . "2. Mahasiswa umumnya minimal telah menempuh semester 5, berstatus aktif, dan memenuhi syarat IPK.\n"
                    . "3. Wajib berkonsultasi terlebih dahulu dengan Kaprodi dan Academic Advisor sebelum mendaftar agar rencana pengakuan SKS disetujui.",
                'views' => 102,
                'helpful' => 25,
                'cats' => ['kemahasiswaan', 'akademik'],
            ],
            [
                'pertanyaan' => 'Bagaimana mekanisme konversi SKS kegiatan MBKM Magang dan Studi Independen?',
                'jawaban' => "Mahasiswa yang diterima dalam program MBKM (seperti MSIB atau magang industri bersertifikat) dapat mengajukan pengakuan/konversi SKS:\n"
                    . "1. Serahkan surat penerimaan resmi (LoA) dan rencana silabus/aktivitas mitra kepada Kaprodi sebelum semester berjalan.\n"
                    . "2. Program studi akan memetakan mata kuliah yang dapat dikonversi hingga maksimal 20 SKS per semester sesuai capaian pembelajaran.\n"
                    . "3. Pada akhir program, mahasiswa wajib menyerahkan laporan akhir dan nilai evaluasi dari mentor/Dosen Pembimbing Lapangan untuk diproses menjadi nilai mata kuliah di KHS.",
                'views' => 94,
                'helpful' => 22,
                'cats' => ['akademik', 'kemahasiswaan'],
            ],
            [
                'pertanyaan' => 'Bagaimana cara mengikuti Program Kreativitas Mahasiswa (PKM) dan lomba tingkat nasional di UBAYA?',
                'jawaban' => "UBAYA aktif mendukung mahasiswa dalam kompetisi penalaran seperti PKM, PIMNAS, GEMASTIK, dan kompetisi nasional/internasional:\n"
                    . "1. Bentuk tim lintas angkatan/prodi dan tentukan dosen pendamping yang sesuai bidang lomba.\n"
                    . "2. Ikuti sosialisasi serta klinik penulisan proposal yang diselenggarakan oleh DPK UBAYA dan fakultas.\n"
                    . "3. Ajukan surat tugas dan dukungan pendanaan lomba melalui DPK sebelum keberangkatan agar prestasi tercatat di poin kemahasiswaan dan berpeluang memperoleh penghargaan universitas.",
                'views' => 64,
                'helpful' => 16,
                'cats' => ['kemahasiswaan'],
            ],

            // ── F. LAYANAN & FASILITAS KAMPUS (8 FAQ) ───────────────────────────
            [
                'pertanyaan' => 'Bagaimana cara mengurus Kartu Tanda Mahasiswa (KTM) yang hilang atau rusak di UBAYA?',
                'jawaban' => "Kartu Tanda Mahasiswa (KTM) adalah identitas resmi untuk ujian, perpustakaan, dan akses fasilitas kampus. Jika KTM hilang atau rusak:\n"
                    . "1. Untuk KTM hilang, siapkan surat keterangan kehilangan dari kepolisian (jika dipersyaratkan) atau surat pernyataan kehilangan.\n"
                    . "2. Ajukan permohonan cetak ulang KTM ke Direktorat Administrasi Akademik (DAA) UBAYA melalui layanan mahasiswa.\n"
                    . "3. Selesaikan biaya administrasi penggantian kartu dan bawa KTM rusak (bila kasus rusak) saat pengambilan kartu baru.",
                'views' => 128,
                'helpful' => 31,
                'cats' => ['layanan-fasilitas'],
            ],
            [
                'pertanyaan' => 'Bagaimana cara menggunakan akun email mahasiswa UBAYA (Gooaya sNRP@student.ubaya.ac.id)?',
                'jawaban' => "Setiap mahasiswa aktif UBAYA memperoleh akun email resmi kampus berbasis Google Workspace (Gooaya) dengan format s{NRP}@student.ubaya.ac.id:\n"
                    . "1. Login melalui mail.google.com menggunakan alamat s[9-digit-NRP]@student.ubaya.ac.id (contoh: s160421001@student.ubaya.ac.id).\n"
                    . "2. Email ini digunakan untuk seluruh notifikasi akademik resmi, akses Google Drive/Meet, akses layanan SKMS, dan komunikasi dengan dosen serta fakultas.\n"
                    . "3. Jika mengalami kendala aktivasi atau lupa sandi akun Gooaya, hubungi layanan IT Helpdesk / Direktorat Sistem Informasi (DSI) UBAYA.",
                'views' => 139,
                'helpful' => 35,
                'cats' => ['layanan-fasilitas'],
            ],
            [
                'pertanyaan' => 'Bagaimana cara mengatasi lupa password akun my.ubaya.ac.id atau ULS (Ubaya Learning Space)?',
                'jawaban' => "Akun my.ubaya.ac.id dan ULS (Ubaya Learning Space) terintegrasi dengan Single Sign-On (SSO) UBAYA:\n"
                    . "1. Gunakan fitur Lupa Kata Sandi / Reset Password pada halaman login my.ubaya.ac.id dengan verifikasi email pemulihan atau akun resmi kampus.\n"
                    . "2. Pastikan huruf besar/kecil (Caps Lock) dan format username sNRP sudah benar.\n"
                    . "3. Apabila akun terkunci atau reset mandiri gagal, hubungi layanan dukungan teknis Direktorat Sistem Informasi (DSI) UBAYA dengan membawa/melampirkan foto KTM.",
                'views' => 148,
                'helpful' => 37,
                'cats' => ['layanan-fasilitas'],
            ],
            [
                'pertanyaan' => 'Bagaimana prosedur peminjaman buku dan akses jurnal internasional di Perpustakaan UBAYA?',
                'jawaban' => "Perpustakaan UBAYA (Kampus Tenggilis dan Ngagel) menyediakan koleksi buku cetak, e-book, dan database jurnal ilmiah internasional:\n"
                    . "1. Peminjaman buku cetak dilakukan langsung di Perpustakaan UBAYA menggunakan KTM aktif sesuai kuota dan masa pinjam yang berlaku.\n"
                    . "2. Perpanjangan masa pinjam dan penelusuran katalog koleksi dapat dilakukan melalui situs resmi perpustakaan (digilib.ubaya.ac.id).\n"
                    . "3. Akses e-journal berlangganan (seperti ScienceDirect, ProQuest, IEEE, Springer, dll.) tersedia gratis melalui jaringan WiFi kampus atau akses remote menggunakan akun SSO mahasiswa UBAYA.",
                'views' => 105,
                'helpful' => 26,
                'cats' => ['layanan-fasilitas', 'akademik'],
            ],
            [
                'pertanyaan' => 'Bagaimana cara mengajukan Surat Keterangan Aktif Kuliah dan surat rekomendasi di DAA UBAYA?',
                'jawaban' => "Mahasiswa aktif yang membutuhkan Surat Keterangan Aktif Kuliah (misalnya untuk tunjangan orang tua, visa, beasiswa, atau BPJS) dapat mengajukannya secara resmi:\n"
                    . "1. Pastikan Anda berstatus mahasiswa aktif pada semester berjalan (sudah melunasi UPP dan melakukan perwalian).\n"
                    . "2. Ajukan permohonan melalui menu Layanan Surat Mahasiswa di portal my.ubaya.ac.id atau langsung ke loket Direktorat Administrasi Akademik (DAA).\n"
                    . "3. Cantumkan keperluan surat secara jelas (misal keperluan instansi/beasiswa) dan unduh atau ambil surat setelah diproses.",
                'views' => 132,
                'helpful' => 33,
                'cats' => ['layanan-fasilitas', 'akademik'],
            ],
            [
                'pertanyaan' => 'Apakah UBAYA menyediakan layanan konseling psikologi, klinik kesehatan, dan pusat karier?',
                'jawaban' => "Ya, UBAYA menyediakan fasilitas kesejahteraan dan pengembangan karier bagi seluruh mahasiswa aktif:\n"
                    . "1. Layanan konseling psikologi dan pendampingan mahasiswa tersedia melalui unit konseling/kemahasiswaan secara rahasia.\n"
                    . "2. Layanan kesehatan dasar tersedia di Klinik Pratama / Poliklinik UBAYA untuk pertolongan pertama dan konsultasi medis.\n"
                    . "3. Pusat Karier / Career Assistance Center (CAC) UBAYA membantu mahasiswa mempersiapkan CV, pelatihan wawancara kerja, info magang, dan job fair.",
                'views' => 88,
                'helpful' => 22,
                'cats' => ['layanan-fasilitas', 'kemahasiswaan'],
            ],
            [
                'pertanyaan' => 'Bagaimana cara menggunakan jaringan WiFi kampus dan fasilitas ruang belajar di UBAYA?',
                'jawaban' => "Seluruh mahasiswa aktif dapat memanfaatkan fasilitas penunjang di Kampus Tenggilis maupun Kampus Ngagel:\n"
                    . "1. Sambungkan perangkat ke jaringan WiFi resmi UBAYA dan login menggunakan akun SSO mahasiswa (sNRP).\n"
                    . "2. Ruang diskusi, ruang baca perpustakaan, laboratorium komputer, dan sarana olahraga (lapangan basket, futsal, fitness center) dapat digunakan dengan menunjukkan KTM aktif atau melakukan reservasi sesuai jadwal unit pengelola.",
                'views' => 71,
                'helpful' => 17,
                'cats' => ['layanan-fasilitas'],
            ],
            [
                'pertanyaan' => 'Di mana mahasiswa dapat mengunduh Buku Pedoman Mahasiswa UBAYA terbaru dan arsip tahun sebelumnya?',
                'jawaban' => "Buku Pedoman Mahasiswa Universitas Surabaya (yang sejak tahun akademik 2023/2024 merangkum panduan akademik dan non-akademik) dapat diunduh secara resmi:\n"
                    . "1. Kunjungi laman resmi Direktorat Administrasi Akademik di https://web.ubaya.ac.id/admik/pedomanmahasiswa/ atau tautan singkat ubaya.id/pedoman-mahasiswa.\n"
                    . "2. Pilih edisi Pedoman Mahasiswa sesuai tahun angkatan Anda (tersedia pula arsip Pedoman Akademik periode tahun sebelumnya untuk mahasiswa angkatan lama).\n"
                    . "3. Gunakan buku pedoman tersebut sebagai rujukan resmi aturan studi, kurikulum fakultas, tata tertib, dan layanan kemahasiswaan.",
                'views' => 114,
                'helpful' => 28,
                'cats' => ['layanan-fasilitas', 'akademik'],
            ],

            // ── G. TATA TERTIB, ETIKA & SANKSI AKADEMIK (5 FAQ) ─────────────────
            [
                'pertanyaan' => 'Bagaimana aturan tata tertib berpakaian dan etika perkuliahan di kampus UBAYA?',
                'jawaban' => "Berdasarkan Tata Tertib dan Kode Etik dalam Pedoman Mahasiswa UBAYA, mahasiswa wajib menjaga ketertiban dan sopan santun di lingkungan kampus:\n"
                    . "1. Berpakaian rapi, sopan, pantas (tidak menggunakan kaus oblong tidak sopan/pakaian terbuka berlebihan), dan wajib bersepatu saat mengikuti perkuliahan maupun ujian.\n"
                    . "2. Menjaga ketenangan ruang kuliah, kebersihan lingkungan kampus, serta menghormati dosen, tenaga kependidikan, dan sesama mahasiswa.\n"
                    . "3. Tidak merokok di area dilarang merokok serta mematuhi aturan parkir dan keamanan kampus.",
                'views' => 82,
                'helpful' => 19,
                'cats' => ['tata-tertib-kode-etik'],
            ],
            [
                'pertanyaan' => 'Apa yang termasuk tindakan plagiarisme dan kecurangan akademik menurut Pedoman Mahasiswa UBAYA?',
                'jawaban' => "UBAYA menjunjung tinggi integritas ilmiah dan melarang segala bentuk pelanggaran norma akademik, termasuk:\n"
                    . "1. Plagiarisme: mengambil sebagian atau seluruh karya, ide, data, atau tulisan orang lain tanpa mencantumkan sumber/sitasi yang sah.\n"
                    . "2. Kecurangan ujian: menyontek, bekerja sama saat ujian individu, membawa catatan terlarang, atau pelanggaran aturan Take Home Exam.\n"
                    . "3. Praktik perjokian (menggantikan atau digantikan orang lain dalam ujian/presensi) serta pemalsuan tanda tangan, nilai, atau dokumen akademik.",
                'views' => 95,
                'helpful' => 23,
                'cats' => ['tata-tertib-kode-etik', 'akademik'],
            ],
            [
                'pertanyaan' => 'Apa saja jenis sanksi bagi mahasiswa yang melakukan plagiarisme atau kecurangan ujian di UBAYA?',
                'jawaban' => "Sesuai peraturan disiplin dan Pedoman Mahasiswa UBAYA, pelanggaran norma akademik dan plagiarisme dikenakan sanksi bertingkat sesuai bobot pelanggaran:\n"
                    . "1. Peringatan secara lisan maupun tertulis dari dosen/pimpinan fakultas.\n"
                    . "2. Pengurangan nilai tugas atau nilai ujian pada mata kuliah terkait.\n"
                    . "3. Pembatalan nilai atau dinyatakan tidak lulus (mendapat nilai E) pada mata kuliah terkait.\n"
                    . "4. Skorsing (pencabutan hak mengikuti kegiatan akademik sementara dalam jangka waktu tertentu).\n"
                    . "5. Pemberhentian studi tetap (dikeluarkan/DO) dari Universitas Surabaya untuk pelanggaran berat atau berulang.",
                'views' => 103,
                'helpful' => 25,
                'cats' => ['tata-tertib-kode-etik', 'akademik'],
            ],
            [
                'pertanyaan' => 'Apa saja hak dan kewajiban mahasiswa Universitas Surabaya menurut Kode Etik?',
                'jawaban' => "Kode Etik Mahasiswa UBAYA mengatur keseimbangan hak dan kewajiban selama menempuh pendidikan:\n"
                    . "1. Hak mahasiswa: memperoleh pengajaran dan bimbingan akademik yang layak, memanfaatkan fasilitas kampus secara bertanggung jawab, mengikuti organisasi kemahasiswaan, serta menyampaikan aspirasi secara santun.\n"
                    . "2. Kewajiban mahasiswa: mematuhi peraturan akademik dan tata tertib kampus, menjunjung tinggi kejujuran ilmiah, menjaga nama baik almamater UBAYA, serta menyelesaikan kewajiban administrasi tepat waktu.",
                'views' => 63,
                'helpful' => 14,
                'cats' => ['tata-tertib-kode-etik'],
            ],
            [
                'pertanyaan' => 'Bagaimana prosedur pengaduan jika mengalami perundungan atau kekerasan di lingkungan kampus UBAYA?',
                'jawaban' => "Universitas Surabaya berkomitmen menjaga lingkungan kampus yang aman, inklusif, dan bebas dari perundungan maupun kekerasan seksual:\n"
                    . "1. Mahasiswa yang mengalami atau menyaksikan tindakan perundungan, diskriminasi, atau kekerasan dapat melaporkannya secara rahasia kepada Satgas PPKS UBAYA, Direktorat Pengembangan Kemahasiswaan (DPK), atau pimpinan fakultas.\n"
                    . "2. Pelapor berhak mendapatkan perlindungan kerahasiaan identitas serta pendampingan psikologis dan administratif.\n"
                    . "3. Laporan akan ditindaklanjuti sesuai prosedur penanganan resmi universitas secara objektif dan berkeadilan.",
                'views' => 78,
                'helpful' => 20,
                'cats' => ['tata-tertib-kode-etik', 'kemahasiswaan'],
            ],
        ];

        $createdCount = 0;
        $updatedCount = 0;

        foreach ($faqs as $item) {
            $catSlugs = $item['cats'];

            $faq = Faq::where('pertanyaan', $item['pertanyaan'])->first();

            if ($faq) {
                $faq->update([
                    'jawaban' => $item['jawaban'],
                    'status'  => 'published',
                ]);
                $updatedCount++;
            } else {
                $faq = Faq::create([
                    'user_id'    => $author->id,
                    'pertanyaan' => $item['pertanyaan'],
                    'jawaban'    => $item['jawaban'],
                    'status'     => 'published',
                    'views'      => $item['views'],
                    'helpful'    => $item['helpful'],
                ]);
                $createdCount++;
            }

            $catIds = [];
            foreach ($catSlugs as $slug) {
                if (isset($categories[$slug])) {
                    $catIds[] = $categories[$slug]->id;
                }
            }
            $faq->categories()->sync($catIds);
        }

        $this->command?->info("UbayaPedomanFaqSeeder selesai: {$createdCount} FAQ baru ditambahkan, {$updatedCount} FAQ diperbarui (Total paket: " . count($faqs) . " FAQ Pedoman Mahasiswa UBAYA).");
    }
}
