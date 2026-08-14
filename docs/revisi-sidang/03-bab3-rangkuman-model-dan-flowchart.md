# Revisi BAB III — Rangkuman Model Sistem dan Flowchart K-Means

> **Menjawab catatan Bu Nazilah no. 1 dan no. 2:**
> - "Gambarkan rangkuman dari satu model, buatkan deskripsi, masukkan ke laporan
>   dengan deskripsi. Kasih arahan: gambar seperti apa, hasil seperti apa."
> - "Flowchart alur K-Means bekerja."
>
> **Gambar:** `docs/gambar/Model-Ringkas-SIMAFTUNSUR.png` (rangkuman model) dan
> `docs/gambar/FC-01-Utama-Klasterisasi.png` beserta FC-02 s.d. FC-06 (flowchart).
>
> **Cara pakai:** tempatkan subbab ini pada BAB III setelah subbab dasar
> penilaian, sebagai pembuka sebelum diagram-diagram UML yang lebih rinci.

---

## 3.x Rangkuman Model Sistem

### Gambar 3.x — Rangkuman Model SIMAFTUNSUR

*(Sisipkan `Model-Ringkas-SIMAFTUNSUR.png`, lebar penuh halaman, orientasi
potret. Caption diletakkan **di bawah** gambar.)*

**Caption:** Gambar 3.x Rangkuman model SIMAFTUNSUR — dari sumber data hingga
pemanfaatan hasil klasterisasi.

### 3.x.1 Cara Membaca Gambar

Gambar tersebut merangkum keseluruhan model penelitian dalam satu tampilan.
Alurnya dibaca dari atas ke bawah melalui enam tahap yang saling berurutan.
Setiap tahap adalah masukan bagi tahap berikutnya, sehingga tidak ada langkah
yang dapat dilompati.

**Tahap 1 — Sumber Data.** Sistem menghimpun lima jenis data kemahasiswaan:
riwayat IPK per semester, prestasi/kejuaraan, kegiatan dan organisasi,
pengabdian dan hibah, serta sertifikat bahasa. Seluruhnya merupakan data yang
memang tersedia atau dapat dihimpun di lingkungan Fakultas Teknik Universitas
Suryakancana. Perlu ditegaskan bahwa SIMAFTUNSUR adalah sistem informasi
kemahasiswaan, **bukan** sistem akademik, sehingga data kehadiran perkuliahan
dan nilai per mata kuliah berada di luar cakupan.

**Tahap 2 — Pembentukan Fitur.** Data mentah diubah menjadi delapan fitur
numerik yang dikelompokkan ke dalam tiga blok. Blok akademik (F1–F4) diturunkan
dari riwayat IPK; blok non-akademik (F5–F7) dihitung dari rubrik poin SKKM; dan
blok bahasa (F8) diperoleh melalui konversi sertifikat ke level CEFR. Rincian
pembentukan tiap fitur diuraikan pada subbab dasar penilaian.

**Tahap 3 — Praproses dan Pembobotan.** Data dibersihkan terlebih dahulu
(penanganan nilai kosong, pembatasan pencilan, dan imputasi skor bahasa bagi
mahasiswa tanpa sertifikat), lalu diseragamkan skalanya memakai StandardScaler.
Setelah skala seragam barulah bobot blok diterapkan dengan mengalikan tiap kolom
dengan akar bobotnya.

**Tahap 4 — Klasterisasi K-Means.** Jumlah klaster ditentukan otomatis melalui
titik siku kurva WCSS (Elbow Method), model dilatih dengan inisialisasi
k-means++ dan *random state* tetap agar hasilnya dapat diproduksi ulang, lalu
kualitas klaster dievaluasi dengan metrik internal. Uji stabilitas
bootstrap-Jaccard dan uji beda Kruskal-Wallis dijalankan sebagai validasi
pelengkap.

**Tahap 5 — Keluaran.** Sistem menghasilkan pengelompokan mahasiswa beserta
centroid dan label deskriptif tiap klaster, proyeksi PCA dua dimensi untuk
visualisasi, serta jejak audit berupa nilai fitur dan jarak tiap mahasiswa ke
centroid klasternya.

**Tahap 6 — Pemanfaatan.** Hasil dipakai pada dashboard profil mahasiswa untuk
Wakil Dekan III, modul penyaringan kandidat program berbasis pemenuhan syarat
wajib, serta laporan kemahasiswaan.

### 3.x.2 Hasil yang Diharapkan dari Model Ini

Model ini dirancang untuk menghasilkan **kelompok-kelompok profil mahasiswa**
yang anggotanya memiliki karakteristik serupa pada delapan fitur tersebut.
Setiap kelompok kemudian dapat dibaca karakternya melalui centroid — misalnya
kelompok dengan capaian akademik tinggi namun aktivitas non-akademik rendah,
atau sebaliknya. Pembacaan semacam ini menjadi dasar perumusan strategi
pembinaan yang berbeda untuk tiap kelompok.

Perlu dinyatakan dengan jelas apa yang **tidak** dihasilkan model ini:

1. **Bukan peringkat mahasiswa.** Tidak ada nilai tunggal yang mengurutkan
   mahasiswa dari terbaik ke terburuk. Klaster bersifat setara, bukan berjenjang
   secara mutlak.
2. **Bukan prediksi.** Karena label status akhir mahasiswa (lulus tepat waktu,
   terlambat, atau *drop out*) tidak tersedia, model tidak dapat dan tidak
   dimaksudkan untuk memprediksi apa pun. Ini pula alasan pemilihan metode
   *unsupervised*.
3. **Bukan keputusan otomatis.** Hasil klasterisasi berkedudukan sebagai alat
   bantu pengambilan keputusan; keputusan pembinaan tetap berada pada pimpinan
   fakultas.

### 3.x.3 Keterlacakan Hasil

Setiap eksekusi klasterisasi menyimpan seluruh unsur yang memengaruhi hasilnya:
daftar fitur yang dipakai, skema penskalaan, bobot tiap fitur dan tiap blok,
nilai *random state*, versi pustaka algoritma, kriteria penyaringan data, serta
nilai fitur dan jarak ke centroid untuk tiap mahasiswa. Dengan tersimpannya
seluruh unsur tersebut, penempatan seorang mahasiswa pada suatu klaster dapat
ditelusuri dan dipertanggungjawabkan, sekalipun data IPK atau kebijakan bobot
berubah di kemudian hari.

---

## 3.y Flowchart Alur Kerja K-Means

Alur kerja algoritma disajikan dalam enam diagram alir yang saling merujuk,
memakai notasi flowchart baku ISO 5807:1985 (terminal berbentuk oval, proses
berbentuk persegi panjang, keputusan berbentuk belah ketupat, dan masukan/
keluaran berbentuk jajar genjang).

| Gambar | Berkas | Isi |
|---|---|---|
| 3.y-1 | `FC-01-Utama-Klasterisasi.png` | Alur utama ujung-ke-ujung |
| 3.y-2 | `FC-02-KMeans-Euclidean.png` | Rincian iterasi K-Means & jarak Euclidean |
| 3.y-3 | `FC-03-Elbow.png` | Perhitungan WCSS untuk Elbow Method |
| 3.y-4 | `FC-04-Silhouette.png` | Perhitungan Silhouette Coefficient |
| 3.y-5 | `FC-05-Davies-Bouldin.png` | Perhitungan Davies-Bouldin Index |
| 3.y-6 | `FC-06-Validasi-Klaster.png` | Bootstrap-Jaccard & Kruskal-Wallis |

Pemecahan menjadi beberapa diagram dilakukan agar tiap perhitungan dapat
ditampilkan lengkap dengan rumusnya tanpa membuat satu diagram menjadi terlalu
padat untuk dicetak.

### 3.y.1 Penjelasan Alur Utama (Gambar 3.y-1)

**Langkah 1 — Masukan.** Sistem mengambil data mahasiswa yang memenuhi kriteria
kelayakan, yaitu berstatus aktif dan memiliki sekurang-kurangnya tiga catatan
IPK. Kriteria ini selaras dengan Batasan Masalah yang mensyaratkan mahasiswa
telah menempuh minimal tiga semester, sekaligus memastikan fitur tren dan
konsistensi dapat dihitung secara bermakna.

**Langkah 2 — Praproses.** Nilai kosong pada fitur numerik diisi nilai bawaan,
nilai IPK di luar rentang 0,00–4,00 dijepit ke batas terdekat (bukan dibuang,
agar baris mahasiswa tetap utuh), dan mahasiswa tanpa sertifikat bahasa yang
berlaku diberi nilai F8 setara A1 disertai penanda imputasi.

**Langkah 3 — Penskalaan.** Setiap fitur diubah menjadi skor baku dengan rumus
z = (x − μ) / σ, memakai simpangan baku populasi. Tahap ini wajib karena K-Means
berbasis jarak Euclidean: tanpa penyeragaman skala, fitur berpoin besar seperti
skor pengabdian (hingga puluhan poin) akan mendominasi fitur berskala kecil
seperti IPK (0 sampai 4).

**Langkah 4 — Pembobotan.** Setiap kolom dikalikan akar bobotnya sehingga
proporsi sumbangan blok akademik, non-akademik, dan bahasa terhadap jarak
menjadi 45 : 35 : 20.

**Langkah 5 — Perulangan penentuan k.** Untuk setiap nilai k dari 2 sampai 8,
sistem melatih model percobaan lalu menghitung WCSS, Silhouette, dan
Davies-Bouldin. Hasilnya dihimpun menjadi tabel evaluasi per-k yang menjadi
bahan grafik Elbow dan Silhouette pada BAB IV.

**Langkah 6 — Pemilihan k.** Nilai k terpilih adalah **titik siku kurva WCSS**,
dideteksi otomatis dengan metode jarak-ke-garis: setelah kedua sumbu
dinormalisasi, dipilih titik dengan jarak tegak lurus terbesar terhadap garis
yang menghubungkan titik pertama dan terakhir kurva.

Elbow dipakai sebagai penentu k — bukan Silhouette — dengan pertimbangan bahwa
nilai Silhouette tertinggi dapat jatuh pada k besar yang tidak bermakna secara
praktis ketika kurvanya mendatar, sehingga berisiko menghasilkan segmentasi
berlebihan. Silhouette dan Davies-Bouldin tetap dihitung dan dilaporkan, namun
berkedudukan sebagai **metrik evaluasi kualitas**, bukan sebagai pemilih k.

**Langkah 7 — Pelatihan model final.** Model dilatih ulang pada k terpilih
dengan inisialisasi k-means++, sepuluh kali inisialisasi ulang untuk menghindari
minimum lokal, dan *random state* tetap bernilai 42 agar hasil dapat diproduksi
ulang persis sama saat dipertanggungjawabkan.

**Langkah 8 — Pemeriksaan volume data.** Bila jumlah data kurang dari 100
mahasiswa, sistem menyematkan peringatan bahwa hasil bersifat indikatif dan
tidak boleh diklaim sebagai bukti kualitas klaster.

**Langkah 9 — Interpretasi.** Karakteristik tiap klaster dibaca dari centroid
per fitur, lalu diproyeksikan ke dua dimensi dengan PCA semata-mata untuk
keperluan visualisasi. Perlu ditegaskan bahwa **pengelompokan dilakukan pada
ruang delapan fitur berbobot, bukan pada ruang dua dimensi hasil PCA**; proyeksi
PCA hanyalah alat bantu penyajian.

**Langkah 10 — Keluaran.** Sistem mengembalikan label klaster tiap mahasiswa,
jumlah klaster terpilih, centroid, metrik evaluasi, tabel evaluasi per-k, serta
koordinat PCA — seluruhnya disimpan ke basis data sebagai jejak audit.
