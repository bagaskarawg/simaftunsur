# Abstrak (Bahasa Indonesia & Bahasa Inggris)

> **DIGANTIKAN (30 Nov 2026).** Angka pada berkas ini berasal dari eksekusi #3/#5 (Agustus
> 2026) dengan tabel TOEFL ITP versi ETS 2012. Setelah tabel diperbarui ke ETS (2023),
> klasterisasi dijalankan ulang (eksekusi #6): k = 5, Silhouette 0,2923, Davies-Bouldin 1,2004,
> Jaccard 0,9551, imputasi F8 566/957 (59,1%). Angka terbaru ada di naskah
> `... - REVISI SIDANG.docx`; lihat `PANDUAN-NASKAH-REVISI.md`.

> **Menjawab catatan Bu Nazilah no. 10:** "Abstrak Inggris dan Indonesia."
>
> **Catatan penting:** angka hasil (nilai k, Silhouette, Davies-Bouldin, jumlah
> data) pada draf ini ditulis sebagai **placeholder bertanda kurung siku**.
> Klasterisasi sudah dijalankan ulang dengan delapan fitur berbobot dan
> menghasilkan `[JUMLAH]` = 957, `[K]` = 5, `[SIL]` = 0,284, `[DBI]` = 1,220
> (lihat berkas 08) — TETAPI angka itu berasal dari **data simulasi seeder**,
> bukan data riil dari Wakil Dekan III. Pakai angka tersebut hanya bila naskah
> harus dicetak lebih dulu, disertai keterangan bahwa datanya simulasi; ganti
> begitu data riil masuk.
>
> Ketentuan umum: abstrak satu paragraf, 150–250 kata, tanpa sitasi, tanpa
> singkatan yang belum dijelaskan, dan diakhiri kata kunci 3–5 istilah.

---

## ABSTRAK

Data kemahasiswaan di Fakultas Teknik Universitas Suryakancana tersebar pada
beberapa berkas terpisah dan penyusunan profil mahasiswa masih dilakukan secara
manual berdasarkan asumsi, sehingga pimpinan fakultas kesulitan merumuskan
strategi pembinaan yang tepat sasaran. Penelitian ini bertujuan merancang dan
membangun Sistem Informasi Kemahasiswaan (SIMAFTUNSUR) yang mampu melakukan
klasterisasi profil mahasiswa menggunakan algoritma K-Means. Sistem
dikembangkan dengan metode Waterfall, sedangkan komponen klasterisasinya
mengikuti kerangka CRISP-DM yang terintegrasi di dalam tahapan Waterfall.
Implementasi memakai Laravel dan MySQL untuk sistem informasi, serta Python dan
scikit-learn untuk pemodelan yang diintegrasikan melalui antarmuka pemrograman
aplikasi REST. Klasterisasi memakai delapan fitur yang terbagi ke dalam tiga
blok, yaitu capaian akademik, capaian non-akademik berbasis rubrik Sistem Kredit
Kegiatan Mahasiswa, dan kemampuan bahasa yang disetarakan melalui Common
European Framework of Reference for Languages, dengan proporsi bobot
berturut-turut 45%, 35%, dan 20% mengikuti pedoman pemilihan mahasiswa
berprestasi. Karena data label status akhir mahasiswa tidak tersedia, evaluasi
dilakukan dengan metrik internal, yaitu Elbow Method, Silhouette Coefficient,
dan Davies-Bouldin Index, dilengkapi uji stabilitas bootstrap-Jaccard dan uji
beda Kruskal-Wallis. Pengujian atas [JUMLAH] data mahasiswa menghasilkan
[K] klaster dengan nilai Silhouette [SIL] dan Davies-Bouldin [DBI]. Pengujian
fungsional dilakukan dengan metode kotak hitam dan pengujian struktural dengan
metode kotak putih. Hasil klasterisasi disajikan pada dasbor sebagai alat bantu
perumusan strategi pembinaan kemahasiswaan.

**Kata kunci:** klasterisasi, K-Means, sistem informasi kemahasiswaan, profil
mahasiswa, Silhouette Coefficient

---

## ABSTRACT

Student affairs data at the Faculty of Engineering, Universitas Suryakancana are
scattered across separate files, and student profiling is still carried out
manually based on assumptions, making it difficult for faculty leaders to
formulate well-targeted student development strategies. This research aims to
design and build a Student Affairs Information System (SIMAFTUNSUR) capable of
clustering student profiles using the K-Means algorithm. The system was
developed using the Waterfall method, while its clustering component follows the
CRISP-DM framework integrated within the Waterfall stages. The implementation
uses Laravel and MySQL for the information system, and Python with scikit-learn
for the model, integrated through a REST application programming interface. The
clustering employs eight features grouped into three blocks, namely academic
achievement, non-academic achievement based on the Student Activity Credit
System rubric, and language proficiency equated through the Common European
Framework of Reference for Languages, weighted at 45%, 35%, and 20%
respectively, following the outstanding student selection guidelines. Since
labelled data on students' final academic status are unavailable, evaluation
relies on internal metrics, namely the Elbow Method, Silhouette Coefficient, and
Davies-Bouldin Index, complemented by bootstrap-Jaccard stability testing and
the Kruskal-Wallis difference test. Testing on [JUMLAH] student records produced
[K] clusters with a Silhouette value of [SIL] and a Davies-Bouldin value of
[DBI]. Functional testing was conducted using the black box method and
structural testing using the white box method. The clustering results are
presented on a dashboard as a decision aid for formulating student development
strategies.

**Keywords:** clustering, K-Means, student affairs information system, student
profiling, Silhouette Coefficient

---

## Daftar Padanan Istilah yang Dipakai

Agar konsisten antara versi Indonesia dan Inggris:

| Bahasa Indonesia | Bahasa Inggris |
|---|---|
| klasterisasi / pengelompokan | clustering |
| profil mahasiswa | student profile |
| sistem informasi kemahasiswaan | student affairs information system |
| capaian akademik | academic achievement |
| capaian non-akademik | non-academic achievement |
| metrik internal | internal metrics |
| uji stabilitas | stability testing |
| uji beda | difference test |
| pengujian kotak hitam / kotak putih | black box / white box testing |
| alat bantu pengambilan keputusan | decision aid |
| antarmuka pemrograman aplikasi | application programming interface |

**Hindari** menerjemahkan nama metode dan metrik (K-Means, Silhouette
Coefficient, Davies-Bouldin Index, Elbow Method, CRISP-DM, Waterfall) — nama
tersebut dipertahankan apa adanya pada kedua versi.
