# BAB III — Kesesuaian Use Case Diagram dan Class Diagram

> **[CATATAN EDITOR — JANGAN DISALIN KE NASKAH]**
> Bagian ini menjawab catatan penguji (Ibu Nazilah): *"kenapa use case-nya hanya
> sedikit tetapi class diagram-nya banyak? Class diagram seharusnya
> mendeskripsikan atribut dari use case."*
>
> Sisipkan Subbab A sebagai paragraf pengantar sebelum Gambar Use Case Diagram,
> dan Tabel penelusuran sesudah Class Diagram. Ganti nomor gambar/tabel
> mengikuti penomoran naskah yang berlaku.

---

## A. Sudut Pandang Statis dan Sudut Pandang Perilaku

Unified Modeling Language membedakan dua sudut pandang pemodelan yang saling
melengkapi. *Use case diagram* termasuk **sudut pandang perilaku** (*behavioral
view*): diagram ini menyatakan apa saja layanan yang disediakan sistem bagi
aktor di luarnya, tanpa menjelaskan bagaimana layanan itu diwujudkan. Sebaliknya
*class diagram* termasuk **sudut pandang struktur** (*structural view*): diagram
ini menyatakan kelas, atribut, operasi, dan relasi antarkelas yang menyusun
sistem (Object Management Group, 2017).

Kedua sudut pandang tersebut tidak diturunkan satu terhadap yang lain melalui
aturan formal; sebuah kelas tidak dipetakan satu-satu terhadap sebuah use case,
dan sebaliknya. Meskipun demikian, keduanya wajib **konsisten pada cakupan yang
sama**: setiap use case harus dapat direalisasikan oleh sekumpulan kelas, dan
setiap kelas harus dapat ditelusuri kembali ke sekurang-kurangnya satu use case
yang melatarbelakangi keberadaannya. Pressman dan Maxim (2020) menyebut
keterhubungan ini sebagai dasar penelusuran kebutuhan (*requirements
traceability*): model perancangan harus dapat dilacak kembali ke model analisis
yang menurunkannya.

Atas dasar itu, perancangan SIMAFTUNSUR disajikan dalam dua tingkat cakupan yang
dinyatakan secara eksplisit:

1. **Cakupan sistem.** Seluruh perangkat lunak yang dibangun, mencakup modul data
   mahasiswa, klasterisasi, penilaian non-akademik, penyaringan kandidat,
   laporan, modul pendukung, dan administrasi sistem. Cakupan ini digambarkan
   pada Use Case Diagram sistem (Gambar 3.x) dan Class Diagram lengkap
   (Gambar 3.y dan 3.z).
2. **Cakupan fokus penelitian.** Bagian yang menjadi objek kajian ilmiah, yaitu
   pengelolaan data mahasiswa dan klasterisasi K-Means beserta dasbor hasilnya.
   Cakupan ini digambarkan pada Use Case Diagram modul fokus (Gambar 3.a) dan
   Class Diagram kelas fokus (Gambar 3.b).

Perbedaan jumlah elemen antardiagram semata-mata mengikuti perbedaan tingkat
cakupan tersebut, bukan ketidaksesuaian model. Agar hal ini terverifikasi dan
tidak bergantung pada penafsiran pembaca, kesesuaian keduanya dituangkan dalam
tabel penelusuran pada Tabel 3.n.

---

## B. Tabel Penelusuran Use Case terhadap Kelas

> **[CATATAN EDITOR]** Judul tabel yang disarankan:
> **Tabel 3.n Penelusuran Use Case terhadap Kelas Perancangan**
> Kelas yang dicetak tebal adalah kelas utama yang menjadi penanggung jawab
> use case; kelas lain berperan sebagai pendukung.

| No. | Use Case | Kelas yang Merealisasikan | Cakupan |
|---|---|---|---|
| 1 | Masuk (Login) | **Pengguna** | Sistem |
| 2 | Mereset Kata Sandi | **Pengguna** | Sistem |
| 3 | Keluar (Logout) | **Pengguna** | Sistem |
| 4 | Melihat Dashboard Beranda | **Mahasiswa**, KlasterisasiEksekusi, Prestasi | Sistem |
| 5 | Mengelola Profil Akun | **Pengguna** | Sistem |
| 6 | Melihat Data Mahasiswa | **Mahasiswa**, ProgramStudi, NilaiIpkSemester | Fokus |
| 7 | Mengelola Data Mahasiswa | **Mahasiswa**, ProgramStudi | Fokus |
| 8 | Mengimpor Data Mahasiswa (Excel) | **Mahasiswa**, ProgramStudi | Fokus |
| 9 | Mengekspor Data Mahasiswa (CSV/PDF) | **Mahasiswa**, SertifikatBahasa, Prestasi, KegiatanKemahasiswaan, PengabdianHibah | Fokus |
| 10 | Mengelola Nilai IPK per Semester | **NilaiIpkSemester**, Mahasiswa | Fokus |
| 11 | Mengimpor IPK Massal (Excel) | **NilaiIpkSemester**, Mahasiswa | Fokus |
| 12 | Mengelola Sertifikat Bahasa | **SertifikatBahasa**, Mahasiswa | Fokus |
| 13 | Menjalankan Klasterisasi K-Means | **KlasterisasiService**, **KlasterisasiEksekusi**, KlasterisasiKlaster, KlasterisasiAnggota, KlasterisasiKategori, Mahasiswa, NilaiIpkSemester, SertifikatBahasa, Prestasi, KegiatanKemahasiswaan, PengabdianHibah | Fokus |
| 14 | Melihat Dashboard Hasil Klasterisasi | **KlasterisasiEksekusi**, KlasterisasiKlaster | Fokus |
| 15 | Melihat Detail Klaster | **KlasterisasiKlaster**, KlasterisasiAnggota, Mahasiswa | Fokus |
| 16 | Mengelola Kategori Klaster | **KlasterisasiKategori** | Fokus |
| 17 | Mengelola Prestasi | **Prestasi**, Mahasiswa | Sistem |
| 18 | Mengelola Kegiatan & Organisasi | **KegiatanKemahasiswaan**, Mahasiswa | Sistem |
| 19 | Mengelola Pengabdian & Hibah | **PengabdianHibah**, Mahasiswa | Sistem |
| 20 | Menyaring Kandidat Program | **Program**, **ProgramSyarat**, Mahasiswa, KlasterisasiAnggota | Sistem |
| 21 | Mengelola Program & Syarat | **Program**, **ProgramSyarat**, Pengguna | Sistem |
| 22 | Melihat Laporan Kemahasiswaan | **Mahasiswa**, ProgramStudi, Prestasi, BeasiswaPenerima, KknPeserta | Sistem |
| 23 | Mengekspor Laporan (CSV/PDF) | **Mahasiswa**, ProgramStudi, Prestasi, BeasiswaPenerima, KknPeserta | Sistem |
| 24 | Mengelola Beasiswa | **BeasiswaKategori**, **BeasiswaPenerima**, Mahasiswa | Sistem |
| 25 | Mengelola KKN | **KknLokasi**, **KknKelompok**, KknDpl, KknPeserta, Mahasiswa | Sistem |
| 26 | Mengelola Tracer Study | **TracerStudy**, Mahasiswa | Sistem |
| 27 | Mengelola Promosi / PMB | **KegiatanPromosi**, Sekolah | Sistem |
| 28 | Mengelola Pengguna & Peran (RBAC) | **Pengguna**, **Peran**, IzinPeran | Sistem |
| 29 | Mengelola Pengaturan Sistem | **Pengaturan** | Sistem |
| 30 | Melihat Log Aktivitas | **LogAktivitas**, Pengguna | Sistem |

Tabel tersebut memuat 30 use case dan 28 kelas perancangan. Seluruh kelas pada
class diagram muncul sekurang-kurangnya satu kali sebagai kelas perealisasi,
kecuali kelas `ProgramStudi` yang berperan sebagai data acuan (*master data*).
Nilai data acuan tersebut bersifat tetap dan disiapkan pada saat pemasangan
sistem, sehingga tidak memerlukan use case pengelolaan tersendiri; keterangan ini
dicantumkan sebagai catatan pada class diagram.

Sebaliknya, seluruh use case memiliki kelas perealisasi, sehingga tidak terdapat
kebutuhan fungsional yang tidak terwadahi oleh rancangan struktur. Dengan
demikian kesesuaian antara sudut pandang perilaku dan sudut pandang struktur
dapat diverifikasi baris demi baris.

---

## C. Penelusuran pada Cakupan Fokus Penelitian

Apabila penelusuran dibatasi pada modul yang menjadi fokus penelitian, diperoleh
11 use case (nomor 6–16 pada Tabel 3.n) yang direalisasikan oleh 10 kelas
berikut: `Pengguna`, `ProgramStudi`, `Mahasiswa`, `NilaiIpkSemester`,
`SertifikatBahasa`, `KlasterisasiEksekusi`, `KlasterisasiKlaster`,
`KlasterisasiAnggota`, `KlasterisasiKategori`, dan `KlasterisasiService`.

Perbandingan 11 use case terhadap 10 kelas menunjukkan bahwa pada tingkat
cakupan yang sama, kedua diagram memiliki bobot yang sepadan. Kelas
`KlasterisasiService` sengaja diberi stereotipe `<<service>>` karena bukan
merupakan kelas entitas yang dipetakan ke tabel basis data, melainkan kelas
kendali (*control class*) yang mengoordinasikan pemanggilan layanan klasterisasi
pada modul Python beserta penyimpanan hasilnya.

---

## D. Ringkasan Perbaikan Model

Penyelarasan kedua diagram menghasilkan penyesuaian berikut.

| No. | Temuan Ketidaksesuaian | Tindakan Perbaikan |
|---|---|---|
| 1 | Naskah hanya memuat use case diagram modul fokus, sedangkan class diagram memuat seluruh kelas sistem sehingga cakupan kedua diagram berbeda | Use case diagram tingkat sistem ditambahkan ke naskah, dan tingkat cakupan tiap gambar dinyatakan eksplisit pada keterangan gambar |
| 2 | Kelas `Program` dan `ProgramSyarat` sudah dipakai modul Penyaringan Kandidat, tetapi belum tergambar pada class diagram | Kedua kelas ditambahkan beserta relasi komposisi `Program` ke `ProgramSyarat` |
| 3 | Kelas `Peran` dan `IzinPeran` yang menopang pengaturan hak akses belum tergambar | Kedua kelas ditambahkan beserta relasi komposisi `Peran` ke `IzinPeran` |
| 4 | Kelas `KlasterisasiKategori` sebagai katalog nama klaster belum tergambar | Kelas ditambahkan pada class diagram fokus beserta catatan alasan tidak adanya kunci asing |
| 5 | Modul master Kategori Klaster telah tersedia pada sistem, tetapi belum memiliki use case | Use case "Mengelola Kategori Klaster" ditambahkan pada kedua use case diagram |
| 6 | Kelas `ProgramStudi` tidak memiliki use case pengelolaan | Ditegaskan sebagai data acuan melalui catatan pada class diagram |

---

## E. Kalimat Siap Tempel untuk Keterangan Gambar

> **[CATATAN EDITOR]** Gunakan sebagai keterangan (*caption*) atau kalimat
> pengantar tepat sebelum masing-masing gambar.

**Sebelum use case diagram sistem:**
Gambar 3.x menyajikan use case diagram pada tingkat cakupan sistem, yaitu
seluruh layanan yang disediakan SIMAFTUNSUR bagi enam peran pengguna. Diagram
ini menjadi acuan penelusuran bagi class diagram lengkap pada Gambar 3.y dan
Gambar 3.z.

**Sebelum use case diagram modul fokus:**
Gambar 3.a mempersempit Gambar 3.x pada modul yang menjadi fokus penelitian,
yaitu pengelolaan data mahasiswa dan klasterisasi K-Means. Kelas yang
merealisasikan use case pada gambar ini disajikan pada Gambar 3.b.

**Sebelum class diagram fokus:**
Gambar 3.b menyajikan kelas yang merealisasikan use case modul fokus penelitian
sebagaimana dirinci pada Tabel 3.n baris 6 sampai 16.

**Sebelum class diagram pendukung:**
Gambar 3.z menyajikan kelas yang merealisasikan use case modul pendukung
sebagaimana dirinci pada Tabel 3.n baris 17 sampai 30. Modul pendukung dibangun
sebagai pengelolaan data biasa tanpa penerapan sistem cerdas.
