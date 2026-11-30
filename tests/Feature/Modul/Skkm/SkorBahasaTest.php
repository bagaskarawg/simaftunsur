<?php

use App\Models\Mahasiswa;
use App\Models\Pengguna;
use App\Models\ProgramStudi;
use App\Models\SertifikatBahasa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    $this->prodi = ProgramStudi::create([
        'kode' => 'TIF', 'nama' => 'Teknik Informatika', 'jenjang' => 'S1',
    ]);
    $this->mahasiswa = Mahasiswa::factory()->untukProdi($this->prodi)->create();
});

it('memberi nilai A1 pada mahasiswa tanpa sertifikat bahasa dan menandainya diimputasi', function () {
    expect($this->mahasiswa->skorBahasa())->toBe(1.0)
        ->and($this->mahasiswa->bahasaDiimputasi())->toBeTrue();
});

it('memakai sertifikat berlaku dengan level CEFR tertinggi', function () {
    SertifikatBahasa::factory()->dengan('toefl_itp', 470)->create([
        'mahasiswa_id' => $this->mahasiswa->id,
        'tanggal_tes' => now()->subMonths(3)->toDateString(),
    ]);
    SertifikatBahasa::factory()->dengan('ielts', 6.5)->create([
        'mahasiswa_id' => $this->mahasiswa->id,
        'tanggal_tes' => now()->subMonths(6)->toDateString(),
    ]);

    $mahasiswa = $this->mahasiswa->fresh();

    // IELTS 6.5 = B2 (urutan 4) posisi penuh → 5.0; TOEFL ITP 470 = B1 → ~3.1.
    expect($mahasiswa->sertifikatBahasaTerbaik()->jenis_tes)->toBe('ielts')
        ->and($mahasiswa->skorBahasa())->toBeGreaterThan(4.0)
        ->and($mahasiswa->bahasaDiimputasi())->toBeFalse();
});

it('mengabaikan sertifikat yang sudah kedaluwarsa', function () {
    SertifikatBahasa::factory()->dengan('ielts', 8.5)->kedaluwarsa()->create([
        'mahasiswa_id' => $this->mahasiswa->id,
    ]);

    $mahasiswa = $this->mahasiswa->fresh();

    expect($mahasiswa->sertifikatBahasaTerbaik())->toBeNull()
        ->and($mahasiswa->skorBahasa())->toBe(1.0)
        ->and($mahasiswa->bahasaDiimputasi())->toBeTrue();
});

it('menyimpan sertifikat lewat modul dan mengisi level CEFR otomatis', function () {
    $this->actingAs(Pengguna::factory()->create(['peran' => 'staf_wd3']));

    Volt::test('bahasa.index')
        ->call('bukaTambah')
        ->set('mahasiswa_id', $this->mahasiswa->id)
        ->set('jenis_tes', 'toefl_itp')
        ->set('skor_asli', '550')
        ->set('tanggal_tes', now()->subMonth()->toDateString())
        ->call('simpan')
        ->assertHasNoErrors();

    $sertifikat = SertifikatBahasa::first();

    // TOEFL ITP 550 berada di band B2 (543–619, ETS 2023).
    expect($sertifikat->level_cefr)->toBe('B2')
        ->and($sertifikat->jenis_tes)->toBe('toefl_itp');
});

it('menolak skor di luar rentang jenis tes yang dipilih', function () {
    $this->actingAs(Pengguna::factory()->create(['peran' => 'staf_wd3']));

    Volt::test('bahasa.index')
        ->call('bukaTambah')
        ->set('mahasiswa_id', $this->mahasiswa->id)
        ->set('jenis_tes', 'ielts')
        ->set('skor_asli', '12')
        ->set('tanggal_tes', now()->subMonth()->toDateString())
        ->call('simpan')
        ->assertHasErrors(['skor_asli']);
});

it('memakai level CEFR manual untuk tes tanpa tabel konversi resmi', function () {
    $this->actingAs(Pengguna::factory()->create(['peran' => 'staf_wd3']));

    Volt::test('bahasa.index')
        ->call('bukaTambah')
        ->set('mahasiswa_id', $this->mahasiswa->id)
        ->set('jenis_tes', 'toep')
        ->set('skor_asli', '520')
        ->set('level_cefr_manual', 'B2')
        ->set('tanggal_tes', now()->subMonth()->toDateString())
        ->call('simpan')
        ->assertHasNoErrors();

    expect(SertifikatBahasa::first()->level_cefr)->toBe('B2');
});

it('menampilkan skor F8 dan sertifikat pada halaman detail mahasiswa', function () {
    $this->actingAs(Pengguna::factory()->create(['peran' => 'staf_wd3']));

    SertifikatBahasa::factory()->dengan('toefl_itp', 550)->create([
        'mahasiswa_id' => $this->mahasiswa->id,
        'tanggal_tes' => now()->subMonths(3)->toDateString(),
    ]);

    Volt::test('mahasiswa.detail', ['mahasiswa' => $this->mahasiswa->fresh()])
        ->assertSee('Skor Bahasa (F8)')
        ->assertSee('Sertifikat Bahasa')
        ->assertSee('TOEFL ITP')
        ->assertSee('B2')                       // hasil konversi 550 pada TOEFL ITP
        ->assertSeeHtml('>dipakai</span>');     // penanda sertifikat yang jadi fitur
});

it('menyatakan belum terverifikasi bila mahasiswa tanpa sertifikat', function () {
    $this->actingAs(Pengguna::factory()->create(['peran' => 'staf_wd3']));

    Volt::test('mahasiswa.detail', ['mahasiswa' => $this->mahasiswa])
        ->assertSee('Skor Bahasa (F8)')
        ->assertSee('belum terverifikasi')
        ->assertSee('Belum ada sertifikat bahasa tercatat.');
});

it('memberi peringatan bila seluruh sertifikat sudah kedaluwarsa', function () {
    $this->actingAs(Pengguna::factory()->create(['peran' => 'staf_wd3']));

    SertifikatBahasa::factory()->dengan('ielts', 7.0)->kedaluwarsa()->create([
        'mahasiswa_id' => $this->mahasiswa->id,
    ]);

    Volt::test('mahasiswa.detail', ['mahasiswa' => $this->mahasiswa->fresh()])
        ->assertSee('Kedaluwarsa')
        ->assertSee('belum terverifikasi')
        // Sertifikat kedaluwarsa tidak boleh ditandai sebagai yang dipakai.
        ->assertDontSeeHtml('>dipakai</span>');
});

it('menolak peran tanpa izin melihat sertifikat bahasa', function () {
    // kaprodi tidak diberi izin bahasa.* pada config/peran.php.
    $this->actingAs(Pengguna::factory()->create(['peran' => 'kaprodi']));

    $this->get(route('bahasa.index'))->assertForbidden();
});

it('mengizinkan staf prodi mengelola sertifikat bahasa', function () {
    $this->actingAs(Pengguna::factory()->create(['peran' => 'staf_prodi']));

    Volt::test('bahasa.index')->call('bukaTambah')->assertSet('modeForm', 'tambah');
});
