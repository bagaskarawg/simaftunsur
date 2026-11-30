# Revisi BAB IV — Hasil Klasterisasi (Eksekusi Ulang 8 Fitur Berbobot)

> **DIGANTIKAN (30 Nov 2026).** Angka pada berkas ini berasal dari eksekusi #3/#5 (Agustus
> 2026) dengan tabel TOEFL ITP versi ETS 2012. Setelah tabel diperbarui ke ETS (2023),
> klasterisasi dijalankan ulang (eksekusi #6): k = 5, Silhouette 0,2923, Davies-Bouldin 1,2004,
> Jaccard 0,9551, imputasi F8 566/957 (59,1%). Angka terbaru ada di naskah
> `... - REVISI SIDANG.docx`; lihat `PANDUAN-NASKAH-REVISI.md`.

> ⚠️ **PERINGATAN KEJUJURAN DATA — WAJIB DIBACA SEBELUM MEMAKAI ANGKA DI SINI.**
>
> Angka pada dokumen ini berasal dari eksekusi atas **data simulasi** yang
> dibangkitkan seeder demo (`ProfilKlasterDemoSeeder`), bukan data IPK dan
> SKKM sungguhan dari Wakil Dekan III. Berkas roster PMB yang tersedia hanya
> memuat identitas mahasiswa, tidak memuat IPK maupun catatan kegiatan.
>
> **Angka ini TIDAK BOLEH ditulis di naskah sebagai bukti kualitas klaster.**
> Kegunaannya: (1) memastikan pipeline berjalan ujung-ke-ujung setelah
> pembobotan diterapkan, (2) menjadi contoh format tabel dan pembacaan hasil,
> dan (3) menjadi angka pembanding sementara. Begitu data riil dari WD III
> masuk, jalankan ulang dan ganti seluruh angka di bawah ini.
>
> Eksekusi: #3 · 957 mahasiswa aktif · 14 Agustus 2026

---

## 4.x.1 Parameter Eksekusi

| Parameter | Nilai |
|---|---|
| Jumlah data | 957 mahasiswa aktif dengan ≥ 3 catatan IPK |
| Jumlah fitur | 8 (F1–F8) |
| Skema penskalaan | StandardScaler (simpangan baku populasi) |
| Pembobotan blok | Aktif — akademik 0,45 · non-akademik 0,35 · bahasa 0,20 |
| Rentang k yang diuji | 2 sampai 8 |
| Metode penentuan k | Elbow — titik siku kurva WCSS (otomatis) |
| Inisialisasi | k-means++, 10 kali inisialisasi ulang |
| Random state | 42 |

---

## 4.x.2 Tabel Evaluasi per Nilai k

**Tabel 4.x** Nilai WCSS, Silhouette Coefficient, dan Davies-Bouldin Index untuk
setiap k yang diuji

| k | WCSS (inertia) | Silhouette | Davies-Bouldin |
|---:|---:|---:|---:|
| 2 | 694,3617 | 0,3308 | 1,3853 |
| 3 | 544,1704 | 0,2578 | 1,3828 |
| 4 | 462,8896 | 0,2541 | 1,2138 |
| **5** | **390,4313** | **0,2841** | **1,2203** |
| 6 | 345,0691 | 0,2847 | 1,2468 |
| 7 | 323,2243 | 0,2736 | 1,2412 |
| 8 | 305,3401 | 0,2596 | 1,3884 |

Tabel ini menjadi bahan **dua grafik** pada naskah: grafik Elbow (sumbu-x = k,
sumbu-y = WCSS) dan grafik Silhouette per-k.

### Pembacaan Tabel

Nilai k terpilih adalah **k = 5**, yaitu titik siku kurva WCSS. Penurunan WCSS
dari k = 2 ke k = 5 tergolong tajam (694 → 390), sedangkan setelah k = 5
penurunannya jauh melandai (390 → 345 → 323 → 305). Titik itulah yang dideteksi
sebagai siku.

Perlu dicatat secara jujur bahwa **Silhouette tertinggi justru berada pada
k = 2 (0,3308)**, bukan pada k terpilih. Inilah alasan Elbow dipakai sebagai
penentu k dan Silhouette sebagai metrik evaluasi: mengikuti Silhouette tertinggi
akan menghasilkan hanya dua kelompok yang terlalu kasar untuk keperluan
pembinaan kemahasiswaan. Ketidaksepakatan antar-metrik semacam ini lazim terjadi
dan justru harus dilaporkan, bukan disembunyikan dengan memilih metrik yang
paling menguntungkan.

Davies-Bouldin pada k = 5 bernilai 1,2203; nilai terendah (terbaik) berada pada
k = 4 (1,2138) dengan selisih sangat tipis (0,0065), sehingga k = 5 tetap dapat
dipertahankan.

---

## 4.x.3 Metrik Evaluasi pada k Terpilih

| Metrik | Nilai | Tafsir |
|---|---:|---|
| Silhouette Coefficient | 0,2841 | Struktur klaster **lemah sampai sedang**; ada tumpang tindih antar-klaster |
| Davies-Bouldin Index | 1,2203 | Makin kecil makin baik; nilai ini menunjukkan klaster belum terpisah tegas |
| WCSS (inertia) | 390,4313 | — |
| Stabilitas bootstrap-Jaccard (rata-rata) | 0,9696 | **Sangat stabil** (ambang stabil ≥ 0,85) |

Pembacaan yang jujur atas kombinasi angka di atas: klaster yang terbentuk
**sangat stabil terhadap pengambilan sampel ulang** (Jaccard 0,97), tetapi
**pemisahan antar-klaster tidak tegas** (Silhouette 0,28). Artinya
pengelompokan bersifat konsisten dan dapat diproduksi ulang, namun batas
antar-kelompok bersifat gradual — hal yang wajar pada data profil mahasiswa
yang memang berupa gradasi, bukan kelompok yang terpisah alami.

---

## 4.x.4 Karakteristik Tiap Klaster

**Tabel 4.x** Centroid dan karakteristik lima klaster hasil eksekusi

| Klaster | n | IPK rata | IPK akhir | Tren | Konsis­tensi | Prestasi | Kegiatan | Peng­abdian | Bahasa |
|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| 0 | 247 | 3,282 | 3,317 | 0,012 | 0,105 | 2,07 | 2,75 | 2,00 | 3,788 |
| 1 | 140 | 2,816 | 2,838 | 0,004 | 0,122 | 24,61 | 34,25 | 27,43 | 1,000 |
| 2 | 241 | 3,406 | 3,457 | 0,018 | 0,102 | 3,64 | 4,96 | 4,25 | 1,056 |
| 3 | 87 | 3,485 | 3,532 | 0,019 | 0,098 | 24,14 | 36,09 | 27,41 | 4,124 |
| 4 | 242 | 2,514 | 2,456 | −0,015 | 0,136 | 2,92 | 3,97 | 3,02 | 1,971 |

**Tabel 4.x** Skor blok dan label tiap klaster

| Peringkat | Klaster | Skor akademik | Skor non-akademik | Skor bahasa | Skor komposit | Label |
|---:|---:|---:|---:|---:|---:|---|
| 1 | 3 | 0,241 | 0,544 | 0,565 | **0,412** | Unggul Menyeluruh |
| 2 | 0 | 0,123 | −0,195 | 0,463 | 0,080 | Potensial Berkembang |
| 3 | 1 | −0,128 | 0,538 | −0,383 | 0,054 | Stabil Menengah |
| 4 | 2 | 0,201 | −0,141 | −0,366 | −0,032 | Perlu Penguatan |
| 5 | 4 | −0,339 | −0,167 | −0,089 | −0,229 | Prioritas Pendampingan |

> **Cara label diberikan.** Nama label ditentukan oleh **peringkat skor
> komposit**, bukan oleh profil klaster. Karena itu katalog Kategori Klaster
> memakai nama berjenjang (Unggul Menyeluruh → Prioritas Pendampingan) dan bukan
> nama profil seperti "Aktivis" atau "Akademik Kuat" — sebutan profil semacam itu
> dapat jatuh pada peringkat mana pun sehingga akan menyesatkan bila dipakai
> sebagai nama katalog. Karakter khas tiap klaster tetap tersampaikan melalui
> kolom ringkasan profil yang dibangkitkan otomatis dari ketiga skor blok.

*(Skor blok merupakan rata-rata berbobot skor baku centroid; nilai 0 berarti
setara rata-rata populasi, positif di atas rata-rata, negatif di bawahnya.)*

### Deskripsi Naratif Tiap Klaster

**Klaster 3 — Unggul Menyeluruh (87 mahasiswa, 9,1%).** Menonjol pada ketiga blok
sekaligus: IPK rata-rata tertinggi (3,485), skor non-akademik tinggi (prestasi
24,1; kegiatan 36,1; pengabdian 27,4), dan kemampuan bahasa tertinggi (4,12
setara B2). Kelompok ini adalah kandidat utama untuk mahasiswa berprestasi,
kompetisi tingkat nasional, dan beasiswa prestasi.

**Klaster 0 — Potensial Berkembang (247 mahasiswa, 25,8%).** IPK
memadai (3,282) dan kemampuan bahasa tinggi (3,79 setara B1 akhir), namun
aktivitas non-akademiknya paling rendah di antara seluruh klaster. Ini persis
kasus yang dimaksud pembimbing: **IPK bagus tidak otomatis berarti berprestasi**.
Strategi pembinaan yang tepat adalah mendorong keterlibatan pada organisasi dan
kompetisi.

**Klaster 1 — Stabil Menengah (140 mahasiswa, 14,6%).** Skor
non-akademik sangat tinggi (setara klaster peringkat teratas), tetapi IPK di
bawah rata-rata (2,816) dan **seluruh anggotanya belum memiliki sertifikat
bahasa yang berlaku** (F8 = 1,00 tanpa kecuali). Perlu ditegaskan: angka itu
berarti kemampuan bahasanya **belum terverifikasi**, bukan terbukti rendah.
Kelompok ini membutuhkan pendampingan akademik agar keaktifannya tidak
mengorbankan studi, sekaligus dorongan untuk mengikuti tes bahasa.

**Klaster 2 — Perlu Penguatan (241 mahasiswa, 25,2%).** IPK
tinggi (3,406) namun aktivitas non-akademik rendah dan hampir seluruh anggotanya
juga belum bersertifikat bahasa (F8 = 1,06). Berbeda dari Klaster 0 justru pada
status verifikasi bahasanya.

**Klaster 4 — Prioritas Pendampingan (242 mahasiswa, 25,3%).** Satu-satunya klaster
dengan **tren IPK negatif** (−0,015), IPK terendah (2,514), dan konsistensi
paling fluktuatif (0,136). Kombinasi IPK menurun dan fluktuatif menjadikan
kelompok ini prioritas pendampingan akademik intensif.

---

## 4.x.5 Catatan Kritis atas Hasil

Empat hal harus dinyatakan terbuka pada naskah:

1. **Fitur bahasa sebagian besar mengukur kepemilikan sertifikat, bukan tingkat
   kemampuan.** Sistem melaporkan **525 dari 957 mahasiswa (54,9%)** tidak
   memiliki sertifikat yang berlaku sehingga skor F8 mereka diimputasi pada
   level terendah (A1 = 1,00).

   Dampaknya dapat diukur melalui penguraian ragam (*variance decomposition*)
   nilai F8:

   | Komponen ragam | Nilai | Proporsi |
   |---|---:|---:|
   | Ragam total F8 | 2,1731 | 100% |
   | Ragam **antar-kelompok** (punya vs tidak punya sertifikat) | 1,9385 | **89,2%** |
   | Ragam **dalam kelompok pemegang sertifikat** | 0,5198 | 10,8% |

   Artinya hampir sembilan dari sepuluh bagian ragam fitur F8 berasal dari
   perbedaan "punya sertifikat versus tidak", dan hanya sekitar sepersepuluh
   dari perbedaan tingkat kemampuan yang sesungguhnya. Kelemahan ini bukan
   akibat kesalahan perhitungan, melainkan konsekuensi langsung dari cakupan
   data yang baru 45%.

   Perlu dicatat pula bahwa mahasiswa yang **benar-benar diuji dan memperoleh
   A1** memiliki nilai F8 yang persis sama (1,00) dengan mahasiswa yang **tidak
   pernah diuji sama sekali**. Keduanya tidak dapat dibedakan oleh fitur ini —
   suatu keterbatasan yang harus dinyatakan terbuka.

   **Penafsiran yang benar atas fitur F8.** Karena kondisi di atas, F8 lebih
   tepat dibaca sebagai **"kemampuan bahasa terverifikasi"**, bukan "kemampuan
   bahasa". Konsekuensi pembacaannya:

   - Nilai terendah (1,00) berarti **belum terverifikasi**, BUKAN "kemampuan
     bahasanya rendah". Menyimpulkan yang kedua adalah kekeliruan penafsiran.
   - Klaster yang skor bahasanya rendah menandakan kelompok mahasiswa yang
     **perlu didorong mengikuti tes bahasa**, dan itu sendiri merupakan tindakan
     pembinaan yang sah bagi Wakil Dekan III.
   - Begitu cakupan sertifikat meningkat, makna fitur ini akan bergeser dengan
     sendirinya dari "status verifikasi" menuju "tingkat kemampuan". Karena itu
     proporsi imputasi wajib dilaporkan pada setiap eksekusi, dan sistem
     melakukannya secara otomatis.

   **Mengapa nilai imputasi tidak diubah menjadi 0.** Sempat dipertimbangkan
   memberi nilai 0 kepada mahasiswa tanpa sertifikat, mengikuti logika penskoran
   Mawapres (tidak ada bukti berarti tidak memperoleh poin untuk komponen bahasa
   yang berbobot 20%). Pengujian menunjukkan langkah itu justru **memperburuk**
   keadaan:

   | Nilai imputasi | Ragam dari "punya vs tidak" | Ragam dari beda kemampuan |
   |---|---:|---:|
   | **A1 = 1,00 (dipakai)** | 89,2% | **10,8%** |
   | 0,00 | 93,8% | 6,2% |

   Sebabnya: pemegang sertifikat bernilai minimal 2,00. Menempatkan kelompok
   tanpa sertifikat di 1,00 menyisakan jarak satu tingkat, sedangkan menempatkan
   di 0,00 melebarkannya menjadi dua tingkat — jurang antar-kelompok makin besar
   sehingga porsi ragam yang benar-benar mengukur kemampuan tergerus dari 10,8%
   menjadi 6,2%.

   Perbedaan ini berakar pada perbedaan kerangka. Pada **penskoran** (Mawapres,
   penyaringan kandidat), komponen dijumlahkan sehingga "nol poin" bermakna
   "tidak memperoleh nilai". Pada **klasterisasi**, yang dihitung adalah JARAK
   sehingga nilai 0 tidak berarti "tidak dapat poin" melainkan "ditempatkan jauh
   dari yang lain". Logika "nol poin bila tanpa bukti" tetap tepat dan memang
   dipakai pada modul Penyaringan Kandidat — bukan pada pembentukan fitur
   klasterisasi.

2. **Pembobotan mengubah hasil.** Angka pada eksekusi ini tidak dapat
   dibandingkan langsung dengan eksekusi sebelum revisi yang seluruh fiturnya
   berbobot sama. Sistem menyematkan peringatan ini otomatis pada tiap eksekusi
   berbobot.

3. **Silhouette tertinggi tidak berada pada k terpilih.** Nilai tertinggi justru
   di k = 2. Hal ini lazim: Silhouette mengukur ketegasan pemisahan, dan
   pembelahan paling kasar hampir selalu paling tegas terpisah. Karena itu
   Elbow yang dipakai sebagai penentu k, sedangkan Silhouette dan
   Davies-Bouldin tetap dilaporkan sebagai metrik evaluasi mutu — bukan
   dihapus. Menghapus keduanya akan meninggalkan klaster tanpa bukti mutu sama
   sekali, karena data tidak berlabel sehingga akurasi tidak dapat dihitung.

4. **Data masih simulasi.** Sebagaimana peringatan di kepala dokumen ini,
   seluruh angka wajib dihitung ulang begitu data riil tersedia.

---

## 4.x.6 Analisis Sensitivitas: Uji Beda yang Dapat Menyesatkan

Uji beda Kruskal-Wallis dipakai untuk memastikan setiap fitur benar-benar
membedakan klaster. Pada eksekusi utama, seluruh delapan fitur memberi hasil
signifikan (p < 0,001), dan **skor bahasa justru memperoleh statistik H
TERTINGGI**. Sekilas hal itu terbaca sebagai "fitur bahasa adalah pembeda
terkuat". Kesimpulan tersebut **keliru**, dan berikut pembuktiannya.

### Uji Pembanding

Pipeline dijalankan ulang pada subhimpunan **432 mahasiswa yang memiliki
sertifikat bahasa berlaku**. Pada subhimpunan itu tidak ada satu pun nilai
imputasi, sehingga seluruh ragam F8 berasal dari perbedaan kemampuan yang
benar-benar terukur. Seluruh parameter lain dipertahankan sama.

**Tabel 4.x** Perbandingan statistik Kruskal-Wallis fitur skor bahasa

| Eksekusi | Populasi | Nilai F8 | Statistik H | Kedudukan di antara 8 fitur |
|---|---:|---|---:|---|
| Utama | 957 mahasiswa | 54,9% hasil imputasi | **669,39** | **Tertinggi** |
| Pembanding | 432 pemegang sertifikat | 100% terukur | 200,67 | Menengah |

Sebaran centroid skor bahasa antar-klaster memperjelas duduk perkaranya:

| Eksekusi | Centroid F8 tiap klaster |
|---|---|
| Utama | 3,79 · **1,00** · **1,06** · 4,12 · 1,97 |
| Pembanding | 4,17 · 4,26 · 3,11 · 3,85 |

### Pembacaan

Pada eksekusi utama, dua klaster terkunci pada nilai ~1,00 karena seluruh
anggotanya belum bersertifikat. Pembelahan semacam itu **sangat tajam secara
statistik namun kosong secara makna**: yang dibedakan bukan tingkat kemampuan,
melainkan ada-tidaknya dokumen. Justru ketajaman itulah yang membuat statistik H
melonjak menjadi yang tertinggi.

Sebaliknya, pada eksekusi pembanding nilai H turun menjadi 200,67 — sejajar
fitur-fitur lain — sementara centroid tersebar wajar pada rentang B1 sampai B2.
Di sinilah F8 benar-benar bekerja sebagaimana dimaksud.

### Simpulan Metodologis

Temuan ini memberi peringatan yang berlaku umum, bukan hanya untuk penelitian
ini: **signifikansi statistik tidak dengan sendirinya berarti kebermaknaan.**
Sebuah fitur dapat memperoleh nilai uji beda tertinggi justru pada kondisi ia
paling tidak informatif. Karena itu hasil uji Kruskal-Wallis pada laporan ini
tidak dibaca sendirian, melainkan selalu disandingkan dengan sebaran centroid
dan proporsi data terimputasi.

> **Catatan atas eksekusi pembanding.** Angka pada subbab ini berasal dari
> analisis sensitivitas, **bukan** hasil pokok penelitian. Sejumlah keterbatasan
> melekat padanya: (1) 432 mahasiswa tersebut **bukan sampel acak** melainkan
> kelompok yang memilih sendiri untuk mengikuti tes, sehingga kemungkinan besar
> berbeda secara sistematis dari populasi dan hasilnya tidak dapat
> digeneralisasi; (2) mutu klasternya lebih rendah (Silhouette 0,236;
> Davies-Bouldin 1,330; Jaccard 0,876) dibanding eksekusi utama; dan (3) datanya
> masih simulasi, sehingga pola keterkaitan antara kemampuan bahasa dan capaian
> akademik pada eksekusi ini **tidak boleh ditafsirkan sebagai temuan** — pola
> tersebut ditentukan oleh cara data simulasi dibangkitkan.

---

## 4.x.7 Nilai untuk Mengisi Abstrak

Bila naskah harus dicetak sebelum data riil tersedia, isi placeholder abstrak
dengan nilai berikut **disertai keterangan bahwa data bersifat simulasi**:

| Placeholder | Nilai |
|---|---|
| `[JUMLAH]` | 957 |
| `[K]` | 5 |
| `[SIL]` | 0,284 |
| `[DBI]` | 1,220 |
