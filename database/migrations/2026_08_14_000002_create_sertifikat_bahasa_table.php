<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sertifikat kemampuan Bahasa Inggris — sumber Skor Bahasa (fitur F8).
     *
     * Satu mahasiswa boleh punya lebih dari satu sertifikat (jenis tes berbeda
     * atau tes ulang). Yang dipakai sebagai fitur klasterisasi adalah level
     * CEFR TERTINGGI dari sertifikat yang MASIH BERLAKU.
     *
     * `level_cefr` sengaja DISIMPAN (bukan dihitung ulang saat dibaca) agar
     * hasil konversi pada saat penginputan tetap dapat diaudit sekalipun tabel
     * konversi di config/bahasa.php kelak direvisi.
     */
    public function up(): void
    {
        Schema::create('sertifikat_bahasa', function (Blueprint $tabel) {
            $tabel->id();
            $tabel->foreignId('mahasiswa_id')
                ->constrained('mahasiswa')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $tabel->enum('jenis_tes', [
                'toefl_itp',
                'toefl_ibt',
                'toefl_ibt_2026',
                'ielts',
                'toeic_lr',
                'toep',
                'acept',
            ])->comment('Jenis tes; rentang & konversi CEFR ada di config/bahasa.php');
            $tabel->decimal('skor_asli', 6, 1)
                ->comment('Skor apa adanya sesuai skala tesnya masing-masing');
            $tabel->enum('level_cefr', ['A1', 'A2', 'B1', 'B2', 'C1', 'C2'])
                ->comment('Hasil konversi skor_asli ke CEFR, disimpan untuk audit');
            $tabel->decimal('posisi_band', 4, 3)->default(0)
                ->comment('Posisi relatif 0-1 di dalam rentang band CEFR-nya');
            $tabel->date('tanggal_tes')
                ->comment('Dasar perhitungan masa berlaku (config bahasa.masa_berlaku_bulan)');
            $tabel->string('penyelenggara')->nullable();
            $tabel->string('nomor_sertifikat')->nullable();
            $tabel->string('berkas_bukti')->nullable();
            $tabel->text('keterangan')->nullable();
            $tabel->timestamps();

            $tabel->index('mahasiswa_id');
            $tabel->index('jenis_tes');
            $tabel->index('tanggal_tes');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sertifikat_bahasa');
    }
};
