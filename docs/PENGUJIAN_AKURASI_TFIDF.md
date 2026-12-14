# Dokumentasi Pengujian Akurasi Matematis & Kalibrasi Threshold Algoritma TF-IDF

**Tanggal Pengujian:** 14 Dec 2026, 16:35 WIB  
**Service Diuji:** `App\Services\TfIdfService` (Sastrawi Stemmer + Stopwords Removal + TF-IDF + Cosine Similarity)  
**Ukuran Korpus FAQ Database:** 22 dokumen FAQ  
**Total Skenario Uji:** 20 kueri (5 Parafrasa, 5 Sinonim, 5 Typo, 5 Unik)  
**Rata-rata Waktu Komputasi:** 17.2 ms / kueri  

---

## 1. Formulasi Matematis Evaluasi

Setiap kueri uji dibandingkan terhadap seluruh repositori FAQ menggunakan bobot term $\text{TF-IDF}(t, d) = \text{TF}(t, d) \times \left(\ln\left(\frac{N + 1}{df(t) + 1}\right) + 1\right)$ dan kesamaan vektor $\cos(\theta) = \frac{\vec{A} \cdot \vec{B}}{\|\vec{A}\| \times \|\vec{B}\|}$. Prediksi diklasifikasikan sebagai **Duplikat** apabila $\cos(\theta) \ge \tau$ (ambang batas / *threshold* $\tau$).

- **Accuracy** $= \frac{TP + TN}{TP + TN + FP + FN}$
- **Precision** $= \frac{TP}{TP + FP}$
- **Recall (Sensitivity)** $= \frac{TP}{TP + FN}$
- **Specificity (True Negative Rate)** $= \frac{TN}{TN + FP}$
- **F1-Score** $= \frac{2 \times \text{Precision} \times \text{Recall}}{\text{Precision} + \text{Recall}}$

---

## 2. Matriks Perbandingan Akurasi Multi-Threshold

| Threshold ($\tau$) | TP | FP | TN | FN | Accuracy | Precision | Recall | Specificity | F1-Score | Catatan |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :--- |
| **30%** | 7 | 0 | 5 | 8 | 60.00% | 100.00% | 46.67% | 100.00% | **63.64%** | **Optimal (F1 Tertinggi)** |
| **40%** | 6 | 0 | 5 | 9 | 55.00% | 100.00% | 40.00% | 100.00% | **57.14%** | - |
| **50%** | 6 | 0 | 5 | 9 | 55.00% | 100.00% | 40.00% | 100.00% | **57.14%** | - |
| **60%** | 6 | 0 | 5 | 9 | 55.00% | 100.00% | 40.00% | 100.00% | **57.14%** | Threshold Aktif Sistem |
| **70%** | 5 | 0 | 5 | 10 | 50.00% | 100.00% | 33.33% | 100.00% | **50.00%** | - |
| **80%** | 3 | 0 | 5 | 12 | 40.00% | 100.00% | 20.00% | 100.00% | **33.33%** | - |

### Matriks Keberhasilan Deteksi per Kategori Variasi

| Threshold ($\tau$) | Parafrasa (Recall) | Sinonim (Recall) | Typo (Recall) | Unik (Specificity) |
| :---: | :---: | :---: | :---: | :---: |
| **30%** | 5/5 (100.0%) | 2/5 (40.0%) | 0/5 (0.0%) | 5/5 (100.0%) |
| **40%** | 5/5 (100.0%) | 1/5 (20.0%) | 0/5 (0.0%) | 5/5 (100.0%) |
| **50%** | 5/5 (100.0%) | 1/5 (20.0%) | 0/5 (0.0%) | 5/5 (100.0%) |
| **60%** | 5/5 (100.0%) | 1/5 (20.0%) | 0/5 (0.0%) | 5/5 (100.0%) |
| **70%** | 5/5 (100.0%) | 0/5 (0.0%) | 0/5 (0.0%) | 5/5 (100.0%) |
| **80%** | 3/5 (60.0%) | 0/5 (0.0%) | 0/5 (0.0%) | 5/5 (100.0%) |

---

## 3. Matriks Hasil Uji Per Kasus (20 Kueri Uji)

| ID | Kategori | Kueri Input | Ground Truth | Skor Cosine | FAQ Pembanding Terdekat | @30% | @40% | @50% | @60% | @70% | @80% | Waktu |
| :---: | :--- | :--- | :---: | :---: | :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| T01 | Parafrasa | Bagaimana tata cara pengajuan cuti kuliah? | Duplikat | **75.1%** | #1: Cara pengajuan cuti... | ✅ DUP | ✅ DUP | ✅ DUP | ✅ DUP | ✅ DUP | ❌ UNIK | 247.72 ms |
| T02 | Parafrasa | Prosedur legalisir ijazah dan transkrip nilai online | Duplikat | **94.5%** | #13: Prosedur legalisir ijazah dan transkrip... | ✅ DUP | ✅ DUP | ✅ DUP | ✅ DUP | ✅ DUP | ✅ DUP | 5.18 ms |
| T03 | Parafrasa | Batas waktu pembayaran SPP dan denda terlambat | Duplikat | **100%** | #17: Batas waktu pembayaran SPP dan denda ke... | ✅ DUP | ✅ DUP | ✅ DUP | ✅ DUP | ✅ DUP | ✅ DUP | 5.07 ms |
| T04 | Parafrasa | Cara daftar wisuda periode gasal universitas | Duplikat | **90.1%** | #16: Tata cara pendaftaran wisuda periode ga... | ✅ DUP | ✅ DUP | ✅ DUP | ✅ DUP | ✅ DUP | ✅ DUP | 4.69 ms |
| T05 | Parafrasa | Berapa maksimal SKS per semester berdasarkan IPK? | Duplikat | **73%** | #7: Berapa batas maksimal SKS per semester ... | ✅ DUP | ✅ DUP | ✅ DUP | ✅ DUP | ✅ DUP | ❌ UNIK | 5.95 ms |
| T06 | Sinonim | Alur permohonan istirahat studi sementara bagi pelajar? | Duplikat | **11.5%** | #5: Batas waktu revisi KRS, perpanjangan st... | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | 5.30 ms |
| T07 | Sinonim | Apakah tersedia skema angsuran pelunasan biaya pendidikan tiap semester? | Duplikat | **11.3%** | #10: Apakah ada mekanisme cicilan pembayaran... | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | 4.99 ms |
| T08 | Sinonim | Ketentuan menukar dosen pembimbing tugas akhir mahasiswa | Duplikat | **30.3%** | #8: Bagaimana mekanisme penggantian dosen p... | ✅ DUP | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | 5.72 ms |
| T09 | Sinonim | Persyaratan mengikuti kelulusan sarjana dan sidang yudisium? | Duplikat | **67.5%** | #2: Syarat ikut yudisium... | ✅ DUP | ✅ DUP | ✅ DUP | ✅ DUP | ❌ UNIK | ❌ UNIK | 5.70 ms |
| T10 | Sinonim | Tenggat akhir pengubahan rencana studi dan perpanjangan kuliah | Duplikat | **26.3%** | #3: KRS bisa diubah? ... | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | 4.88 ms |
| T11 | Typo | Prosdur pengjuan cti kuliiah lewat MyUbaya | Duplikat | **14.6%** | #20: Bagaimana prosedur pengajuan cuti kulia... | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | 5.30 ms |
| T12 | Typo | Batas wktu pembayarn SPP dan dnda keterlambtan | Duplikat | **22.2%** | #17: Batas waktu pembayaran SPP dan denda ke... | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | 5.04 ms |
| T13 | Typo | Meknisme ccilan uangg kulaih semster | Duplikat | **0%** | - | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | 4.92 ms |
| T14 | Typo | Tata cra pndaftaran wisda perode gasl | Duplikat | **12.8%** | #16: Tata cara pendaftaran wisuda periode ga... | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | 5.98 ms |
| T15 | Typo | Prosdur leglisir ijzah dan transkip nlai onlne | Duplikat | **0%** | - | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | ❌ UNIK | 5.45 ms |
| T16 | Unik | Jadwal operasional bus antar jemput kampus dan tarif parkir sepeda motor | Unik | **10.2%** | #14: Jadwal pengisian kuesioner evaluasi dos... | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | 4.59 ms |
| T17 | Unik | Prosedur peminjaman ruang auditorium untuk kegiatan UKM paduan suara | Unik | **10.8%** | #6: Konversi kegiatan MBKM Magang & Studi I... | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | 4.52 ms |
| T18 | Unik | Persyaratan pendaftaran program asrama mahasiswa baru dan fasilitas kantin | Unik | **18.1%** | #2: Syarat ikut yudisium... | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | 4.09 ms |
| T19 | Unik | Panduan aktivasi layanan wifi eduroam serta reset password akun SSO UBAYA | Unik | **0%** | - | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | 4.74 ms |
| T20 | Unik | Alur pelaporan kehilangan barang atau kartu tanda mahasiswa di pos satpam | Unik | **6%** | #11: Ketentuan ujian susulan bagi mahasiswa ... | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | ✅ UNIK | 4.13 ms |

---

## 4. Analisis Teknis & Kesimpulan Kalibrasi

1. **Performa Threshold Aktif (`60%` / `0.60`):**
   - Menghasilkan **Precision 100%** dan **Specificity 100%** (tidak ada *False Positive* pada pertanyaan unik), dengan **Accuracy 55%**, **Recall 40%**, dan **F1-Score 57.14%**.
   - Sangat efektif mendeteksi **parafrasa langsung** yang mempertahankan kata dasar dominan yang sama.
2. **Performa Terhadap Variasi Sinonim & Typo:**
   - Karena TF-IDF bekerja secara **leksikal (*exact token match* pasca-stemming Sastrawi)**, penggantian kata kunci dengan sinonim yang berbeda akar kata (misal: *angsuran* vs *cicilan*, *istirahat studi* vs *cuti*, *menukar* vs *ganti*) serta typo huruf pada kata kunci inti (misal: *prosdur*, *ccilan*, *ijzah*) menurunkan nilai *dot product* antar-vektor sehingga skor Cosine turun di bawah `60%`.
3. **Rekomendasi Kalibrasi & Peningkatan Lanjutan:**
   - Berdasarkan matriks evaluasi di atas, threshold dengan keseimbangan F1-Score tertinggi pada algoritma TF-IDF murni saat ini adalah **30%** (F1-Score **63.64%**, Accuracy **60%**, Specificity **100%**).
   - Untuk meningkatkan deteksi pada **sinonim** dan **typo** tanpa menurunkan *Specificity*, disarankan menambahkan tahap normalisasi sinonim akademik (kamus padanan kata seperti `angsuran → cicil`, `cuti → istirahat`) serta toleransi typo berbasis *Levenshtein / Damerau-Levenshtein* pada kosakata korpus FAQ sebelum pembobotan TF-IDF.
