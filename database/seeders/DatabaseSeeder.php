<?php

namespace Database\Seeders;

use App\Models\BeasiswaKategori;
use App\Models\BeasiswaPenerima;
use App\Models\KegiatanKemahasiswaan;
use App\Models\KegiatanPromosi;
use App\Models\KknDpl;
use App\Models\KknKelompok;
use App\Models\KknLokasi;
use App\Models\KknPeserta;
use App\Models\KlasterisasiKategori;
use App\Models\Mahasiswa;
use App\Models\PengabdianHibah;
use App\Models\Pengguna;
use App\Models\Prestasi;
use App\Models\ProgramStudi;
use App\Models\TracerStudy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Mengisi data awal:
     *  - 5 akun pengguna demo (satu per peran: admin, WD III, Staf WD III,
     *    Kaprodi, Staf Prodi).
     *  - 3 program studi FT UNSUR (yang ada datanya di roster PMB).
     *  - Roster NYATA 1.225 mahasiswa Teknik dari berkas PMB via
     *    MahasiswaTeknikSeeder (tanpa data mahasiswa dummy).
     *  - Profil klasterisasi DEMO (IPK F1–F4 + non-akademik F5–F7) via
     *    ProfilKlasterDemoSeeder, sebaran 2D akademik × non-akademik.
     */
    public function run(): void
    {
        // Peran & penugasan izin (RBAC di DB) — sebelum pengguna agar peran ada.
        $this->call(PeranSeeder::class);

        $this->seedPengguna();
        $prodi = $this->seedProgramStudi();

        // Roster mahasiswa Teknik NYATA (1.225 mhs) dari ekstraksi berkas PMB
        // 2019–2023. Ini satu-satunya sumber mahasiswa (tanpa data dummy).
        $this->call(MahasiswaTeknikSeeder::class);

        // Profil klasterisasi DEMO/SIMULASI (berkas PMB tak memuat IPK/SKKM):
        // IPK per semester (F1–F4) + catatan prestasi/kegiatan/pengabdian
        // (F5–F7) dengan sebaran 2 dimensi akademik × non-akademik agar edge
        // case (mis. IPK tinggi tapi non-akademik rendah) benar-benar ada.
        $this->call(ProfilKlasterDemoSeeder::class);

        // Ragamkan status studi (demo) SETELAH IPK terisi, agar mahasiswa
        // cuti/lulus/do tetap memiliki riwayat IPK namun otomatis ter-exclude
        // dari klasterisasi (hanya status 'aktif' yang diklaster).
        $this->seedStatusDemo();

        // Data contoh modul pendukung (SIMULASI untuk demo, bukan data riil).
        $this->seedPrestasi();
        $this->seedTracer($prodi);
        $this->seedPromosi();
        $this->seedBeasiswa();
        $this->seedKkn();
        $this->seedSkkm();
        $this->seedKategoriKlaster();

        // Program contoh untuk demo Penyaringan Kandidat.
        $this->call(ProgramSeeder::class);
    }

    /**
     * Katalog default "Kategori Klaster" — nama label + rekomendasi pembinaan.
     *
     * PENTING — dasar penamaan. Label diberikan menurut PERINGKAT SKOR KOMPOSIT
     * (urutan 1 = komposit tertinggi), bukan menurut profil klaster. Karena
     * profil yang menempati suatu peringkat bisa berbeda tiap eksekusi, nama di
     * sini WAJIB bermakna sebagai JENJANG PEMBINAAN, bukan sebagai deskripsi
     * profil tertentu (mis. "Aktivis" atau "Akademik Kuat" TIDAK boleh dipakai
     * di sini — dua sebutan itu bisa jatuh di peringkat mana pun).
     *
     * Karakter khas tiap klaster tetap tersampaikan lewat kolom
     * `ringkasan_profil` yang dibangkitkan otomatis dari skor blok akademik,
     * non-akademik, dan bahasa.
     *
     * Katalog disediakan sampai LIMA jenjang karena k terpilih bisa mencapai 5
     * atau lebih; bila katalog lebih pendek dari jumlah klaster, sistem terpaksa
     * memberi nama darurat "Menengah (tingkat n)" yang tidak informatif.
     */
    protected function seedKategoriKlaster(): void
    {
        $definisi = [
            [
                'nama' => 'Unggul Menyeluruh',
                'urutan' => 1,
                'warna' => 'cluster-1',
                'deskripsi' => 'Skor komposit tertinggi — menonjol pada lebih dari satu blok penilaian '
                    .'(akademik, non-akademik, atau bahasa) secara bersamaan.',
                'rekomendasi' => 'Pertahankan capaian; prioritaskan sebagai kandidat mahasiswa berprestasi '
                    .'dan kompetisi tingkat nasional/internasional; libatkan sebagai mentor bagi klaster lain.',
            ],
            [
                'nama' => 'Potensial Berkembang',
                'urutan' => 2,
                'warna' => 'cluster-2',
                'deskripsi' => 'Sudah menonjol pada satu blok penilaian, namun blok lainnya masih tertinggal '
                    .'sehingga potensinya belum utuh.',
                'rekomendasi' => 'Kenali blok mana yang tertinggal lewat ringkasan profil klaster, lalu arahkan '
                    .'pembinaan tepat ke blok itu — bukan pembinaan seragam.',
            ],
            [
                'nama' => 'Stabil Menengah',
                'urutan' => 3,
                'warna' => 'cluster-3',
                'deskripsi' => 'Berada di sekitar rata-rata pada seluruh blok; tidak bermasalah, tetapi juga '
                    .'belum menonjol di mana pun.',
                'rekomendasi' => 'Beri pemicu keterlibatan: tawarkan kepanitiaan, lomba tingkat fakultas, atau '
                    .'pelatihan bahasa agar keluar dari zona rata-rata.',
            ],
            [
                'nama' => 'Perlu Penguatan',
                'urutan' => 4,
                'warna' => 'cluster-4',
                'deskripsi' => 'Berada di bawah rata-rata pada sebagian besar blok, namun belum menunjukkan '
                    .'gejala penurunan yang mengkhawatirkan.',
                'rekomendasi' => 'Perkuat lewat perwalian terjadwal dan penugasan kegiatan berskala kecil yang '
                    .'terukur; pantau agar tidak turun ke jenjang berikutnya.',
            ],
            [
                'nama' => 'Prioritas Pendampingan',
                'urutan' => 5,
                'warna' => 'cluster-5',
                'deskripsi' => 'Skor komposit terendah — umumnya disertai IPK rendah, tren menurun, dan nilai '
                    .'yang fluktuatif antar-semester.',
                'rekomendasi' => 'Pendampingan akademik intensif (perwalian rutin, remedial, konseling), '
                    .'evaluasi beban studi, dan pemantauan IPK tiap semester.',
            ],
        ];

        // Idempoten: firstOrCreate berdasarkan `nama` label.
        foreach ($definisi as $isi) {
            KlasterisasiKategori::firstOrCreate(['nama' => $isi['nama']], [...$isi, 'aktif' => true]);
        }

        // Katalog lama (tiga jenjang) dinonaktifkan — bukan dihapus, agar label
        // pada eksekusi klasterisasi terdahulu tetap dapat ditelusuri.
        KlasterisasiKategori::query()
            ->whereIn('nama', ['Berprestasi', 'Menengah', 'Perlu Bimbingan'])
            ->update(['aktif' => false]);
    }

    /**
     * Lima akun pengguna demo — satu untuk tiap peran.
     *
     * Idempoten: firstOrCreate berdasarkan `nip`. Bila akun sudah ada, TIDAK
     * ditimpa (kata sandi yang mungkin sudah diganti admin tetap aman).
     */
    protected function seedPengguna(): void
    {
        $daftar = [
            ['nip' => 'admin', 'nama' => 'Administrator Sistem', 'email' => 'admin@ft.unsur.ac.id', 'peran' => 'admin'],
            ['nip' => '197003051998031001', 'nama' => 'Dr. Ir. Budi Santoso, M.T.', 'email' => 'budi.santoso@ft.unsur.ac.id', 'peran' => 'wd3'],
            ['nip' => '198506152012121002', 'nama' => 'Siti Nurhaliza, S.Kom.', 'email' => 'siti@ft.unsur.ac.id', 'peran' => 'staf_wd3'],
            ['nip' => '197805102003121003', 'nama' => 'Ir. Dedi Kurniawan, M.Kom.', 'email' => 'dedi@ft.unsur.ac.id', 'peran' => 'kaprodi'],
            ['nip' => '199103252015042004', 'nama' => 'Rina Marlina, S.T.', 'email' => 'rina@ft.unsur.ac.id', 'peran' => 'staf_prodi'],
        ];

        foreach ($daftar as $akun) {
            Pengguna::firstOrCreate(
                ['nip' => $akun['nip']],
                [
                    'nama' => $akun['nama'],
                    'email' => $akun['email'],
                    'kata_sandi' => Hash::make('rahasia123'),
                    'peran' => $akun['peran'],
                ],
            );
        }
    }

    /**
     * Tiga program studi FT UNSUR yang memiliki data pada roster (jenjang S1).
     *
     * @return array<string, ProgramStudi>
     */
    protected function seedProgramStudi(): array
    {
        // Tiga prodi yang benar-benar memiliki data mahasiswa pada roster PMB
        // (Teknik Mesin tidak ada dalam berkas sehingga tidak diikutkan agar
        // data konsisten — tidak ada prodi kosong).
        // Kode prodi resmi (PDDIKTI/Forlap) sesuai prefix NPM.
        $definisi = [
            ['kode' => '55201', 'nama' => 'Teknik Informatika'],
            ['kode' => '22201', 'nama' => 'Teknik Sipil'],
            ['kode' => '26201', 'nama' => 'Teknik Industri'],
        ];

        // Idempoten: firstOrCreate berdasarkan `kode` prodi.
        $prodi = [];
        foreach ($definisi as $isi) {
            $prodi[$isi['kode']] = ProgramStudi::firstOrCreate(
                ['kode' => $isi['kode']],
                ['nama' => $isi['nama'], 'jenjang' => 'S1'],
            );
        }

        return $prodi;
    }

    /**
     * Ragamkan status studi (DEMO) agar tiap status — cuti, lulus, do —
     * terwakili jelas untuk mendemokan modul manajemen status, karena roster
     * nyata hanya memuat sedikit contoh non-aktif. Deterministik berdasarkan id
     * (operator % portabel MySQL/SQLite) sehingga idempoten. Hanya menyentuh
     * sebagian mahasiswa yang MASIH 'aktif'; status nyata lain tidak diubah.
     */
    protected function seedStatusDemo(): void
    {
        DB::table('mahasiswa')->where('status', 'aktif')->whereRaw('id % 60 = 7')->update(['status' => 'lulus']);
        DB::table('mahasiswa')->where('status', 'aktif')->whereRaw('id % 60 = 17')->update(['status' => 'cuti']);
        DB::table('mahasiswa')->where('status', 'aktif')->whereRaw('id % 90 = 23')->update(['status' => 'do']);
    }

    /**
     * Data contoh prestasi (1-2 per ~15 mahasiswa terpilih).
     * SIMULASI untuk keperluan demo — bukan data riil.
     */
    protected function seedPrestasi(): void
    {
        // Idempoten (sekali isi): lewati bila sudah pernah di-seed.
        if (Prestasi::query()->exists()) {
            return;
        }

        $terpilih = Mahasiswa::query()->inRandomOrder()->take(15)->get();

        foreach ($terpilih as $mahasiswa) {
            Prestasi::factory()
                ->count(fake()->numberBetween(1, 2))
                ->create(['mahasiswa_id' => $mahasiswa->id]);
        }
    }

    /**
     * Data contoh tracer study memakai mahasiswa NYATA berstatus lulus
     * (bukan alumni dummy) agar konsisten dengan prinsip "data real saja".
     * Isi tracer-nya tetap SIMULASI untuk demo.
     *
     * @param  array<string, ProgramStudi>  $prodi  (tak dipakai; dipertahankan
     *                                              agar tanda tangan run() stabil)
     */
    protected function seedTracer(array $prodi): void
    {
        // Idempoten (sekali isi): lewati bila sudah pernah di-seed.
        if (TracerStudy::query()->exists()) {
            return;
        }

        $alumni = Mahasiswa::query()
            ->where('status', 'lulus')
            ->inRandomOrder()
            ->take(8)
            ->get();

        foreach ($alumni as $mahasiswa) {
            TracerStudy::factory()->create([
                'mahasiswa_id' => $mahasiswa->id,
                'tahun_lulus' => (int) $mahasiswa->angkatan + 4,
            ]);
        }
    }

    /**
     * Data contoh kegiatan promosi/PMB. SIMULASI untuk demo.
     */
    protected function seedPromosi(): void
    {
        // Idempoten (sekali isi): lewati bila sudah pernah di-seed.
        if (KegiatanPromosi::query()->exists()) {
            return;
        }

        KegiatanPromosi::factory()->count(10)->create();
    }

    /**
     * Data contoh modul Beasiswa: 3 kategori realistis + penerima untuk
     * sejumlah mahasiswa aktif terpilih. SIMULASI untuk demo, bukan data riil.
     */
    protected function seedBeasiswa(): void
    {
        $definisiKategori = [
            ['kode' => 'KIP', 'nama' => 'Beasiswa KIP Kuliah', 'jenis_bantuan' => 'total', 'sumber_dana' => 'kemendikti'],
            ['kode' => 'UKTFT', 'nama' => 'Subsidi UKT Fakultas Teknik', 'jenis_bantuan' => 'ukt', 'sumber_dana' => 'ftunsur'],
            ['kode' => 'LLDIKTI4', 'nama' => 'Beasiswa LLDIKTI Wilayah IV', 'jenis_bantuan' => 'total', 'sumber_dana' => 'lldikti'],
        ];

        // Kategori bersifat master → idempoten via firstOrCreate (kode unik).
        $kategori = [];
        foreach ($definisiKategori as $isi) {
            $kategori[] = BeasiswaKategori::firstOrCreate(['kode' => $isi['kode']], [...$isi, 'aktif' => true]);
        }

        // Penerima = data demo (sekali isi): lewati bila sudah ada.
        if (BeasiswaPenerima::query()->exists()) {
            return;
        }

        // Kasuistik: kandidat diambil dari mahasiswa yang MEMENUHI kriteria
        // beasiswa ekonomi (aktif + ekonomi rendah/menengah + IPK ≥ 3,0),
        // sehingga data "calon penerima" dan "penerima" koheren dengan syarat.
        $kandidat = Mahasiswa::query()
            ->where('status', 'aktif')
            ->whereIn('kategori_ekonomi', ['rendah', 'menengah'])
            ->has('nilaiIpkSemester', '>=', 3)
            ->with('nilaiIpkSemester')
            ->get()
            ->filter(fn (Mahasiswa $m) => $m->ipkRataRata() >= 3.0)
            ->values();

        // Rencana status membentuk dua kelompok kasus yang diminta:
        //   - "calon penerima"  → status diusulkan/diverifikasi
        //   - "penerima"        → status ditetapkan/selesai (ber-SK & nominal)
        //   - pelengkap siklus  → ditolak
        $rencana = array_merge(
            array_fill(0, 15, 'diusulkan'),
            array_fill(0, 4, 'diverifikasi'),
            array_fill(0, 10, 'ditetapkan'),
            array_fill(0, 5, 'selesai'),
            array_fill(0, 3, 'ditolak'),
        );

        foreach ($kandidat->take(count($rencana)) as $i => $mahasiswa) {
            $status = $rencana[$i];
            $berSk = in_array($status, ['ditetapkan', 'selesai'], true);

            BeasiswaPenerima::create([
                'mahasiswa_id' => $mahasiswa->id,
                'beasiswa_kategori_id' => $kategori[$i % count($kategori)]->id,
                'tahun_akademik' => '2025/2026',
                'semester' => 'ganjil',
                'status' => $status,
                'nominal' => $berSk ? [2400000, 3600000, 6000000][$i % 3] : null,
                'no_sk' => $berSk ? 'SK/'.(100 + $i).'/FT/2026' : null,
                'tanggal_sk' => $berSk ? '2026-01-15' : null,
                'sumber_usulan' => 'Prodi',
            ]);
        }
    }

    /**
     * Data contoh modul KKN: beberapa lokasi + DPL, lalu 3 kelompok yang
     * masing-masing diisi peserta dari mahasiswa aktif. SIMULASI untuk demo.
     */
    protected function seedKkn(): void
    {
        // Idempoten (sekali isi): lewati bila kelompok KKN sudah pernah dibuat.
        if (KknKelompok::query()->exists()) {
            return;
        }

        $lokasi = KknLokasi::factory()->count(4)->create();
        $dpl = KknDpl::factory()->count(4)->create();

        // Ambil mahasiswa aktif untuk dijadikan peserta (5 per kelompok).
        $mahasiswaAktif = Mahasiswa::query()->where('status', 'aktif')->inRandomOrder()->take(15)->get();
        $potongan = $mahasiswaAktif->chunk(5)->values();

        foreach ($potongan as $i => $anggota) {
            $kelompok = KknKelompok::factory()->create([
                'nama_kelompok' => 'Kelompok '.($i + 1),
                'kkn_lokasi_id' => $lokasi[$i % $lokasi->count()]->id,
                'kkn_dpl_id' => $dpl[$i % $dpl->count()]->id,
                'tahun_akademik' => '2025/2026',
                'status' => 'berjalan',
            ]);

            foreach ($anggota->values() as $j => $mahasiswa) {
                KknPeserta::factory()->create([
                    'kkn_kelompok_id' => $kelompok->id,
                    'mahasiswa_id' => $mahasiswa->id,
                    'jabatan' => $j === 0 ? 'ketua' : ($j === 1 ? 'sekretaris' : ($j === 2 ? 'bendahara' : 'anggota')),
                    'status' => 'aktif',
                    'nilai_akhir' => null,
                    'nilai_huruf' => null,
                ]);
            }
        }
    }

    /**
     * Data contoh non-akademik SKKM: kegiatan/organisasi (F6) & pengabdian/
     * hibah (F7) untuk sebagian mahasiswa aktif. Poin dihitung dari rubrik.
     * SIMULASI untuk demo, bukan data riil.
     */
    protected function seedSkkm(): void
    {
        // Idempoten (sekali isi): lewati bila sudah pernah di-seed.
        if (KegiatanKemahasiswaan::query()->exists()) {
            return;
        }

        $terpilih = Mahasiswa::query()->where('status', 'aktif')->inRandomOrder()->take(18)->get();

        foreach ($terpilih as $i => $mahasiswa) {
            KegiatanKemahasiswaan::factory()
                ->count(fake()->numberBetween(1, 3))
                ->create(['mahasiswa_id' => $mahasiswa->id]);

            // Tidak semua mahasiswa punya pengabdian/hibah.
            if ($i % 2 === 0) {
                PengabdianHibah::factory()
                    ->count(fake()->numberBetween(1, 2))
                    ->create(['mahasiswa_id' => $mahasiswa->id]);
            }
        }
    }
}
