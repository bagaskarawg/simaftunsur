# Draf Deskripsi Ciptaan — Pendaftaran Hak Cipta Program Komputer

> **Menjawab catatan Pak Tarmin no. 1:** "Perancangan basis data, pemrograman,
> di-HAKI-kan semua."
>
> **Kedudukan berkas ini:** draf isi dokumen pendaftaran hak cipta ke Direktorat
> Jenderal Kekayaan Intelektual (DJKI). Pendaftaran hak cipta program komputer
> lazimnya melampirkan (1) surat pernyataan kepemilikan, (2) surat pengalihan
> hak bila pencipta bukan pemegang hak, dan (3) **deskripsi ciptaan** beserta
> contoh kode sumber. Berkas ini menyiapkan butir ketiga.
>
> **Perlu dipastikan sendiri ke pengelola HKI kampus:** kebijakan kepemilikan
> (atas nama pribadi, atau bersama universitas), format lampiran kode sumber
> yang diminta, serta besaran biaya dan skema keringanan bagi civitas akademika.

---

## A. Identitas Ciptaan

| Butir | Isi |
|---|---|
| Judul ciptaan | Sistem Informasi Kemahasiswaan untuk Klasterisasi Profil Mahasiswa Menggunakan Algoritma K-Means (SIMAFTUNSUR) |
| Jenis ciptaan | Program Komputer |
| Sub-jenis | Aplikasi berbasis web |
| Tanggal pertama kali diumumkan | *(isi tanggal rilis/demonstrasi pertama)* |
| Tempat pertama kali diumumkan | Cianjur, Jawa Barat, Indonesia |
| Pencipta | Bagaskara Wisnu Gunawan |
| Pemegang hak cipta | *(pribadi atau Universitas Suryakancana — sesuaikan kebijakan)* |

---

## B. Uraian Singkat Ciptaan

SIMAFTUNSUR adalah program komputer berbasis web yang mengelola data
kemahasiswaan sekaligus melakukan pengelompokan (klasterisasi) profil mahasiswa
secara otomatis memakai algoritma K-Means. Program ini menjawab persoalan data
kemahasiswaan yang tersebar pada berkas terpisah dan penyusunan profil mahasiswa
yang selama ini dilakukan secara manual berdasarkan asumsi.

Kebaruan yang diklaim pada ciptaan ini terletak pada **rancangan pipa pengolahan
data yang mengubah beragam bukti kegiatan kemahasiswaan menjadi fitur numerik
yang sebanding**, meliputi:

1. **Perumusan skor non-akademik berbasis rubrik dengan aturan plafon
   akumulasi**, yaitu pembatasan tiga item ber-poin tertinggi per kelompok per
   tahun kalender, sehingga skor mencerminkan kualitas capaian dan bukan semata
   banyaknya kegiatan yang diikuti.
2. **Mekanisme penyetaraan sertifikat bahasa lintas jenis tes** melalui level
   Common European Framework of Reference for Languages, disertai perhitungan
   posisi relatif skor di dalam band sehingga menghasilkan nilai kontinu, bukan
   nilai ordinal yang bertumpuk.
3. **Pembobotan blok fitur berbasis akar bobot** pada ruang jarak Euclidean,
   sehingga proporsi sumbangan tiap blok terhadap jarak antar-objek tepat sesuai
   proporsi yang ditetapkan.
4. **Perekaman jejak audit klasterisasi**, yaitu penyimpanan seluruh unsur yang
   memengaruhi hasil (daftar fitur, bobot, skema penskalaan, *random state*,
   versi pustaka, nilai fitur per objek, dan jarak ke centroid) sehingga
   penempatan tiap objek pada suatu klaster dapat ditelusuri kembali.

---

## C. Arsitektur dan Lingkungan Pengembangan

| Komponen | Teknologi |
|---|---|
| Kerangka kerja aplikasi | Laravel (PHP) |
| Antarmuka reaktif | Livewire |
| Gaya antarmuka | Tailwind CSS |
| Basis data | MySQL |
| Layanan pemodelan | Python dengan pustaka scikit-learn, NumPy, dan pandas |
| Antarmuka layanan | REST API (FastAPI) |
| Pengujian | Pest/PHPUnit (aplikasi) dan pytest (layanan pemodelan) |

Program terdiri atas dua bagian yang berjalan sebagai layanan terpisah dan
berkomunikasi melalui REST API: bagian sistem informasi yang menangani
antarmuka, otorisasi berbasis peran, dan penyimpanan data; serta bagian layanan
pemodelan yang menangani pra-pemrosesan, rekayasa fitur, pelatihan model, dan
evaluasi klaster.

---

## D. Rancangan Basis Data

Basis data terdiri atas kelompok tabel berikut. Rancangan lengkap beserta tipe
data, kunci utama, kunci tamu, dan kardinalitas relasi disajikan pada Entity
Relationship Diagram yang dilampirkan.

| Kelompok | Tabel |
|---|---|
| Data inti | `program_studi`, `mahasiswa`, `nilai_ipk_semester` |
| Penilaian non-akademik | `prestasi`, `kegiatan_kemahasiswaan`, `pengabdian_hibah` |
| Kemampuan bahasa | `sertifikat_bahasa` |
| Klasterisasi | `klasterisasi_eksekusi`, `klasterisasi_klaster`, `klasterisasi_anggota`, `klasterisasi_kategori` |
| Penyaringan kandidat | `program`, `program_syarat` |
| Modul pendukung | `beasiswa_kategori`, `beasiswa_penerima`, `kkn_lokasi`, `kkn_dpl`, `kkn_kelompok`, `kkn_peserta`, `tracer_study`, `kegiatan_promosi`, `sekolah` |
| Sistem | `pengguna`, `peran`, `izin_peran`, `log_aktivitas`, `pengaturan` |

Ciri rancangan yang perlu dicatat pada deskripsi ciptaan:

1. **Penamaan tabel dan kolom sepenuhnya berbahasa Indonesia** dengan gaya
   *snake_case*, sehingga struktur basis data dapat dibaca langsung oleh
   pengelola non-teknis.
2. **Tabel klasterisasi dirancang bersifat historis**, yakni setiap eksekusi
   tersimpan sebagai baris tersendiri beserta seluruh parameternya, bukan
   menimpa hasil sebelumnya.
3. **Nilai fitur dibekukan pada tabel anggota klaster** sehingga hasil lama tetap
   dapat ditafsirkan meskipun data sumbernya berubah kemudian.
4. **Hasil konversi level CEFR disimpan**, bukan dihitung ulang saat pembacaan,
   agar tetap dapat diaudit apabila tabel konversi kelak direvisi.

---

## E. Modul Program

| Modul | Fungsi pokok |
|---|---|
| Autentikasi dan otorisasi | Masuk, keluar, atur ulang kata sandi, kendali akses berbasis peran |
| Data mahasiswa | Kelola data, impor massal berkas Excel/CSV, ekspor CSV dan PDF |
| Nilai IPK per semester | Kelola dan impor massal riwayat IPK |
| Penilaian non-akademik | Kelola prestasi, kegiatan dan organisasi, serta pengabdian dan hibah, beserta perhitungan poin berbasis rubrik |
| Sertifikat bahasa | Kelola sertifikat dan konversi otomatis ke level CEFR |
| Klasterisasi | Jalankan proses, tampilkan dasbor hasil, tampilkan rincian tiap klaster |
| Kategori klaster | Kelola katalog label dan rekomendasi pembinaan |
| Penyaringan kandidat | Kelola program dan syaratnya, saring kandidat berbasis pemenuhan syarat wajib |
| Laporan | Rekapitulasi kemahasiswaan dan ekspor CSV/PDF |
| Modul pendukung | Beasiswa, KKN, tracer study, promosi/PMB |
| Administrasi sistem | Kelola pengguna dan peran, pengaturan, log aktivitas, cadangan data |

---

## F. Algoritma Inti

Pipa pengolahan pada layanan pemodelan terdiri atas enam tahap berurutan:

1. **Pra-pemrosesan** — validasi struktur, penanganan nilai kosong, pembatasan
   pencilan pada rentang nilai yang sah, dan imputasi skor bahasa disertai
   penandanya.
2. **Rekayasa fitur** — pemilihan atribut, pengodean atribut kategorikal,
   penyeragaman skala, dan penerapan bobot blok.
3. **Penentuan jumlah klaster** — pendeteksian titik siku kurva jumlah kuadrat
   dalam klaster dengan metode jarak-ke-garis.
4. **Pelatihan model** — K-Means dengan inisialisasi k-means++, sepuluh kali
   inisialisasi ulang, dan *random state* tetap demi keterulangan hasil.
5. **Evaluasi** — Silhouette Coefficient, Davies-Bouldin Index, dan jumlah
   kuadrat dalam klaster, dilengkapi uji stabilitas bootstrap-Jaccard serta uji
   beda Kruskal-Wallis.
6. **Interpretasi** — pembacaan karakteristik centroid, pemberian label
   deskriptif berbasis aturan yang transparan, dan proyeksi dua dimensi untuk
   visualisasi.

---

## G. Catatan Kepemilikan dan Komponen Pihak Ketiga

Program ini dibangun di atas kerangka kerja dan pustaka sumber terbuka (Laravel,
Livewire, Tailwind CSS, scikit-learn, NumPy, pandas, FastAPI) yang masing-masing
tunduk pada lisensinya sendiri. **Hak cipta yang dimohonkan hanya mencakup kode
sumber, rancangan basis data, rancangan antarmuka, dan rumusan algoritma
pengolahan yang disusun sendiri oleh pencipta**, bukan pustaka pihak ketiga yang
dipakai. Penegasan ini perlu dicantumkan agar permohonan tidak dianggap mengklaim
karya pihak lain.

---

## H. Berkas yang Perlu Disiapkan

| Berkas | Keterangan |
|---|---|
| Deskripsi ciptaan | Naskah ini setelah dirapikan sesuai format DJKI |
| Contoh kode sumber | Umumnya diminta beberapa puluh halaman pertama dan terakhir; siapkan berkas PDF |
| Diagram pendukung | ERD dan diagram arsitektur dari folder `docs/gambar/` |
| Tangkapan layar antarmuka | Halaman masuk, dasbor, data mahasiswa, dan dasbor klasterisasi |
| Surat pernyataan | Format resmi DJKI |
| Surat pengalihan hak | Bila pemegang hak adalah universitas |
