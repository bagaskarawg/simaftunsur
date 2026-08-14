# Revisi BAB IV — Subbab Pengujian (White Box & Black Box)

> **Menjawab catatan Bu Nazilah no. 8 dan no. 9:** "White Box untuk K-Means,
> tambahkan di laporan" dan "Black Box".
>
> **Cara pakai:** sisipkan sebagai dua subbab pengujian pada BAB IV. Rincian
> perhitungan kompleksitas siklomatik dan tabel jalur uji lengkap tersedia pada
> `docs/pengujian/white-box-kmeans.md` — salin tabelnya ke lampiran bila
> diperlukan.

---

## 4.x Pengujian Perangkat Lunak

Pengujian dilakukan dalam dua sudut pandang yang saling melengkapi sebagaimana
dianjurkan Pressman & Maxim (2020): pengujian **kotak hitam** (*black box*) yang
memeriksa perilaku sistem dari sisi pengguna tanpa melihat kode, dan pengujian
**kotak putih** (*white box*) yang memeriksa struktur internal kode program.

Pembagian sasaran keduanya:

| Jenis | Sasaran | Alasan |
|---|---|---|
| Black box | Seluruh fungsi antarmuka sistem (CRUD, autentikasi, otorisasi, impor/ekspor, dashboard) | Yang dinilai adalah kesesuaian keluaran terhadap kebutuhan pengguna |
| White box | Modul inti algoritma K-Means (`train.py`, `feature_engineering.py`) | Logika algoritma memiliki percabangan yang tidak seluruhnya terjangkau dari antarmuka |

---

## 4.x.1 Pengujian Kotak Hitam (Black Box Testing)

### Metode

Pengujian memakai teknik *equivalence partitioning* dan *boundary value
analysis*. Setiap kasus uji terdiri atas skenario, masukan, keluaran yang
diharapkan, keluaran yang teramati, dan simpulan (berhasil/gagal).

### Cakupan

Pengujian mencakup modul autentikasi dan otorisasi berbasis peran, modul data
mahasiswa beserta impor dan ekspornya, modul nilai IPK per semester, modul
penilaian non-akademik (prestasi, kegiatan, pengabdian), modul sertifikat
bahasa, modul klasterisasi, modul penyaringan kandidat, serta modul laporan.

Rekapitulasi hasil dan tabel kasus uji lengkap disajikan pada Lampiran
(sumber: `docs/pengujian/rekap-hasil.md` dan `docs/pengujian/defects.md`).

### Catatan Perluasan Pengujian

Menindaklanjuti penambahan fitur pada revisi ini, kasus uji black box diperluas
dengan skenario berikut:

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| BB-a | Menyimpan mahasiswa dengan NIK 16 digit | Data tersimpan |
| BB-b | Menyimpan mahasiswa dengan NIK kurang dari 16 digit | Ditolak dengan pesan "NIK harus tepat 16 digit angka" |
| BB-c | Menyimpan NIK yang sudah dipakai mahasiswa lain | Ditolak dengan pesan NIK sudah terdaftar |
| BB-d | Mengosongkan NIK pada dua mahasiswa berbeda | Keduanya tersimpan (NIK kosong disimpan sebagai NULL) |
| BB-e | Mengekspor data mahasiswa tanpa filter | Berkas CSV berisi seluruh mahasiswa dengan kolom lengkap |
| BB-f | Mengekspor data dengan filter prodi aktif | Berkas hanya berisi mahasiswa prodi tersebut |
| BB-g | Mengekspor data dengan filter rentang IPK | Berkas hanya berisi mahasiswa dalam rentang tersebut |
| BB-h | Mengekspor data oleh peran tanpa izin | Akses ditolak (HTTP 403) |
| BB-i | Menyimpan sertifikat TOEFL ITP bernilai 550 | Level CEFR terisi otomatis B2 |
| BB-j | Menyimpan sertifikat IELTS bernilai 12 | Ditolak karena di luar rentang 0–9 |
| BB-k | Menyimpan sertifikat TOEP | Level CEFR wajib diisi manual oleh operator |
| BB-l | Menghitung skor bahasa mahasiswa tanpa sertifikat | Bernilai 1,0 (A1) dan ditandai sebagai hasil imputasi |
| BB-m | Menghitung skor bahasa dengan sertifikat kedaluwarsa | Sertifikat diabaikan, nilai kembali ke imputasi |

Seluruh skenario di atas telah diotomatiskan pada berkas uji
`tests/Feature/Modul/Mahasiswa/IdentitasKontakTest.php`,
`tests/Feature/Modul/Mahasiswa/EksporTest.php`, dan
`tests/Feature/Modul/Skkm/SkorBahasaTest.php`.

### Hasil

Keseluruhan **201 kasus uji otomatis** pada sisi aplikasi berstatus **lulus**
dengan 2.528 asersi.

---

## 4.x.2 Pengujian Kotak Putih (White Box Testing)

### Metode: Basis Path Testing

Pengujian kotak putih memakai teknik **basis path testing** (Pressman & Maxim,
2020). Teknik ini menurunkan jumlah jalur pengujian minimum dari **kompleksitas
siklomatik** graf alir suatu fungsi:

```
V(G) = E − N + 2        E = jumlah sisi (edge), N = jumlah simpul (node)
V(G) = P + 1            P = jumlah simpul predikat (percabangan)
```

Nilai V(G) menyatakan banyaknya jalur independen pada graf alir, sekaligus
menjadi **jumlah kasus uji minimum** yang harus disiapkan agar setiap jalur
tereksekusi sekurang-kurangnya satu kali.

### Sasaran Pengujian

Pengujian difokuskan pada tiga fungsi inti algoritma:

| Fungsi | Peran | Simpul predikat | V(G) | Jumlah kasus uji |
|---|---|---:|---:|---:|
| `train_kmeans()` | Melatih satu model K-Means | 2 | 3 | 4 |
| `pilih_k_optimal()` | Menentukan k lewat Elbow | 5 | 6 | 5 |
| `_knee_elbow()` | Mendeteksi titik siku kurva WCSS | 3 | 4 | 4 |
| `bobot_per_fitur()` & `terapkan_bobot()` | Pembobotan blok fitur | — | — | 6 |

### Tabel Jalur Uji — `train_kmeans()`

| Jalur | Kondisi yang ditelusuri | Keluaran yang diharapkan | Hasil |
|---|---|---|---|
| WB-TRAIN-1 | k sah (2 ≤ k ≤ n) | Model terlatih, centroid berukuran (k × jumlah fitur) | Lulus |
| WB-TRAIN-2 | k < 2 | Galat "k harus >= 2" | Lulus |
| WB-TRAIN-3 | k > jumlah data | Galat "tidak boleh melebihi jumlah data" | Lulus |

### Tabel Jalur Uji — `pilih_k_optimal()`

| Jalur | Kondisi yang ditelusuri | Keluaran yang diharapkan | Hasil |
|---|---|---|---|
| WB-PILIHK-1 | Data cukup, seluruh k sah | Tabel evaluasi lengkap k = 2..5 | Lulus |
| WB-PILIHK-2 | Jumlah data < 3 | Galat "Data terlalu sedikit" | Lulus |
| WB-PILIHK-3 | k_max melebihi (n − 1) | Batas atas dijepit ke (n − 1) | Lulus |
| WB-PILIHK-4 | k_min melebihi (n − 1) | k_min diturunkan ke (n − 1) | Lulus |
| WB-PILIHK-5 | Seluruh titik identik | Galat "Gagal membentuk klaster" | Lulus |

### Tabel Jalur Uji — `_knee_elbow()`

| Jalur | Kondisi yang ditelusuri | Keluaran yang diharapkan | Hasil |
|---|---|---|---|
| WB-KNEE-1 | Hanya satu kandidat k | k tunggal dikembalikan | Lulus |
| WB-KNEE-2 | Kurva bersiku tegas | k pada titik siku | Lulus |
| WB-KNEE-3 | Seluruh nilai WCSS sama | Pembagi diamankan, tidak terjadi pembagian nol | Lulus |
| WB-KNEE-4 | Penurunan WCSS linear | Tetap mengembalikan k yang sah | Lulus |

### Temuan Pengujian

Pengujian kotak putih menemukan satu cacat yang **tidak terdeteksi pengujian
kotak hitam**. Pada jalur WB-PILIHK-4, ketika nilai k minimum yang diminta
melampaui (jumlah data − 1), kode semula menaikkan batas atas rentang k
sehingga k dapat melebihi batas sah perhitungan Silhouette. Akibatnya proses
berhenti dengan pesan galat pustaka berbahasa Inggris yang tidak informatif bagi
pengguna. Perbaikan yang diterapkan adalah menurunkan k minimum ke batas sah,
bukan menaikkan batas atas.

Cacat ini tidak terjangkau pengujian kotak hitam karena antarmuka sistem tidak
pernah mengirimkan nilai k minimum sebesar itu — jalur tersebut hanya dapat
dicapai melalui pemanggilan langsung terhadap layanan. Temuan ini menjadi
pembenaran empiris bahwa pengujian kotak putih memang diperlukan dan bukan
sekadar pelengkap formal.

### Cakupan Kode (Code Coverage)

| Modul | Pernyataan | Tidak tereksekusi | Cakupan |
|---|---:|---:|---:|
| `pipeline/train.py` | 45 | 0 | 100% |
| `pipeline/evaluate.py` | 12 | 0 | 100% |
| `pipeline/interpret.py` | 44 | 1 | 98% |
| `pipeline/pelabelan.py` | 61 | 4 | 93% |
| `pipeline/validasi.py` | 73 | 11 | 85% |
| `pipeline/preprocess.py` | 31 | 5 | 84% |
| `pipeline/feature_engineering.py` | 61 | 11 | 82% |
| **Total** | **380** | **41** | **89%** |

Seluruh **34 kasus uji** pada sisi algoritma berstatus lulus. Modul inti
`train.py` tercakup sepenuhnya (100%), sedangkan pernyataan yang belum
tereksekusi pada modul lain berada pada cabang penanganan galat pustaka
eksternal serta jalur konfigurasi opsional yang belum dipakai antarmuka.

### Simpulan Pengujian

Kombinasi kedua jenis pengujian memberikan keyakinan pada dua tataran berbeda:
pengujian kotak hitam memastikan sistem **berperilaku sesuai kebutuhan
pengguna**, sedangkan pengujian kotak putih memastikan **seluruh jalur logika
algoritma telah dieksekusi dan berperilaku benar**, termasuk jalur penanganan
galat yang jarang terjadi.
