<?php

use App\Models\Mahasiswa;
use App\Models\Pengguna;
use App\Models\ProgramStudi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    $this->prodi = ProgramStudi::create([
        'kode' => 'TIF', 'nama' => 'Teknik Informatika', 'jenjang' => 'S1',
    ]);
    $this->actingAs(Pengguna::factory()->create(['peran' => 'staf_wd3']));
});

it('menyimpan NIK, alamat, dan nomor telepon orang tua pada mahasiswa baru', function () {
    Volt::test('mahasiswa.baru')
        ->set('npm', '20200000001')
        ->set('nama', 'Budi Santoso')
        ->set('nik', '3203010101010001')
        ->set('program_studi_id', $this->prodi->id)
        ->set('angkatan', 2020)
        ->set('semester_aktif', 5)
        ->set('jenis_kelamin', 'L')
        ->set('status', 'aktif')
        ->set('alamat', 'Jl. Siliwangi No. 10, Cianjur')
        ->set('nomor_telepon_orang_tua', '081200000001')
        ->call('simpan')
        ->assertHasNoErrors();

    $mahasiswa = Mahasiswa::where('npm', '20200000001')->first();

    expect($mahasiswa->nik)->toBe('3203010101010001')
        ->and($mahasiswa->alamat)->toBe('Jl. Siliwangi No. 10, Cianjur')
        ->and($mahasiswa->nomor_telepon_orang_tua)->toBe('081200000001');
});

it('menolak NIK yang bukan 16 digit', function () {
    Volt::test('mahasiswa.baru')
        ->set('npm', '20200000002')
        ->set('nama', 'Siti Aminah')
        ->set('nik', '12345')
        ->set('program_studi_id', $this->prodi->id)
        ->set('angkatan', 2020)
        ->call('simpan')
        ->assertHasErrors(['nik' => 'digits']);
});

it('menolak NIK yang sudah dipakai mahasiswa lain', function () {
    Mahasiswa::factory()->untukProdi($this->prodi)->create(['nik' => '3203010101010009']);

    Volt::test('mahasiswa.baru')
        ->set('npm', '20200000003')
        ->set('nama', 'Ahmad Hidayat')
        ->set('nik', '3203010101010009')
        ->set('program_studi_id', $this->prodi->id)
        ->set('angkatan', 2020)
        ->call('simpan')
        ->assertHasErrors(['nik' => 'unique']);
});

it('menyimpan NIK kosong sebagai NULL agar tidak bentrok di indeks unik', function () {
    foreach (['20200000004', '20200000005'] as $npm) {
        Volt::test('mahasiswa.baru')
            ->set('npm', $npm)
            ->set('nama', 'Mahasiswa '.$npm)
            ->set('nik', '')
            ->set('program_studi_id', $this->prodi->id)
            ->set('angkatan', 2020)
            ->call('simpan')
            ->assertHasNoErrors();
    }

    expect(Mahasiswa::whereNull('nik')->count())->toBe(2);
});

it('mengubah NIK mahasiswa tanpa menabrak dirinya sendiri', function () {
    $mahasiswa = Mahasiswa::factory()->untukProdi($this->prodi)->create([
        'nik' => '3203010101010011',
    ]);

    Volt::test('mahasiswa.ubah', ['mahasiswa' => $mahasiswa])
        ->set('alamat', 'Jl. Otista No. 5')
        ->call('simpan')
        ->assertHasNoErrors();

    expect($mahasiswa->fresh()->alamat)->toBe('Jl. Otista No. 5')
        ->and($mahasiswa->fresh()->nik)->toBe('3203010101010011');
});
