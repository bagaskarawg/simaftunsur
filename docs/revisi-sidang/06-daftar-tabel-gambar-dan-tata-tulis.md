# Daftar Tabel, Daftar Gambar, dan Perbaikan Tata Tulis

> **Menjawab catatan:**
> - Bu Nazilah no. 11 — "Daftar Tabel dan Daftar Gambar, pastikan."
> - Pak Hasbu no. 2 dan no. 3 — "Hasil cetakan, kurang enter" dan "Gambar
>   diperbesar."
> - Pak Tarmin no. 4 — "Caption dan tata tulis, penjelasan, dll."

---

## 1. Daftar Gambar — Berkas yang Tersedia

Seluruh gambar telah dirender ulang pada **150 dpi** (sebelumnya 96 dpi) agar
tetap tajam saat diperbesar dan dicetak. Berkas berada di `docs/gambar/`.

### BAB III — Perancangan

| Usulan nomor | Judul gambar | Berkas |
|---|---|---|
| Gambar 3.1 | Rangkuman model SIMAFTUNSUR | `Model-Ringkas-SIMAFTUNSUR.png` |
| Gambar 3.2 | Proses bisnis yang sedang berjalan | `proses-berjalan.png` |
| Gambar 3.3 | Use case diagram SIMAFTUNSUR | `UC-SIMAFTUNSUR.png` |
| Gambar 3.4 | Use case diagram modul klasterisasi | `UC-Klasterisasi.png` |
| Gambar 3.5 | Activity diagram masuk (login) | `AD-01-Masuk-Login.png` |
| Gambar 3.6 | Activity diagram kelola data mahasiswa | `AD-02-Kelola-Data-Mahasiswa.png` |
| Gambar 3.7 | Activity diagram impor IPK massal | `AD-03-Impor-IPK-Massal.png` |
| Gambar 3.8 | Activity diagram klasterisasi K-Means | `AD-04-Klasterisasi-K-Means.png` |
| Gambar 3.9 | Sequence diagram integrasi Laravel–Python | `Integrasi-Laravel-Python-Sequence.png` |
| Gambar 3.10 | Class diagram modul fokus penelitian | `Class-Fokus.png` |
| Gambar 3.11 | Entity relationship diagram | `ERD-Lengkap.png` |
| Gambar 3.12 | Flowchart alur utama klasterisasi | `FC-01-Utama-Klasterisasi.png` |
| Gambar 3.13 | Flowchart iterasi K-Means dan jarak Euclidean | `FC-02-KMeans-Euclidean.png` |
| Gambar 3.14 | Flowchart perhitungan Elbow (WCSS) | `FC-03-Elbow.png` |
| Gambar 3.15 | Flowchart perhitungan Silhouette Coefficient | `FC-04-Silhouette.png` |
| Gambar 3.16 | Flowchart perhitungan Davies-Bouldin Index | `FC-05-Davies-Bouldin.png` |
| Gambar 3.17 | Flowchart validasi lanjutan klaster | `FC-06-Validasi-Klaster.png` |
| Gambar 3.18 | Deployment diagram | `SIMAFTUNSUR-Deployment.png` |
| Gambar 3.19–3.28 | Rancangan antarmuka (wireframe) | `WF-01` s.d. `WF-10` |

### Lampiran

| Judul gambar | Berkas |
|---|---|
| Class diagram modul pendukung | `Class-Pendukung.png` |
| ERD peta ringkas | `ERD-00-Peta-Ringkas.png` |
| ERD inti data mahasiswa | `ERD-01-Inti-Data-Mahasiswa.png` |
| ERD klasterisasi | `ERD-02-Klasterisasi.png` |
| ERD prestasi dan SKKM | `ERD-03-Prestasi-SKKM.png` |
| ERD beasiswa dan KKN | `ERD-04-Beasiswa-KKN.png` |
| ERD pendukung sistem | `ERD-05-Pendukung-Sistem.png` |

> **Gambar BAB IV** (grafik Elbow, grafik Silhouette per-k, sebaran PCA, tangkapan
> layar dasbor) baru dapat difinalkan setelah klasterisasi dijalankan ulang
> dengan delapan fitur berbobot. Sisipkan nomornya melanjutkan penomoran BAB IV.

---

## 2. Daftar Tabel — Yang Perlu Dipastikan

| Usulan nomor | Judul tabel | Status |
|---|---|---|
| Tabel 3.1 | Rubrik poin prestasi/kejuaraan (fitur F5) | **Dipindah dari BAB II** |
| Tabel 3.2 | Rubrik poin kegiatan dan organisasi (fitur F6) | **Dipindah dari BAB II** |
| Tabel 3.3 | Rubrik poin pengabdian dan hibah (fitur F7) | **Dipindah dari BAB II** |
| Tabel 3.4 | Pemetaan skor tes bahasa ke level CEFR (fitur F8) | **Baru** |
| Tabel 3.5 | Daftar delapan fitur klasterisasi | **Baru** |
| Tabel 3.6 | Bobot blok fitur dan bobot tiap fitur | **Baru** |
| Tabel 3.7 | Contoh perhitungan nilai fitur F8 | **Baru** |
| Tabel 4.x | Tabel evaluasi per-k (WCSS, Silhouette, DBI) | Perlu dihitung ulang |
| Tabel 4.x | Karakteristik centroid tiap klaster | Perlu dihitung ulang |
| Tabel 4.x | Hasil uji stabilitas bootstrap-Jaccard | Perlu dihitung ulang |
| Tabel 4.x | Hasil uji beda Kruskal-Wallis | Perlu dihitung ulang |
| Tabel 4.x | Kasus uji kotak hitam | Diperluas (lihat berkas 04) |
| Tabel 4.x | Jalur uji kotak putih dan cakupan kode | **Baru** |

> **Penting.** Tabel data emas standardisasi pada BAB III (yang semula bernomor
> 3.5 dan 3.6 pada naskah lama) menampilkan perhitungan **tanpa pembobotan**.
> Pertahankan demikian, namun **tambahkan satu kalimat penjelas** bahwa tabel
> tersebut memperagakan tahap penskalaan saja, dan pembobotan diterapkan setelah
> tahap tersebut. Tanpa kalimat itu, pembaca akan menganggap angka pada tabel
> adalah masukan langsung K-Means, padahal bukan.

---

## 3. Aturan Caption dan Penomoran

Menindaklanjuti catatan Pak Tarmin:

1. **Caption gambar diletakkan di BAWAH gambar**, rata tengah, format:
   `Gambar 3.1 Rangkuman model SIMAFTUNSUR`
2. **Caption tabel diletakkan di ATAS tabel**, rata tengah, format:
   `Tabel 3.1 Rubrik poin prestasi/kejuaraan (fitur F5)`
3. Penomoran memakai format `<nomor bab>.<urutan dalam bab>`, dimulai dari 1 pada
   setiap bab.
4. **Tidak ada titik** di akhir caption.
5. Setiap gambar dan tabel **wajib dirujuk di dalam teks** sebelum kemunculannya,
   misalnya "… sebagaimana disajikan pada Gambar 3.1." Gambar atau tabel yang
   tidak pernah dirujuk dalam teks harus dihapus atau dipindah ke lampiran.
6. Tabel yang terpotong antar-halaman wajib mengulang baris kepala tabel disertai
   keterangan `(lanjutan)` pada captionnya.
7. Sumber gambar atau tabel yang bukan olahan sendiri dicantumkan di bawahnya:
   `Sumber: Pressman & Maxim (2020)`. Untuk olahan sendiri, tulis
   `Sumber: Olahan peneliti (2026)`.

---

## 4. Perbaikan Tata Letak Hasil Cetakan

Menindaklanjuti catatan Pak Hasbu "hasil cetakan, kurang enter":

1. Beri **jarak satu baris kosong** sebelum dan sesudah setiap gambar, tabel,
   rumus, dan potongan kode agar tidak menempel pada paragraf.
2. Aktifkan opsi **"Keep with next"** pada baris caption sehingga caption tidak
   pernah terpisah dari objeknya saat pindah halaman.
3. Hindari gambar yang terpotong pindah halaman; bila gambar tinggi, letakkan
   pada halaman tersendiri atau ubah orientasi halaman menjadi lanskap.
4. Periksa **baris yatim dan piatu** (*widow/orphan*): jangan sampai satu baris
   paragraf tertinggal sendirian di ujung atau pangkal halaman.
5. Perbesar gambar hingga **lebar penuh area teks** untuk diagram padat seperti
   ERD, use case, dan flowchart. Bila teks di dalam gambar masih terlalu kecil,
   pecah gambar menjadi beberapa bagian (versi per modul sudah tersedia untuk
   ERD dan class diagram).
6. Pastikan **spasi dan indentasi paragraf seragam** di seluruh naskah — hasil
   penyalinan dari berkas lain kerap membawa format berbeda.

---

## 4a. Penentuan Orientasi Gambar Berukuran Besar

Diagram yang padat dicetak satu halaman penuh. Orientasinya ditentukan oleh
**rasio gambar** (lebar dibagi tinggi), bukan oleh selera tata letak. Halaman
naskah tetap **tegak** (*portrait*) sehingga nomor halaman, margin, dan kepala
halaman tidak berubah; yang diputar hanya objek gambarnya.

| Rasio gambar | Bentuk | Perlakuan cetak |
|---|---|---|
| Mendekati 1,41 | Mendatar | Putar gambar 90 derajat berlawanan arah jarum jam, muat satu halaman penuh |
| Mendekati 0,71 | Tegak | Biarkan tegak, perbesar hingga lebar penuh area teks |
| Lebih dari 2,0 | Sangat memanjang | Pecah menjadi beberapa gambar per modul |

Rasio gambar yang dipakai pada naskah ini:

| Gambar | Ukuran piksel | Rasio | Perlakuan |
|---|---|---|---|
| ERD Lengkap | 2624 x 1894 | 1,39 | Diputar 90 derajat, satu halaman penuh |
| Class Diagram Pendukung | 3367 x 1431 | 2,35 | Diputar 90 derajat, atau dipecah bila teks masih kecil |
| Class Diagram Fokus | 2523 x 2131 | 1,18 | Diputar 90 derajat, satu halaman penuh |
| Use Case Diagram Sistem | 2014 x 3288 | 0,61 | Tetap tegak, satu halaman penuh |
| Use Case Diagram Modul Fokus | 1287 x 1806 | 0,71 | Tetap tegak, lebar penuh area teks |
| Rangkuman Model | 1659 x 1643 | 1,01 | Tetap tegak, lebar penuh area teks |

Ketentuan tambahan bagi gambar yang diputar:

1. **Keterangan gambar ikut diputar** bersama gambarnya dan diletakkan pada sisi
   yang menjadi bagian bawah setelah diputar. Keterangan yang tetap mendatar
   sementara gambarnya terputar akan terbaca sebagai salah tata letak.
   Cara paling aman di Word: masukkan gambar dan keterangannya ke dalam satu
   **kotak teks**, lalu putar kotak teks tersebut.
2. **Arah putaran dibuat seragam** di seluruh naskah, yaitu berlawanan arah jarum
   jam, sehingga pembaca selalu memutar naskah ke arah yang sama.
3. **Nomor halaman tidak ikut diputar** karena orientasi halaman tetap tegak.
4. **Entri pada Daftar Gambar tetap mendatar** dan tidak terpengaruh putaran.

---

## 5. Daftar Periksa Sebelum Cetak

- [ ] Seluruh gambar dan tabel bernomor urut tanpa nomor yang terlewat
- [ ] Seluruh gambar dan tabel dirujuk dalam teks
- [ ] Daftar Gambar dan Daftar Tabel diperbarui otomatis (bukan diketik manual)
- [ ] Daftar Isi diperbarui setelah seluruh subbab baru disisipkan
- [ ] Rubrik SKKM tidak lagi muncul ganda di BAB II dan BAB III
- [ ] Angka hasil pada abstrak sudah diisi dari eksekusi terakhir
- [ ] Angka hasil pada BAB IV konsisten dengan angka pada abstrak dan simpulan
- [ ] Seluruh sitasi baru sudah masuk daftar pustaka
- [ ] Daftar pustaka terurut alfabetis dan bebas entri ganda
- [ ] Tidak ada sitasi terbitan sebelum 2015, kecuali standar normatif (OMG UML,
      ISO 5807) yang tahunnya mengikuti penetapan standar
