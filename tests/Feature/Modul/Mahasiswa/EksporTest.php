<?php

use App\Models\Mahasiswa;
use App\Models\NilaiIpkSemester;
use App\Models\Pengguna;
use App\Models\ProgramStudi;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    $this->prodi = ProgramStudi::create([
        'kode' => 'TIF', 'nama' => 'Teknik Informatika', 'jenjang' => 'S1',
    ]);
    $this->prodiLain = ProgramStudi::create([
        'kode' => 'TSP', 'nama' => 'Teknik Sipil', 'jenjang' => 'S1',
    ]);
});

/** Ambil isi CSV dari respons unduhan streaming. */
function isiCsv($respons): string
{
    ob_start();
    $respons->sendContent();

    return (string) ob_get_clean();
}

it('mengekspor data mahasiswa ke CSV lengkap dengan kolom baru', function () {
    $this->actingAs(Pengguna::factory()->create(['peran' => 'staf_wd3']));

    Mahasiswa::factory()->untukProdi($this->prodi)->create([
        'npm' => '20200000001',
        'nama' => 'Budi Santoso',
        'nik' => '3203010101010001',
        'alamat' => 'Jl. Siliwangi No. 10',
        'nomor_telepon_orang_tua' => '081200000001',
    ]);

    $respons = $this->get(route('mahasiswa.ekspor.csv'));
    $respons->assertOk();

    $isi = isiCsv($respons->baseResponse);

    expect($isi)->toContain('NPM')
        ->and($isi)->toContain('NIK')
        ->and($isi)->toContain('No. Telepon Orang Tua')
        ->and($isi)->toContain('Skor Bahasa Terverifikasi')
        ->and($isi)->toContain('20200000001')
        ->and($isi)->toContain('3203010101010001')
        ->and($isi)->toContain('Jl. Siliwangi No. 10');
});

it('hanya mengekspor mahasiswa yang lolos filter aktif', function () {
    $this->actingAs(Pengguna::factory()->create(['peran' => 'staf_wd3']));

    Mahasiswa::factory()->untukProdi($this->prodi)->create([
        'npm' => '20200000010', 'nama' => 'Ikut Terekspor', 'angkatan' => 2020,
    ]);
    Mahasiswa::factory()->untukProdi($this->prodiLain)->create([
        'npm' => '20210000011', 'nama' => 'Tidak Terekspor', 'angkatan' => 2021,
    ]);

    $respons = $this->get(route('mahasiswa.ekspor.csv', ['prodi' => $this->prodi->id]));
    $isi = isiCsv($respons->baseResponse);

    expect($isi)->toContain('Ikut Terekspor')
        ->and($isi)->not->toContain('Tidak Terekspor');
});

it('menghormati filter rentang IPK saat mengekspor', function () {
    $this->actingAs(Pengguna::factory()->create(['peran' => 'staf_wd3']));

    $pintar = Mahasiswa::factory()->untukProdi($this->prodi)->create(['nama' => 'IPK Tinggi']);
    $rendah = Mahasiswa::factory()->untukProdi($this->prodi)->create(['nama' => 'IPK Rendah']);

    foreach ([1, 2, 3] as $semester) {
        NilaiIpkSemester::factory()->create([
            'mahasiswa_id' => $pintar->id, 'semester' => $semester, 'ipk' => 3.80,
        ]);
        NilaiIpkSemester::factory()->create([
            'mahasiswa_id' => $rendah->id, 'semester' => $semester, 'ipk' => 2.10,
        ]);
    }

    $respons = $this->get(route('mahasiswa.ekspor.csv', ['ipkmin' => 3.0]));
    $isi = isiCsv($respons->baseResponse);

    expect($isi)->toContain('IPK Tinggi')
        ->and($isi)->not->toContain('IPK Rendah');
});

it('menandai mahasiswa tanpa sertifikat sebagai belum terverifikasi', function () {
    $this->actingAs(Pengguna::factory()->create(['peran' => 'staf_wd3']));

    Mahasiswa::factory()->untukProdi($this->prodi)->create(['nama' => 'Tanpa Sertifikat']);

    $respons = $this->get(route('mahasiswa.ekspor.csv'));
    $isi = isiCsv($respons->baseResponse);

    // Penanda harus menyatakan status verifikasi, bukan tingkat kemampuan.
    expect($isi)->toContain('(belum terverifikasi)');
});

it('menolak ekspor bagi peran tanpa izin melihat data mahasiswa', function () {
    // Pengguna dengan peran tak dikenal → tidak punya izin apa pun.
    $this->actingAs(Pengguna::factory()->create(['peran' => 'tanpa_izin']));

    $this->get(route('mahasiswa.ekspor.csv'))->assertForbidden();
    $this->get(route('mahasiswa.ekspor.pdf'))->assertForbidden();
});
