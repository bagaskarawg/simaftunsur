<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambah identitas kependudukan & kontak lanjutan pada mahasiswa
     * (catatan sidang 14 Agustus 2026): NIK, alamat domisili, dan nomor
     * telepon orang tua/wali.
     *
     * Ketiganya adalah ATRIBUT PROFIL & kelengkapan administrasi — BUKAN
     * fitur klasterisasi. Kolom `nomor_telepon` mahasiswa sudah ada sejak
     * migrasi awal sehingga tidak dibuat ulang di sini.
     */
    public function up(): void
    {
        Schema::table('mahasiswa', function (Blueprint $tabel) {
            $tabel->string('nik', 16)->nullable()->unique()
                ->after('nama')
                ->comment('Nomor Induk Kependudukan, 16 digit sesuai KTP');
            $tabel->text('alamat')->nullable()
                ->after('nomor_telepon')
                ->comment('Alamat domisili mahasiswa');
            $tabel->string('nomor_telepon_orang_tua', 20)->nullable()
                ->after('alamat')
                ->comment('Nomor telepon orang tua/wali untuk kebutuhan pembinaan');
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswa', function (Blueprint $tabel) {
            $tabel->dropUnique(['nik']);
            $tabel->dropColumn(['nik', 'alamat', 'nomor_telepon_orang_tua']);
        });
    }
};
