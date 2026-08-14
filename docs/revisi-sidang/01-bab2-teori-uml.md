# Revisi BAB II — Landasan Teori Pemodelan Sistem

> **Menjawab catatan Bu Nazilah no. 5:** "OMG UML — Pressman atau apa?" dan
> "Teori masukkan UML (BAB II): Use Case, Activity, Sequence, Class, ERD".
>
> **Cara pakai:** sisipkan sebagai subbab baru pada BAB II, ditempatkan SEBELUM
> subbab metode pengembangan perangkat lunak. Nomor subbab menyesuaikan naskah.

---

## 2.x Unified Modeling Language (UML)

### 2.x.1 Definisi dan Otoritas Standar

*Unified Modeling Language* (UML) adalah bahasa pemodelan visual berorientasi
objek yang dibakukan oleh **Object Management Group (OMG)**. Versi yang dirujuk
dalam penelitian ini adalah **UML versi 2.5.1** yang ditetapkan OMG pada
Desember 2017 dan hingga saat penelitian dilaksanakan masih berstatus sebagai
spesifikasi formal terkini.

Perlu ditegaskan pembagian kewenangan rujukan yang dipakai dalam laporan ini,
karena keduanya sering tertukar:

| Aspek | Rujukan | Peran |
|---|---|---|
| **Notasi diagram** (bentuk simbol, arti relasi, aturan penggambaran) | OMG (2017), *Unified Modeling Language Specification* v2.5.1 | Sumber normatif — menentukan benar/salahnya notasi |
| **Proses rekayasa perangkat lunak** (tahapan, kapan diagram dibuat, kaitannya dengan Waterfall) | Pressman & Maxim (2020), *Software Engineering: A Practitioner's Approach* (edisi ke-9) | Sumber metodologis — menentukan alur kerja |
| **Pemodelan basis data (ERD)** | Elmasri & Navathe (2016); Connolly & Begg (2015) | ERD **bukan** bagian UML; notasi kaki-gagak berasal dari *Information Engineering* |

Dengan kata lain, **notasi mengikuti OMG, prosesnya mengikuti Pressman**, dan
**ERD memakai rujukan tersendiri di luar UML**. Penegasan ini penting agar tidak
terjadi kekeliruan yang lazim, yaitu menyebut ERD sebagai salah satu diagram UML.

### 2.x.2 Klasifikasi Diagram UML 2.5.1

UML 2.5.1 membagi empat belas jenis diagram ke dalam dua kelompok besar:

1. **Diagram struktur** (*structure diagram*) — menggambarkan susunan statis
   sistem: *class*, *object*, *component*, *composite structure*, *deployment*,
   *package*, dan *profile diagram*.
2. **Diagram perilaku** (*behavior diagram*) — menggambarkan dinamika sistem:
   *use case*, *activity*, *state machine*, dan *interaction diagram* (terdiri
   atas *sequence*, *communication*, *interaction overview*, dan *timing*).

Penelitian ini memakai empat diagram UML — *use case*, *activity*, *sequence*,
dan *class* — ditambah ERD sebagai model basis data. Pemilihan empat diagram ini
mengikuti anjuran Pressman & Maxim (2020) bahwa pemodelan sebaiknya dibatasi
pada diagram yang benar-benar dipakai untuk membangun sistem, bukan menggambar
seluruh jenis diagram yang tersedia.

### 2.x.3 Use Case Diagram

*Use case diagram* menggambarkan **fungsionalitas sistem dari sudut pandang
pengguna**, bukan dari sudut pandang internal program. Diagram ini menjawab
pertanyaan "siapa dapat melakukan apa", bukan "bagaimana sistem melakukannya".

Elemen utamanya:

| Elemen | Notasi | Makna |
|---|---|---|
| Aktor (*actor*) | Gambar orang bertongkat | Peran yang berinteraksi dengan sistem; berada **di luar** batas sistem |
| Use case | Elips | Satu satuan fungsi yang memberi nilai teramati bagi aktor |
| Batas sistem (*subject/system boundary*) | Persegi panjang | Cakupan sistem yang dibangun |
| Asosiasi | Garis lurus | Keterlibatan aktor pada suatu use case |
| `<<include>>` | Panah putus-putus | Use case sumber **selalu** memanggil use case tujuan |
| `<<extend>>` | Panah putus-putus | Use case tujuan **dapat** diperluas oleh use case sumber pada kondisi tertentu |
| Generalisasi aktor | Panah segitiga kosong | Aktor khusus mewarisi seluruh use case aktor umum |

Menurut spesifikasi OMG (2017), aktor **wajib** digambarkan di luar batas sistem
karena aktor bukan bagian dari sistem yang dibangun. Penamaan use case memakai
**kata kerja aktif** yang menyatakan tujuan pengguna (mis. "Menjalankan
Klasterisasi K-Means"), bukan nama menu atau nama tabel basis data.

### 2.x.4 Activity Diagram

*Activity diagram* memodelkan **alur kerja atau alur proses**, termasuk urutan
langkah, percabangan keputusan, serta langkah yang berjalan bersamaan. Diagram
ini sepadan dengan diagram alir (*flowchart*) namun dengan notasi baku UML dan
kemampuan menggambarkan pembagian tanggung jawab antar-pelaku.

| Elemen | Notasi | Makna |
|---|---|---|
| *Initial node* | Lingkaran penuh | Titik awal alur |
| *Action* | Persegi panjang sudut membulat | Satu langkah aktivitas |
| *Decision / merge node* | Belah ketupat | Percabangan bersyarat / penyatuan kembali |
| *Fork / join* | Batang tebal | Pemecahan dan penyatuan alur paralel |
| *Activity final node* | Lingkaran bermata | Titik akhir alur |
| *Partition* (*swimlane*) | Kolom berlabel | Pemisahan tanggung jawab antar-pelaku atau antar-subsistem |

Penjaga (*guard*) pada percabangan ditulis di dalam kurung siku, misalnya
`[Ya]` dan `[Tidak]`. Seluruh activity diagram pada laporan ini memakai
*swimlane* untuk memisahkan tanggung jawab **Pengguna**, **Sistem (Laravel)**,
dan **Layanan Python (scikit-learn)**.

### 2.x.5 Sequence Diagram

*Sequence diagram* menggambarkan **interaksi antar-objek terhadap waktu**.
Waktu berjalan dari atas ke bawah, sedangkan objek yang berinteraksi disusun
dari kiri ke kanan.

| Elemen | Notasi | Makna |
|---|---|---|
| *Lifeline* | Garis putus-putus vertikal | Keberadaan objek sepanjang waktu |
| *Execution occurrence* | Persegi panjang tipis pada lifeline | Rentang waktu objek sedang aktif memproses |
| Pesan sinkron | Panah kepala penuh | Pemanggil menunggu balasan |
| Pesan balasan | Panah putus-putus | Nilai yang dikembalikan |
| *Combined fragment* (`alt`, `opt`, `loop`) | Bingkai berlabel | Percabangan, opsional, dan perulangan |

Diagram ini dipakai pada penelitian ini untuk memodelkan **integrasi Laravel
dengan layanan Python** melalui REST API, karena justru pada titik integrasi
itulah urutan pemanggilan dan penanganan kegagalan perlu ditampilkan eksplisit.

### 2.x.6 Class Diagram

*Class diagram* menggambarkan **struktur statis** sistem berupa kelas, atribut,
operasi, dan relasi antar-kelas. Satu kelas digambar sebagai persegi panjang
bersekat tiga: nama kelas, daftar atribut, dan daftar operasi.

Penanda visibilitas menurut OMG (2017): `+` publik, `-` privat, `#` terproteksi,
dan `~` sepaket. Relasi antar-kelas yang dipakai pada laporan ini:

| Relasi | Notasi | Makna |
|---|---|---|
| Asosiasi | Garis lurus dengan multiplisitas | Keterhubungan antar-kelas, mis. `1` ke `0..*` |
| Agregasi | Belah ketupat kosong | Hubungan "bagian dari" yang bagiannya dapat berdiri sendiri |
| Komposisi | Belah ketupat penuh | Hubungan "bagian dari" yang bagiannya ikut terhapus |
| Generalisasi | Panah segitiga kosong | Pewarisan |
| Dependensi | Panah putus-putus | Ketergantungan pemakaian (`<<use>>`) |

Sesuai catatan penguji, class diagram pada laporan ini **dibatasi pada atribut
dan operasi yang benar-benar diimplementasikan** pada kode sumber, bukan atribut
yang bersifat asumsi perancangan.

### 2.x.7 Entity Relationship Diagram (ERD)

ERD memodelkan struktur data pada tataran konseptual dan logis. Sekali lagi
perlu ditegaskan: **ERD bukan diagram UML**, melainkan model data yang
diperkenalkan Chen dan dikembangkan dalam literatur basis data (Elmasri &
Navathe, 2016; Connolly & Begg, 2015).

Notasi yang dipakai pada laporan ini adalah **kaki gagak** (*crow's foot*):

| Notasi | Kardinalitas | Bacaan |
|---|---|---|
| `||` | Tepat satu | satu dan hanya satu |
| `o|` | Nol atau satu | opsional, maksimum satu |
| `|<` | Satu atau banyak | minimal satu |
| `o<` | Nol atau banyak | opsional, boleh banyak |

Penanda kunci yang dipakai konsisten di seluruh ERD laporan ini:

- **PK** (*Primary Key*) — kunci utama, pengenal unik satu baris.
- **FK** (*Foreign Key*) — kunci tamu, merujuk PK entitas lain; menjadi dasar
  penggambaran garis relasi.
- **UK** (*Unique Key*) — atribut bernilai unik namun bukan kunci utama, mis.
  `npm` dan `nik` pada entitas `mahasiswa`.
- Tanda `*` di depan nama atribut menyatakan atribut **wajib** (*NOT NULL*).

Setiap garis relasi pada ERD laporan ini diberi nama batasan kunci tamunya
(mis. `fk_ipk_mhs`) sehingga pembaca dapat menelusuri langsung pasangan
PK–FK yang membentuk relasi tersebut.

---

## Daftar Rujukan Baru untuk Bagian Ini

Tambahkan entri berikut ke daftar pustaka (seluruhnya memenuhi ketentuan terbit
≥ 2015, kecuali spesifikasi OMG yang merupakan **standar normatif** sehingga
tahun terbitnya mengikuti tahun penetapan standar):

1. Object Management Group. (2017). *OMG Unified Modeling Language (OMG UML),
   Version 2.5.1*. Object Management Group.
2. Pressman, R. S., & Maxim, B. R. (2020). *Software Engineering: A
   Practitioner's Approach* (9th ed.). McGraw-Hill Education.
3. Elmasri, R., & Navathe, S. B. (2016). *Fundamentals of Database Systems*
   (7th ed.). Pearson.
4. Connolly, T., & Begg, C. (2015). *Database Systems: A Practical Approach to
   Design, Implementation, and Management* (6th ed.). Pearson.

---

## Catatan Penempatan Gambar

| Gambar | Berkas | Ditempatkan pada |
|---|---|---|
| Use Case Diagram SIMAFTUNSUR | `docs/gambar/UC-SIMAFTUNSUR.png` | BAB III, subbab perancangan |
| Use Case Modul Klasterisasi | `docs/gambar/UC-Klasterisasi.png` | BAB III, subbab perancangan |
| Class Diagram (fokus) | `docs/gambar/Class-Fokus.png` | BAB III, subbab perancangan |
| Class Diagram (pendukung) | `docs/gambar/Class-Pendukung.png` | Lampiran |
| ERD utuh | `docs/gambar/ERD-Lengkap.png` | BAB III, subbab perancangan basis data |
| ERD per modul | `docs/gambar/ERD-01..05*.png` | Lampiran |
| Sequence integrasi | `docs/gambar/Integrasi-Laravel-Python-Sequence.png` | BAB III |
| Activity diagram | `docs/gambar/AD-01..04*.png` | BAB III |

Seluruh gambar telah dirender ulang pada **150 dpi** (sebelumnya 96 dpi)
menindaklanjuti catatan Pak Hasbu agar gambar diperbesar dan teksnya tetap tajam
saat dicetak.
