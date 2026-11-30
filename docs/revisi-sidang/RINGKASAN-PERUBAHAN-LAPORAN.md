# Ringkasan Perubahan yang Harus Dilakukan pada Laporan TA

> Daftar periksa satu halaman untuk menyelaraskan naskah dengan kondisi sistem
> dan catatan penguji sidang 14 Agustus 2026. Dokumen ini **bukan isi naskah**.
> Bahan siap salin ada di `docs/revisi-sidang/docx/` (salin dari .docx, bukan
> dari .md). Naskah asli tidak disentuh.
>
> Disusun: 23 November 2026 · Angka uji diverifikasi ulang pada tanggal ini.

---

## 0. Prioritas (kerjakan berurutan)

| # | Pekerjaan | Kenapa penting |
|---|---|---|
| 1 | Ganti **7 fitur** menjadi **8 fitur berbobot 45/35/20** di seluruh naskah | Metode berubah; semua bab yang menyebut jumlah fitur jadi tidak cocok dengan sistem |
| 2 | Pindahkan **rubrik SKKM** dari BAB II ke awal BAB III | Catatan Bu Nazilah no. 4 |
| 3 | Selaraskan **Tabel 3.5 dan 3.6 (data emas)** dengan kode | Angka lama tidak bisa direproduksi oleh sistem (DF-03) |
| 4 | Perbarui **seluruh angka BAB IV, abstrak, simpulan** | Angka pra-revisi (tanpa bobot) sudah tidak berlaku |
| 5 | Sisipkan subbab **white box dan black box** | Catatan Bu Nazilah no. 8 & 9 |
| 6 | Ganti gambar diagram dengan versi baru 150 dpi | Use case, class, ERD, FC-01 sudah berubah |
| 7 | Rapikan caption, daftar gambar/tabel, tata letak cetak | Catatan Bu Nazilah no. 11, Pak Hasbu no. 2–3, Pak Tarmin no. 4 |

---

## 1. Perubahan Lintas Bab (cari-dan-ganti di seluruh naskah)

| Cari di naskah | Ganti dengan |
|---|---|
| "tujuh fitur" / "7 fitur" / "F1–F7" | "delapan fitur" / "8 fitur" / "F1–F8" |
| "kemampuan bahasa" (untuk F8) | "**kemampuan bahasa terverifikasi**" (nilai terendah = belum terverifikasi, bukan kemampuan rendah) |
| "skor TOEFL" sebagai satu-satunya sumber F8 | "skor bahasa berbasis level CEFR" (TOEFL ITP/iBT, IELTS, TOEIC, TOEP, ACEPT) |
| k dipilih berdasarkan "Silhouette tertinggi" | k dipilih dengan **Elbow (titik siku WCSS)**; Silhouette dan DBI menjadi **metrik evaluasi** |
| Konsistensi IPK sebagai "indeks, makin tinggi makin baik" | Konsistensi = **simpangan baku populasi IPK, makin kecil makin stabil** |
| Bobot fitur "setara"/tanpa bobot | Pembobotan blok: akademik 0,45 · non-akademik 0,35 · bahasa 0,20 (Panduan Mawapres BPTI) |
| Jumlah aktor lama | Enam peran pengguna (sesuai use case diagram baru) |
| Jumlah uji "174 uji" (159 + 15) | **213 uji aplikasi (2.555 asersi) + 38 uji algoritma = 251 uji, seluruhnya lulus** |

---

## 2. BAB II — Landasan Teori

| Bagian | Tindakan | Bahan |
|---|---|---|
| Teori UML | **Tambah** subbab UML 2.5.1 (OMG, 2017): definisi, klasifikasi diagram, use case, activity, sequence, class, ERD. Tegaskan OMG = standar notasi, Pressman = rujukan rekayasa perangkat lunak | `docx/BAB-II-Landasan-Teori-UML.docx` |
| Rubrik SKKM (Tabel 5–7 lama) | **Hapus dari BAB II** — dipindah ke BAB III | — |
| Teori pembobotan / weighted K-Means | Pastikan ada dasar teori singkat (rumus jarak Euclidean berbobot) bila belum ada | `docx/BAB-III-Dasar-Penilaian-dan-Fitur.docx` §3.x.5 |
| Daftar pustaka | Tambah rujukan baru dari berkas 01 & 02 (OMG UML 2.5.1, Panduan Mawapres BPTI, CEFR) | lihat bagian "Daftar Rujukan Baru" di berkas tsb. |

---

## 3. BAB III — Perancangan

| Bagian | Tindakan | Bahan |
|---|---|---|
| **Subbab pertama BAB III** | **Sisipkan** "Dasar Penetapan Indikator Penilaian": 8 fitur, rubrik F5–F7 + aturan plafon, konversi CEFR (F8), pembobotan 45/35/20, kedudukan terhadap larangan SAW/WP | `docx/BAB-III-Dasar-Penilaian-dan-Fitur.docx` |
| Rangkuman model | **Tambah** Gambar rangkuman model + deskripsi cara membaca & hasil yang diharapkan | `docx/BAB-III-Rangkuman-Model-dan-Flowchart.docx`, gambar `docs/gambar/Model-Ringkas-SIMAFTUNSUR.png` |
| Use case diagram | **Ganti gambar**; sekarang ada Dashboard, Ekspor Data Mahasiswa, Sertifikat Bahasa, Mengelola Kategori Klaster. Tampilkan dua tingkat: sistem & modul fokus | `UC-SIMAFTUNSUR.png`, `UC-Klasterisasi.png` |
| Class diagram | **Ganti gambar**; atribut = kolom nyata; tambah kelas SertifikatBahasa, Program, ProgramSyarat, Peran, IzinPeran, KlasterisasiKategori | `Class-Fokus.png` (BAB III), `Class-Pendukung.png` (lampiran) |
| Penelusuran use case → kelas | **Tambah** tabel penelusuran 30 use case terhadap 28 kelas (jawaban "use case sedikit, class banyak") | `docx/BAB-III-Penelusuran-Use-Case-dan-Kelas.docx` |
| ERD | **Ganti gambar**; tambah entitas `sertifikat_bahasa`, kolom NIK/alamat/telepon/telepon orang tua di `mahasiswa`, kolom jejak bobot (`pembobotan`, `bobot_fitur`, `bobot_blok`) di `klasterisasi_eksekusi`. Pastikan PK/FK terlihat | `ERD-Lengkap.png` + ERD per modul di lampiran |
| Flowchart K-Means | **Ganti FC-01** (ada langkah pembobotan; pemilihan k = Elbow) + tambah penjelasan alur | `FC-01` s.d. `FC-06` di `docs/gambar/` |
| **Tabel 3.5 & 3.6 lama (data emas 9 mahasiswa)** | **Hitung ulang mengikuti kode**: konsistensi = simpangan baku populasi; μ/σ dengan ddof=0; partisi benar = {M1–M3}, {M4–M6}, {M7–M9}. Tambah kalimat: *"Tabel ini memperagakan tahap penskalaan saja; pembobotan diterapkan setelah tahap tersebut."* | angka acuan: `tests/fixtures/golden_bab3.json` |
| Contoh pemilihan k pada data emas | Tulis: Silhouette memuncak di k=2, Elbow memilih k=3 (jumlah grup sebenarnya) → alasan Elbow dipakai | `docs/pengujian/defects.md` (DF-02, DF-03) |
| Metodologi | ⚠️ **Belum diputuskan**: dosen (1 Juli) meminta CRISP-DM saja, naskah ber-ACC memakai Waterfall + CRISP-DM komplementer. Konfirmasi ke pembimbing sebelum mengubah | — |

---

## 4. BAB IV — Implementasi, Pengujian, dan Hasil

### 4a. Implementasi (fitur baru yang perlu disebut + tangkapan layar)

- Field NIK (16 digit, unik, boleh kosong), alamat, telepon, telepon orang tua.
- Ekspor data mahasiswa ke **CSV dan PDF** mengikuti filter aktif.
- Modul **Sertifikat Bahasa** dengan konversi CEFR otomatis (TOEP/ACEPT diisi manual).
- Halaman detail mahasiswa menampilkan skor F5–F8 dan sertifikat yang dipakai.
- Panel klasterisasi menampilkan bobot blok yang dipakai tiap eksekusi.

### 4b. Pengujian — salin dari `docx/BAB-IV-Pengujian-White-Box-dan-Black-Box.docx`

| Hal | Isi terbaru (diverifikasi 23 Nov 2026) |
|---|---|
| Black box | Tambah kasus BB-a s.d. BB-m (NIK, ekspor, sertifikat bahasa) |
| Jumlah uji aplikasi | **213 uji, 2.555 asersi, lulus semua** (di berkas 04 masih tertulis 201 / 2.528 → **ganti**) |
| Jumlah uji algoritma | **38 uji pytest, lulus semua** (di berkas 04 masih tertulis 34 → **ganti**) |
| White box | Basis path pada `train_kmeans()`, `pilih_k_optimal()`, `_knee_elbow()`; temuan cacat WB-PILIHK-4 |
| Cakupan kode Python | **Total 91%**; `train.py` 100%, `evaluate.py` 100%, `interpret.py` 98%, `orchestrator.py` 93%, `pelabelan.py` 93%, `preprocess.py` 87%, `validasi.py` 85%, `feature_engineering.py` 82% (tabel di berkas 04 masih 89% tanpa `orchestrator.py` → **ganti**) |
| Log defect | DF-01 (rubrik/plafon), DF-02 (Silhouette → Elbow), DF-03 (data emas) | 

### 4c. Hasil Klasterisasi — salin dari `docx/BAB-IV-Hasil-Klasterisasi.docx`

**Seluruh angka hasil lama dibuang.** Angka eksekusi 8 fitur berbobot saat ini:

| Metrik | Nilai |
|---|---|
| Jumlah data | 957 mahasiswa |
| k terpilih (Elbow) | 5 |
| Silhouette | 0,292 |
| Davies-Bouldin | 1,200 |
| Stabilitas bootstrap-Jaccard | 0,955 |
| Mahasiswa tanpa sertifikat bahasa | 566 (59,1%) |

> ⚠️ **Angka di atas berasal dari data SIMULASI seeder**, bukan IPK/SKKM riil dari
> WD III. Jika naskah harus dicetak sebelum data riil masuk, **wajib** diberi
> keterangan bahwa datanya simulasi dan tidak dijadikan bukti kualitas klaster.

Yang perlu ada di naskah: tabel per-k (WCSS/Silhouette/DBI), grafik Elbow, grafik
Silhouette, tabel centroid 5 klaster, tabel label klaster, sebaran PCA, uji
Kruskal-Wallis, catatan kritis (F8 = verifikasi, Silhouette tertinggi di k=2),
dan analisis sensitivitas fitur bahasa.

---

## 5. BAB V — Simpulan dan Saran

- Simpulan: sesuaikan angka dengan BAB IV terbaru (8 fitur, k, Silhouette, DBI).
- Simpulan: sebut pembobotan 45/35/20 dan Elbow sebagai penentu k.
- Saran: tambah — perluasan cakupan sertifikat bahasa agar F8 mengukur kemampuan, bukan sekadar kepemilikan; tabel konversi CEFR resmi TOEP & ACEPT; Random Forest bila kelak tersedia data label status akhir.

---

## 6. Bagian Awal dan Akhir Naskah

| Bagian | Tindakan | Bahan |
|---|---|---|
| Abstrak ID + EN | Ganti dengan draf baru; isi placeholder `[JUMLAH]` `[K]` `[SIL]` `[DBI]` | `docx/Abstrak-Indonesia-dan-Inggris.docx` |
| Daftar Isi / Gambar / Tabel | Perbarui otomatis (bukan diketik) setelah semua subbab baru masuk | `docx/Daftar-Tabel-Gambar-dan-Tata-Tulis.docx` |
| Caption | Gambar: caption **di bawah**; tabel: caption **di atas**; tanpa titik di akhir; wajib dirujuk di teks; cantumkan sumber | idem |
| Tata letak cetak | Satu baris kosong sebelum/sesudah gambar & tabel; *Keep with next* pada caption; gambar diperbesar selebar area teks; diagram tinggi satu halaman penuh | idem §4 & §4a |
| Daftar pustaka | Masukkan rujukan baru; buang entri ganda Mendeley (sufiks a/b); semua ≥ 2015 kecuali standar normatif | — |
| Lampiran | Class diagram pendukung, ERD per modul, rincian white box (`docs/pengujian/white-box-kmeans.md`) | — |

---

## 7. Daftar Periksa Akhir Sebelum Cetak

- [ ] Tidak ada lagi kata "tujuh fitur" / "F1–F7"
- [ ] Rubrik SKKM hanya muncul sekali (di BAB III)
- [ ] Tabel data emas BAB III cocok dengan `tests/fixtures/golden_bab3.json`
- [ ] Angka abstrak = angka BAB IV = angka simpulan
- [ ] Jumlah uji tertulis 213 + 38, cakupan 91%
- [ ] Keterangan "data simulasi" ada bila angka belum dari data riil
- [ ] Semua gambar diganti versi 150 dpi dari `docs/gambar/`
- [ ] Semua gambar & tabel bernomor urut dan dirujuk di teks
- [ ] Daftar Isi, Gambar, Tabel diperbarui otomatis

---

## 8. Masih Menunggu Pihak Lain / Keputusan Sendiri

1. Data IPK dan SKKM **riil** dari WD III → jalankan ulang klasterisasi → ganti seluruh angka BAB IV, abstrak, simpulan.
2. Tambah nama kategori di menu **Kategori Klaster** bila k riil > jumlah nama di katalog.
3. Keputusan metodologi Waterfall vs CRISP-DM (lihat BAB III).
4. Memberi tahu Pembimbing 1 soal perubahan metode (pembobotan + fitur bahasa).
5. Kebijakan HKI kampus sebelum mengisi pemegang hak (`docx/Draf-Deskripsi-Ciptaan-HKI.docx`).
6. Tabel konversi CEFR resmi TOEP (PLTI) dan ACEPT (UGM).
