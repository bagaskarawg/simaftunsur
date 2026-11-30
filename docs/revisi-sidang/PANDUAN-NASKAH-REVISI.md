# Panduan Naskah Revisi Sidang

Berkas hasil revisi (naskah asli **tidak diubah**, hash-nya diverifikasi sama):

```
G:\My Drive\Kuliah\1. Tugas Akhir\3. Sidang\
  RANCANG BANGUN ... K-MEANS - REVISI SIDANG.docx   ← hasil revisi (track changes)
  RANCANG BANGUN ... K-MEANS.docx                   ← naskah asli, utuh
```

Semua perubahan isi tercatat sebagai **track changes** dengan nama penyunting
**"Revisi Sidang"** (±776 revisi), sehingga dapat ditinjau satu per satu.

## 1. Cara Meninjau

1. Buka berkas `... - REVISI SIDANG.docx`.
2. Tab **Review** → tampilan **All Markup** untuk melihat semua coretan dan sisipan.
3. Tombol **Next** / **Previous** (grup *Changes*) untuk melompat antar-perubahan.
   Klik **Reject** pada perubahan yang tidak disetujui.

## 2. Cara Menerima Semua Perubahan ("Accept All Changes")

1. Tab **Review** → grup **Changes** → klik panah kecil di bawah tombol **Accept**.
2. Pilih **Accept All Changes** (atau *Accept All Changes and Stop Tracking*).
3. Pastikan **Track Changes** dalam keadaan **mati** (tombolnya tidak menyala).
4. Tekan **Ctrl+A**, lalu **F9** → bila muncul dialog, pilih **Update entire table**
   (muncul tiga kali: Daftar Isi, Daftar Tabel, Daftar Gambar).
5. Simpan (**Ctrl+S**).

Setelah langkah ini tidak ada lagi warna/coretan; hasil cetak bersih.

**Kalau hanya ingin mencetak tanpa menerima perubahan:** tab Review → tampilan
**No Markup**, lalu di File → Print → Settings, hapus centang **Print Markup**.

## 3. Yang Diubah Langsung (tidak tercatat sebagai track changes)

Bagian ini bersifat format/penomoran, sehingga sengaja tidak dibuat revisi:

- **Penomoran caption** seluruh gambar dan tabel kini `<BAB>.<URUT>. Deskripsi`
  (mis. `Tabel 2.5. Elemen Use Case Diagram`), otomatis reset tiap bab.
- Field nomor bab ditambahkan pada judul BAB IV dan BAB V (sebelumnya tidak ada,
  sehingga caption BAB IV ikut bernomor 3.x).
- Daftar Isi, Daftar Tabel, dan Daftar Gambar sudah diperbarui.
- Enam sitasi Mendeley lama diubah menjadi teks biasa (isi sitasinya tetap) agar
  tidak tertimpa saat plugin Mendeley di-*refresh*.

## 4. Ringkasan Isi Revisi

| Bagian | Perubahan utama |
|---|---|
| Awal | ABSTRAK dan ABSTRACT baru (sebelumnya belum ada) |
| BAB I | 7 → 8 fitur berbobot 45/35/20; Elbow sebagai penentu k; batasan data simulasi; sistematika |
| BAB II | Teori pembobotan fitur, UML 2.5.1 (OMG), ERD, pedoman Pilmapres BPTI 2024 & CEFR; rubrik SKKM dipindah ke BAB III; sitasi diseragamkan "dkk." |
| BAB III | Subbab baru: Dasar Penetapan Indikator (8 fitur, rubrik F5–F7, skor bahasa F8, pembobotan) dan Rangkuman Model; diagram baru (UC sistem & fokus, AD-01..04, sequence, class, ERD); tabel penelusuran 30 use case × 28 kelas; flowchart FC-01..06; **simulasi manual dihitung ulang** dengan 8 fitur berbobot |
| BAB IV | Tangkapan layar baru (8 halaman, termasuk Sertifikat Bahasa); black box (KF + 13 kasus revisi); white box (basis path + cakupan kode 91%); hasil klasterisasi 8 fitur eksekusi #6, 30 Nov 2026 (k = 5, Silhouette 0,2923, DBI 1,2004, Jaccard 0,9551); catatan kritis F8; log defect D-05 & D-06; jumlah uji 251 |
| BAB V | Simpulan angka baru; 3 saran tambahan |
| Daftar Pustaka | 24 entri baru; total 48 entri |

## 5. Hasil Pemeriksaan Otomatis

- Sitasi ↔ daftar pustaka: **62 sitasi, 48 entri — tidak ada sitasi tanpa entri
  dan tidak ada entri yang tidak disitasi.**
- Tidak tersisa "et al.", "tujuh fitur", angka hasil lama, maupun rujukan silang yang
  belum terisi.
- Terbitan < 2015 yang dipertahankan sebagai sumber primer: Arthur & Vassilvitskii
  (2007) dan Hennig (2007).

## 6. Mohon Diperiksa Sendiri

1. **Tanggal Kata Pengantar** masih "Cianjur, 28 Juli 2026" — sesuaikan bila perlu.
2. **Sardjono (2023) dihapus** dari BAB II karena sumbernya tidak dapat ditemukan.
3. **Data simulasi.** Angka BAB IV, abstrak, dan simpulan berasal dari data simulasi
   dan sudah dinyatakan terbuka di naskah.
4. **Tabel CEFR TOEFL ITP** kini mengikuti ETS (2023): A1 310–342, A2 343–432,
   B1 433–542, B2 543–619, C1 620–677. Sertifikat tersimpan sudah dikonversi ulang
   (257 dari 259) dan klasterisasi dijalankan ulang (eksekusi #6).
5. **Bobot 45/35/20** bersumber dari Pedoman Pilmapres **2024** (seleksi wilayah dan
   seleksi awal nasional); edisi 2026 memakai 35/35/30. Sudah ditulis apa adanya.
6. Daftar pustaka diketik manual (bukan dari Mendeley), mengikuti format entri lama
   (tanpa huruf miring). Bila ingin diseragamkan miring sesuai APA, lakukan di Word.
7. Daftar Simbol belum memuat simbol *sequence diagram* (lifeline, pesan).
