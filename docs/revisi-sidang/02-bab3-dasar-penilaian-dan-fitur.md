# Revisi BAB III — Dasar Penilaian dan Penetapan Fitur Klasterisasi

> **Menjawab catatan penguji:**
> - Bu Nazilah no. 3 — "Klasterisasi ada skor prestasi, kegiatan, pengabdian;
>   referensi dari mana skornya?"
> - Bu Nazilah no. 4 — "Rubrik dipindah ke BAB III (Perancangan), sebelum proses
>   UML, pemaparan poin yang digunakan saat klasterisasi sebagai dasar awal
>   pemberian poin sebagai indikator yang dimasukkan ke klaster."
> - Pak Hasbu no. 1 & 4 — Panduan Mawapres BPTI, komponen CU/NGK/BI, dan bobot
>   45% / 35% / 20%.
> - Pak Tarmin no. 2 & 3 — "Harus punya dasar dalam penilaian."
>
> **Cara pakai:** jadikan subbab PERTAMA pada BAB III, sebelum seluruh subbab
> pemodelan UML. Tabel rubrik yang semula berada di BAB II **dipindah ke sini**
> (hapus dari BAB II agar tidak tersaji dua kali).

---

## 3.x Dasar Penetapan Indikator Penilaian

### 3.x.1 Kedudukan Subbab Ini

Klasterisasi K-Means bekerja atas **fitur numerik**. Karena itu, sebelum sistem
dimodelkan dan dirancang, terlebih dahulu harus ditetapkan **indikator apa yang
diukur** dan **bagaimana indikator itu diubah menjadi angka**. Subbab ini
memaparkan dasar penetapan tersebut sehingga seluruh perancangan yang menyusul
— ERD, class diagram, use case, hingga rancangan pipeline — dapat dibaca sebagai
konsekuensi langsung dari indikator yang ditetapkan di sini.

Penegasan penting: rubrik pada subbab ini adalah **alat ukur untuk membentuk
fitur**, **bukan** alat untuk memeringkat mahasiswa. Tidak ada satu pun skor
tunggal yang dihasilkan untuk mengurutkan mahasiswa dari terbaik ke terburuk.
Setiap bidang menjadi fitur tersendiri, dan pengelompokan sepenuhnya dilakukan
algoritma K-Means yang bersifat *unsupervised*.

### 3.x.2 Delapan Fitur Klasterisasi

| Kode | Nama fitur | Blok | Satuan asal | Sumber data |
|---|---|---|---|---|
| F1 | IPK rata-rata | Akademik | 0,00–4,00 | Riwayat IPK per semester |
| F2 | IPK terakhir | Akademik | 0,00–4,00 | Riwayat IPK per semester |
| F3 | Tren IPK | Akademik | kemiringan regresi | Riwayat IPK per semester |
| F4 | Konsistensi IPK | Akademik | simpangan baku | Riwayat IPK per semester |
| F5 | Skor prestasi | Non-akademik | poin | Rubrik Tabel 3.x-A |
| F6 | Skor kegiatan & organisasi | Non-akademik | poin | Rubrik Tabel 3.x-B |
| F7 | Skor pengabdian & hibah | Non-akademik | poin | Rubrik Tabel 3.x-C |
| F8 | Skor bahasa terverifikasi | Bahasa | level CEFR | Konversi Tabel 3.x-D |

Fitur F3 (tren) dihitung sebagai kemiringan garis regresi linear sederhana IPK
terhadap urutan semester; nilai positif berarti IPK cenderung naik. Fitur F4
(konsistensi) dihitung sebagai simpangan baku populasi IPK antar-semester;
nilai kecil berarti stabil. Keduanya baru bermakna bila mahasiswa memiliki
minimal dua catatan IPK — sejalan dengan Batasan Masalah yang mensyaratkan
mahasiswa telah menempuh minimal tiga semester.

---

## 3.x.3 Rubrik Poin Non-Akademik (F5–F7)

### Dasar Penetapan

Besaran poin pada ketiga rubrik berikut **tidak ditetapkan sendiri oleh
peneliti**. Penetapannya berpijak pada tiga sumber:

1. **Pedoman Sistem Kredit Kegiatan Mahasiswa (SKKM)** yang lazim dipakai
   perguruan tinggi di Indonesia sebagai instrumen penilaian kegiatan
   kemahasiswaan berbasis bukti. Praktik penilaian merujuk pedoman SKKM yang
   telah diterbitkan perguruan tinggi lain sebagai pembanding.
2. **Pedoman Sistem Informasi Manajemen Pemeringkatan Kemahasiswaan
   (SIMKATMAWA)**, Direktorat Jenderal Pendidikan Tinggi (2023), khususnya pada
   penjenjangan tingkat kejuaraan (internasional, nasional, provinsi/regional,
   universitas/fakultas) dan pengakuan luaran PKM/PIMNAS.
3. **Pedoman Pemilihan Mahasiswa Berprestasi (Pilmapres)** terbitan Balai
   Pengembangan Talenta Indonesia (BPTI), yang menetapkan komponen penilaian
   Capaian Unggulan, Naskah Gagasan Kreatif, dan Bahasa Inggris.

Komponen yang tidak tercakup pada pedoman rujukan — ditandai tanda bintang (*)
pada tabel — besarannya diusulkan peneliti agar konsisten dengan skala pedoman
tersebut, lalu **difinalisasi bersama Wakil Dekan III** selaku pengguna akhir
sistem. Seluruh besaran disimpan sebagai berkas konfigurasi (`config/skkm.php`)
sehingga dapat ditinjau ulang tanpa mengubah kode program.

### Aturan Plafon Akumulasi

Poin diakumulasi maksimal **tiga item ber-poin tertinggi per kelompok per tahun
kalender**. Kelompok didefinisikan sebagai tingkat kejuaraan (untuk prestasi)
atau jenis kegiatan (untuk kegiatan dan pengabdian). Aturan ini mencegah
seorang mahasiswa memperoleh skor sangat tinggi hanya karena mengikuti banyak
kegiatan ber-poin kecil, sehingga fitur tetap mencerminkan kualitas, bukan
semata kuantitas.

### Tabel 3.x-A — Rubrik Poin Prestasi/Kejuaraan (Fitur F5)

| Tingkat | Juara 1 | Juara 2 | Juara 3 | Finalis |
|---|---:|---:|---:|---:|
| Internasional | 25 | 22 | 18 | 10 |
| Nasional | 20 | 17 | 14 | 8 |
| Provinsi/Regional | 10 | 8 | 5 | 2 |
| Universitas/Fakultas | 8 | 5 | 3 | 1 |

### Tabel 3.x-B — Rubrik Poin Kegiatan & Organisasi (Fitur F6)

| Jenis | Peran | Poin |
|---|---|---:|
| Organisasi kemahasiswaan (BEM/DPM/HMJ), per periode | Ketua umum | 20 |
| | Wakil ketua | 18 |
| | Pengurus inti | 17 |
| | Anggota pengurus | 10 |
| Unit Kegiatan Mahasiswa, per periode | Ketua UKM | 10 |
| Kepanitiaan tingkat universitas/fakultas | Ketua | 10 |
| | Wakil ketua | 9 |
| | Sekretaris/bendahara | 8 |
| | Koordinator seksi | 7 |
| | Anggota | 5 |
| Seminar/workshop/pelatihan (*) | Pembicara | 8 |
| | Peserta | 1 |

### Tabel 3.x-C — Rubrik Poin Pengabdian & Hibah (Fitur F7)

| Jenis | Peran | Poin |
|---|---|---:|
| PIMNAS | Ketua | 40 |
| | Anggota | 35 |
| Hibah/PKM didanai | Ketua | 35 |
| | Anggota | 30 |
| Proposal lolos seleksi (*) | Ketua | 15 |
| | Anggota | 10 |
| Pengabdian masyarakat | Dalam kampus | 1 |
| | Luar kampus | 3 |

---

## 3.x.4 Skor Bahasa (Fitur F8)

### Latar Belakang Penambahan

Fitur bahasa ditambahkan menindaklanjuti masukan penguji bahwa kemampuan bahasa
Inggris merupakan komponen resmi penilaian mahasiswa berprestasi dan ke depan
akan menjadi kriteria seleksi. Pedoman Pilmapres BPTI menerima beberapa jenis
sertifikat: ACEPT, IELTS, TOEFL, TOEIC, dan TOEP.

### Masalah Metodologis dan Pemecahannya

Skor antar-jenis tes **tidak dapat diperbandingkan secara langsung** karena
skalanya berbeda (TOEFL ITP 310–677; IELTS 0–9; TOEIC 10–990). Tabel konversi
langsung antar-tes yang beredar luas umumnya diterbitkan lembaga kursus **tanpa
dasar studi yang dapat disitasi**, sehingga tidak layak dipakai dalam penelitian.

Pemecahan yang ditempuh: setiap tes dipetakan lebih dahulu ke **Common European
Framework of Reference for Languages (CEFR)** memakai tabel pemetaan yang
diterbitkan **penyelenggara tes itu sendiri**, lalu level CEFR-lah yang menjadi
angka fitur. Dengan begitu jembatan pembanding antar-tes memiliki dasar resmi.

### Tabel 3.x-D — Pemetaan Skor Tes Bahasa ke Level CEFR

| Jenis tes | A1 | A2 | B1 | B2 | C1 | C2 | Sumber pemetaan |
|---|---|---|---|---|---|---|---|
| TOEFL ITP | 310–342 | 343–432 | 433–542 | 543–619 | 620–677 | — | ETS (2023) |
| TOEFL iBT (skala 0–120) | (asumsi) | (asumsi) | 42–71 | 72–94 | 95–114 | 115–120 | Papageorgiou dkk. (2015) |
| TOEFL iBT (skala 1–6, sejak 21 Jan 2026) | 1–1,5 | 2–2,5 | 3–3,5 | 4–4,5 | 5–5,5 | 6 | ETS (2026) |
| IELTS Academic | ≤ 3,0 | 3,5–4,5 | 5,0–5,5 | 6,0–6,5 | 7,0–8,0 | 8,5–9,0 | IELTS/Cambridge English |
| TOEIC Listening & Reading | 10–224 | 225–549 | 550–784 | 785–944 | 945–990 | — | ETS |
| TOEP, ACEPT | Level CEFR diisi manual berdasarkan keterangan pada sertifikat | | | | | | Tabel resmi belum diperoleh |

### Perumusan Nilai Fitur

Level CEFR bersifat ordinal dengan hanya enam nilai. Bila dipakai apa adanya,
banyak mahasiswa akan bernilai identik sehingga daya pisah fitur berkurang.
Karena itu nilai fitur disusun kontinu dengan menambahkan posisi relatif skor di
dalam rentang band-nya:

```
F8 = urutan_CEFR + posisi_band

urutan_CEFR : A1 = 1, A2 = 2, B1 = 3, B2 = 4, C1 = 5, C2 = 6

                skor − batas_bawah_band
posisi_band = ─────────────────────────────      bernilai 0 sampai 1
              batas_atas_band − batas_bawah_band
```

**Contoh perhitungan.** Mahasiswa dengan TOEFL ITP 500 berada pada band B1
(433–542), sehingga:

```
posisi_band = (500 − 433) / (542 − 433) = 67 / 109 = 0,6147
F8          = 3 + 0,6147 = 3,61
```

| Sertifikat | Band | Posisi | Nilai F8 |
|---|---|---:|---:|
| TOEFL ITP 500 | B1 | 0,61 | 3,61 |
| IELTS 6,0 | B2 | 0,00 | 4,00 |
| TOEIC 800 | B2 | 0,09 | 4,09 |
| TOEFL iBT (skala baru) 4,5 | B2 | 1,00 | 5,00 |

### Aturan Pemakaian Sertifikat

1. Sertifikat berlaku **24 bulan** sejak tanggal tes, mengikuti kelaziman masa
   berlaku TOEFL dan IELTS. Sertifikat kedaluwarsa tidak dipakai.
2. Bila seorang mahasiswa memiliki lebih dari satu sertifikat yang berlaku, yang
   dipakai adalah **level CEFR tertinggi**; bila setara, dipilih yang tanggal
   tesnya paling baru.
3. Mahasiswa **tanpa sertifikat berlaku** diberi nilai terendah, yakni A1
   (F8 = 1,0). Nilai ini merupakan **imputasi**, bukan hasil pengukuran, dan
   setiap barisnya ditandai pada basis data agar dapat dilaporkan apa adanya.

### Penamaan dan Penafsiran Fitur F8

Selama cakupan sertifikat belum menyeluruh, fitur F8 lebih tepat disebut
**"kemampuan bahasa terverifikasi"** daripada sekadar "kemampuan bahasa". Sebutan
ini bukan penghalusan istilah, melainkan cerminan apa yang benar-benar diukur:
selama sebagian besar mahasiswa belum bersertifikat, nilai fitur ini sebagian
besar membedakan **status verifikasi**, bukan tingkat kemampuan. Buktinya
terukur dan disajikan pada BAB IV melalui penguraian ragam.

Aturan pembacaannya:

- Nilai terendah berarti **belum terverifikasi**, BUKAN "kemampuan bahasanya
  rendah". Kedua hal itu berbeda dan tidak boleh dipertukarkan.
- Klaster dengan skor bahasa rendah menandai kelompok yang **perlu didorong
  mengikuti tes bahasa** — sebuah tindakan pembinaan yang sah, bukan sekadar
  kekurangan data.
- Makna fitur ini akan bergeser dengan sendirinya menuju "tingkat kemampuan"
  seiring bertambahnya cakupan sertifikat. Karena itu **proporsi imputasi wajib
  dilaporkan pada setiap eksekusi**, dan sistem melakukannya otomatis.

### Mengapa Nilai Imputasi Bukan Nol

Alternatif yang sempat dipertimbangkan adalah memberi nilai **0** kepada
mahasiswa tanpa sertifikat, mengikuti logika penskoran Mawapres: tidak ada bukti
berarti tidak memperoleh poin pada komponen bahasa yang berbobot 20%. Logika itu
benar **untuk penskoran**, tetapi keliru bila diterapkan pada pembentukan fitur
klasterisasi.

Alasannya terletak pada perbedaan kerangka kerja:

| | Penskoran (Mawapres, penyaringan kandidat) | Klasterisasi K-Means |
|---|---|---|
| Yang dihitung | Penjumlahan komponen berbobot | Jarak antar-objek |
| Makna nilai 0 | Tidak memperoleh poin | Ditempatkan sangat jauh dari objek lain |
| Akibat memberi 0 | Wajar dan adil | Memperlebar jurang antar-kelompok |

Pengujian atas data menunjukkan pemberian nilai 0 justru memperburuk: porsi ragam
fitur yang benar-benar mengukur kemampuan turun dari 10,8% menjadi 6,2%, karena
jarak antara kelompok bersertifikat (bernilai minimal 2,0) dan kelompok tanpa
sertifikat melebar dari satu tingkat menjadi dua tingkat. Perbandingan lengkapnya
disajikan pada BAB IV.

Logika "nol poin bila tanpa bukti" tetap diterapkan pada tempat yang tepat, yaitu
**modul Penyaringan Kandidat**, di mana yang dinilai memang pemenuhan syarat —
bukan jarak antar-mahasiswa.

### Keterbatasan yang Diakui

Kejujuran metodologis mengharuskan keterbatasan berikut dinyatakan terbuka:

1. **Pemetaan CEFR bukan kesetaraan eksak.** IELTS secara resmi menyatakan
   band-nya sengaja tumpang tindih pada titik transisi (mis. band 5,5 berada di
   antara B1 dan B2) dan CEFR tidak dirancang sebagai dasar penyetaraan presisi.
   Titik potong pada Tabel 3.x-D dipilih agar pemetaan bersifat deterministik.
2. **TOEIC tidak memiliki level C2.** Plafon pemetaannya berhenti di C1,
   sehingga mahasiswa berkemampuan sangat tinggi yang memakai TOEIC akan
   tertahan pada C1.
3. **TOEFL ITP tidak menguji *speaking* dan *writing*,** sehingga konstruk yang
   diukurnya tidak sepenuhnya setara dengan TOEFL iBT maupun IELTS.
4. **Batas A1 dan A2 pada TOEFL iBT skala lama adalah asumsi sistem.** ETS tidak
   memetakan skor total di bawah B1.
5. **Ketersediaan data sangat terbatas.** Sebagian besar mahasiswa belum
   memiliki sertifikat bahasa, sehingga nilai F8 mereka berasal dari imputasi.
   Proporsi imputasi dilaporkan otomatis oleh sistem pada setiap eksekusi
   klasterisasi, dan bila melebihi separuh data, sistem menyatakan secara
   eksplisit bahwa fitur F8 hampir tidak membawa informasi pembeda. Temuan pada
   klaster **tidak boleh** ditafsirkan seolah-olah kemampuan bahasa seluruh
   mahasiswa telah terukur.

---

## 3.x.5 Pembobotan Blok Fitur

### Dasar Pembobotan

Kedelapan fitur tidak diberi bobot setara. Proporsi bobot antar-blok mengikuti
komponen penilaian pada Pedoman Pemilihan Mahasiswa Berprestasi (BPTI):

| Blok | Fitur anggota | Bobot blok | Bobot tiap fitur |
|---|---|---:|---:|
| Akademik (Capaian Unggulan) | F1, F2, F3, F4 | 0,45 | 0,1125 |
| Non-akademik (Gagasan/Kegiatan) | F5, F6, F7 | 0,35 | 0,11667 |
| Bahasa | F8 | 0,20 | 0,20000 |
| **Jumlah** | **8 fitur** | **1,00** | **1,00** |

### Perumusan Matematis

Pembobotan diterapkan **setelah penskalaan** dan **sebelum penghitungan jarak**.
Titik penting yang perlu ditegaskan: pengali kolom adalah **akar bobot**, bukan
bobot itu sendiri.

Jarak Euclidean kuadrat antara dua mahasiswa **x** dan **y** dengan pengali
kolom aⱼ adalah:

```
d²(x, y) = Σ ( aⱼ · (xⱼ − yⱼ) )²  =  Σ aⱼ² · (xⱼ − yⱼ)²
```

Sumbangan setiap fitur terhadap jarak kuadrat karenanya sebanding dengan **aⱼ²**,
bukan aⱼ. Agar sumbangan fitur ke-j tepat sebesar bobot wⱼ yang diniatkan, maka
pengali harus ditetapkan:

```
aⱼ = √wⱼ        sehingga        aⱼ² = wⱼ
```

Bila pengali ditetapkan langsung sebesar wⱼ, sumbangan nyatanya menjadi wⱼ²
— blok bahasa yang diniatkan berbobot 0,20 akan merosot menjadi 0,04, dan
proporsi 45 : 35 : 20 tidak akan pernah tercapai. Rumusan lengkap tahap ini:

```
                xⱼ − μⱼ
Penskalaan:  zⱼ = ───────                  (StandardScaler, simpangan baku populasi)
                  σⱼ

Pembobotan:  x'ⱼ = zⱼ · √wⱼ
```

Matriks **x'** inilah yang menjadi masukan algoritma K-Means.

### Konsekuensi yang Perlu Disadari

Karena blok bahasa hanya beranggotakan satu fitur, **F8 menjadi fitur tunggal
paling berpengaruh** (bobot 0,20), sedangkan tiap fitur akademik hanya berbobot
0,1125. Ini adalah konsekuensi langsung dari struktur 4 : 3 : 1 pada pembagian
fitur, dan dinyatakan di sini agar tidak terbaca sebagai kelalaian perancangan.

### Kedudukan terhadap Larangan Metode

Pembobotan ini **bukan** penjumlahan berbobot untuk memeringkat mahasiswa
sebagaimana pada metode SAW atau WP. Perbedaannya mendasar:

| Aspek | SAW/WP (MCDM) | Pembobotan pada penelitian ini |
|---|---|---|
| Keluaran | Satu skor tunggal per alternatif | Tidak ada skor tunggal |
| Tujuan | Memeringkat alternatif dari terbaik | Mengelompokkan tanpa peringkat |
| Sifat | *Supervised* oleh preferensi pengambil keputusan | *Unsupervised* |
| Peran bobot | Menentukan nilai akhir alternatif | Menentukan proporsi sumbangan fitur terhadap **jarak** |

Algoritma tetap K-Means yang *unsupervised*; bobot hanya mengatur seberapa besar
tiap blok memengaruhi jarak antar-mahasiswa. Bobot yang dipakai pada setiap
eksekusi **dibekukan ke basis data**, sehingga hasil lama tetap dapat ditafsirkan
dengan benar apabila kebijakan bobot kelak direvisi.
