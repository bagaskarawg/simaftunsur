# Revisi Naskah Pasca-Sidang — 14 Agustus 2026

Kumpulan naskah revisi yang menindaklanjuti catatan tiga penguji pada sidang
Tugas Akhir. **Naskah asli (.docx) tidak disentuh sama sekali** — berkas di sini
adalah bahan yang disalin sendiri oleh penulis ke naskahnya.

## Daftar Berkas

| Berkas | Isi | Menjawab catatan |
|---|---|---|
| `RINGKASAN-PERUBAHAN-LAPORAN.md` | **Mulai dari sini** — daftar periksa perubahan per bab yang harus dilakukan pada naskah | Semua |
| `01-bab2-teori-uml.md` | Landasan teori UML 2.5.1, use case, activity, sequence, class, dan ERD; penegasan rujukan OMG vs Pressman | Bu Nazilah no. 5 |
| `02-bab3-dasar-penilaian-dan-fitur.md` | Rubrik SKKM dipindah ke BAB III, dasar penetapan poin, konversi CEFR, dan pembobotan 45/35/20 | Bu Nazilah no. 3 & 4; Pak Hasbu no. 1 & 4; Pak Tarmin no. 2 & 3 |
| `03-bab3-rangkuman-model-dan-flowchart.md` | Gambar rangkuman model beserta deskripsinya, dan penjelasan flowchart K-Means | Bu Nazilah no. 1 & 2 |
| `09-bab3-penelusuran-usecase-kelas.md` | Penegasan cakupan use case vs class diagram dan tabel penelusuran use case terhadap kelas | Bu Nazilah (catatan lisan: use case sedikit vs class diagram banyak) |
| `04-bab4-pengujian.md` | Subbab pengujian kotak hitam dan kotak putih beserta tabel jalur uji | Bu Nazilah no. 8 & 9 |
| `05-abstrak-id-en.md` | Abstrak Bahasa Indonesia dan Bahasa Inggris | Bu Nazilah no. 10 |
| `06-daftar-tabel-gambar-dan-tata-tulis.md` | Daftar gambar dan tabel, aturan caption, perbaikan tata letak cetak | Bu Nazilah no. 11; Pak Hasbu no. 2 & 3; Pak Tarmin no. 4 |
| `07-hki-deskripsi-ciptaan.md` | Draf deskripsi ciptaan untuk pendaftaran hak cipta | Pak Tarmin no. 1 |
| `08-bab4-hasil-klasterisasi.md` | Hasil eksekusi ulang 8 fitur berbobot: tabel per-k, metrik, karakteristik 5 klaster — **data masih simulasi** | — |
| `Revisi-Sidang-SIMAFTUNSUR.docx` | Gabungan seluruh berkas di atas dalam satu dokumen Word | — |
| `docx/*.docx` | **Satu berkas Word per bagian** — buka yang diperlukan, salin isinya | — |

## Cara Menyalin ke Naskah

**Salin dari berkas `.docx`, jangan dari `.md`.** Berkas Markdown adalah sumber
penyuntingan; menyalin darinya akan membawa tanda baca mentah (`**`, `|`, `#`)
dan merusak tata letak naskah.

Berkas Word sudah disiapkan mengikuti kelaziman naskah TA: **Times New Roman 12,
spasi 1,5, paragraf rata kiri-kanan**, tabel bergaris dengan huruf 10. Dengan
begitu hasil tempel tidak mengacaukan format naskah tujuan.

| Perlu menyalin | Buka berkas |
|---|---|
| Landasan teori UML (BAB II) | `docx/BAB-II-Landasan-Teori-UML.docx` |
| Rubrik, konversi CEFR, pembobotan (BAB III) | `docx/BAB-III-Dasar-Penilaian-dan-Fitur.docx` |
| Rangkuman model & flowchart (BAB III) | `docx/BAB-III-Rangkuman-Model-dan-Flowchart.docx` |
| Penelusuran use case & class diagram (BAB III) | `docx/BAB-III-Penelusuran-Use-Case-dan-Kelas.docx` |
| Pengujian kotak hitam & kotak putih (BAB IV) | `docx/BAB-IV-Pengujian-White-Box-dan-Black-Box.docx` |
| Hasil klasterisasi & analisis sensitivitas (BAB IV) | `docx/BAB-IV-Hasil-Klasterisasi.docx` |
| Abstrak dwibahasa | `docx/Abstrak-Indonesia-dan-Inggris.docx` |
| Daftar tabel/gambar & aturan tata tulis | `docx/Daftar-Tabel-Gambar-dan-Tata-Tulis.docx` |
| Draf pendaftaran hak cipta | `docx/Draf-Deskripsi-Ciptaan-HKI.docx` |

Paragraf bertanda **[CATATAN EDITOR — JANGAN DISALIN KE NASKAH]** adalah petunjuk
pengerjaan untukmu, bukan isi naskah. Lewati saat menyalin.

Bila isi Markdown-nya diperbarui, bangkitkan ulang seluruh berkas Word dengan:

```
ml\.venv\Scripts\python.exe tools\buat-revisi-sidang-docx.py
```

Dokumen pengujian kotak putih yang lebih rinci (perhitungan kompleksitas
siklomatik dan pemetaan jalur) berada di `docs/pengujian/white-box-kmeans.md`.

## Perubahan Diagram yang Menyertai

| Diagram | Perubahan |
|---|---|
| Use case | Dashboard ditampilkan eksplisit; ditambah ekspor data mahasiswa dan sertifikat bahasa |
| Class | Atribut disesuaikan dengan kolom yang benar-benar ada; ditambah kelas SertifikatBahasa |
| ERD | Entitas `sertifikat_bahasa`, kolom NIK/alamat/telepon orang tua, dan kolom jejak pembobotan |
| FC-01 | Ditambah langkah pembobotan; keterangan pemilihan k dikoreksi menjadi Elbow |
| Model ringkas | Gambar baru: `docs/gambar/Model-Ringkas-SIMAFTUNSUR.png` |

Seluruh gambar dirender ulang pada 150 dpi. Untuk merender ulang:

```
powershell -ExecutionPolicy Bypass -File tools\render-gambar.ps1
powershell -ExecutionPolicy Bypass -File tools\render-flowchart.ps1
```

## Yang MASIH Harus Dikerjakan Sendiri

1. **Mengganti angka hasil dengan data RIIL.** Klasterisasi sudah dijalankan
   ulang dengan delapan fitur berbobot (hasilnya di berkas 08), tetapi datanya
   masih **simulasi seeder** karena berkas roster PMB tidak memuat IPK maupun
   catatan SKKM. Begitu data dari WD III masuk, jalankan ulang dan ganti seluruh
   angka pada BAB IV, abstrak, dan simpulan.
2. **Mengisi placeholder** bertanda kurung siku pada abstrak.
3. **Menambah nama Kategori Klaster.** k terpilih = 5 sedangkan katalog hanya
   memuat tiga nama, sehingga dua klaster bernama "Menengah (tingkat 2)" dan
   "(tingkat 3)" yang tidak informatif. Tambahkan lewat menu Kategori Klaster.
4. **Mengomunikasikan perubahan metode** (pembobotan blok dan fitur bahasa)
   kepada Pembimbing 1.
5. **Memastikan kebijakan HKI kampus** sebelum mengisi bagian pemegang hak pada
   draf deskripsi ciptaan.

Tabel konversi CEFR resmi untuk **TOEP** dan **ACEPT** belum diperoleh; sesuai
keputusan, level CEFR untuk kedua tes itu diisi manual oleh operator dan hal ini
sudah dinyatakan terbuka sebagai keterbatasan pada berkas 02.
