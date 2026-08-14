<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menyimpan jejak PEMBOBOTAN BLOK FITUR (akademik 45% / non-akademik 35% /
     * bahasa 20%) pada tiap eksekusi, serta skor blok bahasa pada tiap klaster.
     *
     * Bobot disimpan per eksekusi — bukan hanya dibaca dari config — supaya
     * hasil lama tetap dapat ditafsirkan dengan benar bila bobot kelak direvisi.
     */
    public function up(): void
    {
        Schema::table('klasterisasi_eksekusi', function (Blueprint $tabel) {
            $tabel->boolean('pembobotan')->default(false)->after('skema_penskalaan')
                ->comment('True bila eksekusi memakai bobot blok fitur');
            $tabel->json('bobot_fitur')->nullable()->after('pembobotan')
                ->comment('Bobot final tiap fitur saat eksekusi dijalankan');
            $tabel->json('bobot_blok')->nullable()->after('bobot_fitur')
                ->comment('Bobot per blok: akademik/non_akademik/bahasa');
        });

        Schema::table('klasterisasi_klaster', function (Blueprint $tabel) {
            $tabel->double('skor_bahasa')->nullable()->after('skor_non_akademik');
        });
    }

    public function down(): void
    {
        Schema::table('klasterisasi_eksekusi', function (Blueprint $tabel) {
            $tabel->dropColumn(['pembobotan', 'bobot_fitur', 'bobot_blok']);
        });

        Schema::table('klasterisasi_klaster', function (Blueprint $tabel) {
            $tabel->dropColumn('skor_bahasa');
        });
    }
};
