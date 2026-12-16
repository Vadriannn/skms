@php
    $pageContext = $pageContext ?? 'beranda';

    $contextGuides = [
        'beranda' => [
            'badge' => 'PANDUAN HALAMAN BERANDA',
            'title' => 'Cara Mencari Informasi di Portal SKMS',
            'desc'  => 'Ketik kata kunci atau kalimat pertanyaan bebas pada kolom pencarian (misal: "syarat cuti kuliah" atau "cicilan spp"). Sistem otomatis mencari FAQ paling relevan, dan Anda dapat menyaring hasil menggunakan filter kategori di sebelah kiri.',
        ],
        'detail' => [
            'badge' => 'PANDUAN HALAMAN DETAIL JAWABAN',
            'title' => 'Memahami Status Versi, Lampiran & Umpan Balik',
            'desc'  => 'Jawaban utama bertanda "Versi Terbaru (Berlaku)" adalah panduan resmi terkini. Jika pernah diperbarui, buka bagian "Riwayat Versi Jawaban Sebelumnya" untuk melihat arsip jawaban lama, unduh berkas lampiran bila tersedia, dan klik "Ya, membantu" atau "Tidak membantu" di bagian bawah.',
        ],
        'tanya' => [
            'badge' => 'PANDUAN HALAMAN TANYA STAF',
            'title' => 'Mengajukan Pertanyaan Baru ke Tim Kampus',
            'desc'  => 'Gunakan halaman ini jika jawaban tidak ditemukan di FAQ. Pastikan NRP 9 digit Anda aktif, tuliskan pertanyaan dengan jelas, lalu kirim. Staf akan meninjau dan mengirimkan balasan resmi ke email kampus Anda (s{NRP}@student.ubaya.ac.id).',
        ],
        'masuk' => [
            'badge' => 'PANDUAN IDENTIFIKASI MAHASISWA',
            'title' => 'Masuk Menggunakan 9 Digit NRP UBAYA',
            'desc'  => 'Masukkan 9 digit angka NRP tanpa spasi atau titik (contoh: 161124013). Sistem mengenali fakultas, program studi, dan angkatan secara otomatis serta menjaga sesi kiosk tetap aman.',
        ],
    ];

    $activeGuide = $contextGuides[$pageContext] ?? $contextGuides['beranda'];
@endphp

<style>
    .skms-help-fab {
        position: fixed;
        right: 26px;
        bottom: 26px;
        z-index: 9980;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #FFFFFF;
        border: 1px solid rgba(31, 20, 21, 0.08);
        color: #8B0D18;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.16), 0 2px 6px rgba(0, 0, 0, 0.08);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        padding: 0;
        transition: transform 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease, color 0.18s ease;
    }

    .skms-help-fab:hover {
        transform: translateY(-2px) scale(1.04);
        box-shadow: 0 10px 26px rgba(139, 13, 24, 0.24), 0 4px 10px rgba(0, 0, 0, 0.1);
        background: #FFFDFD;
        color: #700912;
    }

    .skms-help-fab:active {
        transform: translateY(0) scale(0.98);
    }

    @media (max-width: 640px) {
        .skms-help-fab {
            right: 18px;
            bottom: 18px;
            width: 54px;
            height: 54px;
        }
    }

    .skms-help-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(31, 20, 21, 0.52);
        backdrop-filter: blur(3px);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
    }

    .skms-help-modal-dialog {
        width: 100%;
        max-width: 680px;
        max-height: 90vh;
        background: #FFFFFF;
        border-radius: 18px;
        border: 1px solid #ECE4E5;
        box-shadow: 0 24px 48px -12px rgba(31, 20, 21, 0.28);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: skmsHelpFadeIn 0.18s ease-out;
    }

    @keyframes skmsHelpFadeIn {
        from { opacity: 0; transform: translateY(8px) scale(0.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .skms-help-modal-header {
        padding: 18px 22px;
        border-bottom: 1px solid #F3ECEC;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #FAF7F7;
    }

    .skms-help-modal-body {
        padding: 20px 22px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .skms-help-context-box {
        background: #FDF2F3;
        border: 1px solid #F1CFD3;
        border-left: 4px solid #8B0D18;
        border-radius: 12px;
        padding: 14px 16px;
    }

    .skms-help-steps-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .skms-help-step-card {
        border: 1px solid #ECE4E5;
        border-radius: 12px;
        padding: 13px 14px;
        background: #FFFFFF;
    }

    .skms-help-step-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 7px;
        background: #8B0D18;
        color: #FFFFFF;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .skms-help-modal-footer {
        padding: 14px 22px;
        border-top: 1px solid #F3ECEC;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        background: #FAF7F7;
    }

    @media (max-width: 640px) {
        .skms-help-steps-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@include('skms.partials.help_button')

<div id="skmsHelpModal"
     class="skms-help-modal-backdrop"
     role="dialog"
     aria-modal="true"
     aria-labelledby="skmsHelpModalTitle"
     onclick="handleSkmsHelpBackdrop(event)">
    <div class="skms-help-modal-dialog">
        <div class="skms-help-modal-header">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: #FDF2F3; border: 1px solid #F1CFD3; color: #8B0D18; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px;">
                    ?
                </div>
                <div>
                    <h2 id="skmsHelpModalTitle" style="margin: 0; font-size: 16.5px; font-weight: 800; color: #1F1415;">
                        Bantuan &amp; Cara Kerja Portal SKMS
                    </h2>
                    <p style="margin: 2px 0 0 0; font-size: 12px; color: #6B5B5D;">
                        Panduan singkat penggunaan Student Knowledge Management System UBAYA.
                    </p>
                </div>
            </div>
            <button type="button"
                    onclick="closeSkmsHelpModal()"
                    aria-label="Tutup panduan"
                    style="width: 32px; height: 32px; border-radius: 8px; border: 1px solid #E5DCDF; background: #FFFFFF; color: #3E2F30; font-size: 18px; line-height: 1; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;">
                &times;
            </button>
        </div>

        <div class="skms-help-modal-body">
            <!-- Panduan Kontekstual Halaman Aktif -->
            <div class="skms-help-context-box">
                <div style="font-size: 10.5px; font-weight: 800; letter-spacing: 0.6px; color: #8B0D18; text-transform: uppercase; margin-bottom: 4px;">
                    {{ $activeGuide['badge'] }}
                </div>
                <div style="font-size: 14px; font-weight: 700; color: #1F1415; margin-bottom: 4px;">
                    {{ $activeGuide['title'] }}
                </div>
                <div style="font-size: 12.8px; color: #3E2F30; line-height: 1.55;">
                    {{ $activeGuide['desc'] }}
                </div>
            </div>

            <!-- 4 Langkah Cara Kerja Sistem -->
            <div>
                <div style="font-size: 12px; font-weight: 800; color: #6B5B5D; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px;">
                    How It Works &mdash; Alur Penggunaan Portal Mahasiswa
                </div>

                <div class="skms-help-steps-grid">
                    <div class="skms-help-step-card">
                        <div class="skms-help-step-num">1</div>
                        <div style="font-size: 13.5px; font-weight: 700; color: #1F1415; margin-bottom: 4px;">Cari Informasi / FAQ</div>
                        <div style="font-size: 12.3px; color: #5C4D4F; line-height: 1.5;">
                            Ketik topik atau pertanyaan di kolom pencarian. Sistem otomatis mencocokkan makna kata kunci dan kategori yang paling sesuai.
                        </div>
                    </div>

                    <div class="skms-help-step-card">
                        <div class="skms-help-step-num">2</div>
                        <div style="font-size: 13.5px; font-weight: 700; color: #1F1415; margin-bottom: 4px;">Baca Versi Resmi Terbaru</div>
                        <div style="font-size: 12.3px; color: #5C4D4F; line-height: 1.5;">
                            Jawaban dengan label <strong>Versi Terbaru (Berlaku)</strong> merupakan ketentuan terkini. Versi jawaban sebelumnya dapat dilihat di panel riwayat versi.
                        </div>
                    </div>

                    <div class="skms-help-step-card">
                        <div class="skms-help-step-num">3</div>
                        <div style="font-size: 13.5px; font-weight: 700; color: #1F1415; margin-bottom: 4px;">Beri Umpan Balik</div>
                        <div style="font-size: 12.3px; color: #5C4D4F; line-height: 1.5;">
                            Gunakan tombol <strong>Ya, membantu</strong> atau <strong>Tidak membantu</strong> di bagian bawah jawaban agar staf dapat terus meningkatkan kualitas FAQ.
                        </div>
                    </div>

                    <div class="skms-help-step-card">
                        <div class="skms-help-step-num">4</div>
                        <div style="font-size: 13.5px; font-weight: 700; color: #1F1415; margin-bottom: 4px;">Tanya Staf dengan NRP</div>
                        <div style="font-size: 12.3px; color: #5C4D4F; line-height: 1.5;">
                            Jika topik belum tersedia, masuk dengan 9 digit NRP dan ajukan pertanyaan via <strong>Tanya Staf</strong>. Jawaban resmi akan dikirim ke email kampus Anda.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="skms-help-modal-footer">
            <div style="font-size: 12px; color: #6B5B5D;">
                Tips: Pada perangkat kiosk umum, jangan lupa klik <strong>Keluar</strong> setelah selesai.
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <button type="button"
                        onclick="closeSkmsHelpModal()"
                        style="padding: 8px 16px; border-radius: 9px; background: #8B0D18; border: none; color: #FFFFFF; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">
                    Mengerti
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function openSkmsHelpModal() {
        const modal = document.getElementById('skmsHelpModal');
        if (!modal) return;
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeSkmsHelpModal() {
        const modal = document.getElementById('skmsHelpModal');
        if (!modal) return;
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }

    function handleSkmsHelpBackdrop(event) {
        if (event.target && event.target.id === 'skmsHelpModal') {
            closeSkmsHelpModal();
        }
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeSkmsHelpModal();
        }
    });
</script>
