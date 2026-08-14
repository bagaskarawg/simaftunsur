# Revisi BAB IV — Hasil Klasterisasi (Eksekusi Ulang 8 Fitur Berbobot)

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

| Klaster | Skor akademik | Skor non-akademik | Skor bahasa | Skor komposit | Label |
|---:|---:|---:|---:|---:|---|
| 3 | 0,241 | 0,544 | 0,565 | **0,412** | Berprestasi |
| 0 | 0,123 | −0,195 | 0,463 | 0,080 | Menengah |
| 1 | −0,128 | 0,538 | −0,383 | 0,054 | Menengah (tingkat 2) |
| 2 | 0,201 | −0,141 | −0,366 | −0,032 | Menengah (tingkat 3) |
| 4 | −0,339 | −0,167 | −0,089 | −0,229 | Perlu Bimbingan |

*(Skor blok merupakan rata-rata berbobot skor baku centroid; nilai 0 berarti
setara rata-rata populasi, positif di atas rata-rata, negatif di bawahnya.)*

### Deskripsi Naratif Tiap Klaster

**Klaster 3 — Berprestasi (87 mahasiswa, 9,1%).** Menonjol pada ketiga blok
sekaligus: IPK rata-rata tertinggi (3,485), skor non-akademik tinggi (prestasi
24,1; kegiatan 36,1; pengabdian 27,4), dan kemampuan bahasa tertinggi (4,12
setara B2). Kelompok ini adalah kandidat utama untuk mahasiswa berprestasi,
kompetisi tingkat nasional, dan beasiswa prestasi.

**Klaster 0 — Menengah dengan bahasa kuat (247 mahasiswa, 25,8%).** IPK
memadai (3,282) dan kemampuan bahasa tinggi (3,79 setara B1 akhir), namun
aktivitas non-akademiknya paling rendah di antara seluruh klaster. Ini persis
kasus yang dimaksud pembimbing: **IPK bagus tidak otomatis berarti berprestasi**.
Strategi pembinaan yang tepat adalah mendorong keterlibatan pada organisasi dan
kompetisi.

**Klaster 1 — Aktivis dengan akademik menengah (140 mahasiswa, 14,6%).** Skor
non-akademik sangat tinggi (setara klaster Berprestasi), tetapi IPK di bawah
rata-rata (2,816) dan kemampuan bahasa terendah (1,00 — seluruhnya hasil
imputasi). Kelompok ini membutuhkan pendampingan akademik agar keaktifannya
tidak mengorbankan studi.

**Klaster 2 — Akademik baik, aktivitas rendah (241 mahasiswa, 25,2%).** IPK
tinggi (3,406) namun aktivitas non-akademik dan kemampuan bahasa sama-sama
rendah. Berbeda dari Klaster 0 justru pada kemampuan bahasanya.

**Klaster 4 — Perlu Bimbingan (242 mahasiswa, 25,3%).** Satu-satunya klaster
dengan **tren IPK negatif** (−0,015), IPK terendah (2,514), dan konsistensi
paling fluktuatif (0,136). Kombinasi IPK menurun dan fluktuatif menjadikan
kelompok ini prioritas pendampingan akademik intensif.

---

## 4.x.5 Catatan Kritis atas Hasil

Empat hal harus dinyatakan terbuka pada naskah:

1. **Fitur bahasa nyaris tidak membawa informasi pembeda.** Sistem melaporkan
   **525 dari 957 mahasiswa (54,9%)** tidak memiliki sertifikat bahasa yang
   berlaku sehingga skor F8 mereka diimputasi pada level terendah. Karena
   melebihi separuh data, blok bahasa yang berbobot 20% sebagian besar hanya
   membedakan "punya sertifikat" versus "tidak punya", bukan tingkat kemampuan
   bahasa yang sebenarnya. Ini terlihat jelas pada Klaster 1 dan 2 yang skor
   bahasanya 1,00 dan 1,06.

2. **Pembobotan mengubah hasil.** Angka pada eksekusi ini tidak dapat
   dibandingkan langsung dengan eksekusi sebelum revisi yang seluruh fiturnya
   berbobot sama. Sistem menyematkan peringatan ini otomatis pada tiap eksekusi
   berbobot.

3. **Penamaan klaster belum memadai untuk k = 5.** Katalog Kategori Klaster saat
   ini hanya memuat tiga nama (Berprestasi, Menengah, Perlu Bimbingan), sehingga
   dua klaster menengah bernama "Menengah (tingkat 2)" dan "(tingkat 3)" yang
   tidak informatif. Tambahkan nama yang lebih bermakna lewat menu Kategori
   Klaster, misalnya "Akademik Kuat, Aktivitas Rendah" dan "Aktivis, Akademik
   Perlu Perhatian".

4. **Data masih simulasi.** Sebagaimana peringatan di kepala dokumen ini,
   seluruh angka wajib dihitung ulang begitu data riil tersedia.

---

## 4.x.6 Nilai untuk Mengisi Abstrak

Bila naskah harus dicetak sebelum data riil tersedia, isi placeholder abstrak
dengan nilai berikut **disertai keterangan bahwa data bersifat simulasi**:

| Placeholder | Nilai |
|---|---|
| `[JUMLAH]` | 957 |
| `[K]` | 5 |
| `[SIL]` | 0,284 |
| `[DBI]` | 1,220 |
