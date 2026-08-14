<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\SertifikatBahasaFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Sertifikat kemampuan Bahasa Inggris — sumber Skor Bahasa (fitur F8).
 *
 * Skor dari berbagai jenis tes disamakan lewat level CEFR (tabel konversi ada
 * di config/bahasa.php), lalu diubah menjadi angka kontinu:
 *
 *     nilai fitur = urutan CEFR (A1=1 … C2=6) + posisi relatif di dalam band
 */
class SertifikatBahasa extends Model
{
    /** @use HasFactory<SertifikatBahasaFactory> */
    use HasFactory;

    protected $table = 'sertifikat_bahasa';

    protected $fillable = [
        'mahasiswa_id',
        'jenis_tes',
        'skor_asli',
        'level_cefr',
        'posisi_band',
        'tanggal_tes',
        'penyelenggara',
        'nomor_sertifikat',
        'berkas_bukti',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'skor_asli' => 'float',
            'posisi_band' => 'float',
            'tanggal_tes' => 'date',
        ];
    }

    /**
     * Mahasiswa pemilik sertifikat.
     *
     * @return BelongsTo<Mahasiswa, $this>
     */
    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    /**
     * Batasi ke sertifikat yang masa berlakunya belum lewat
     * (config bahasa.masa_berlaku_bulan sejak tanggal tes).
     *
     * @param  Builder<SertifikatBahasa>  $kueri
     */
    public function scopeBerlaku(Builder $kueri): void
    {
        $bulan = (int) config('bahasa.masa_berlaku_bulan', 24);

        $kueri->where('tanggal_tes', '>=', now()->subMonths($bulan)->toDateString());
    }

    /** Sertifikat masih berlaku pada tanggal hari ini? */
    public function masihBerlaku(): bool
    {
        $bulan = (int) config('bahasa.masa_berlaku_bulan', 24);

        return $this->tanggal_tes !== null
            && $this->tanggal_tes->greaterThanOrEqualTo(now()->subMonths($bulan)->startOfDay());
    }

    /** Tanggal kedaluwarsa sertifikat. */
    public function tanggalKedaluwarsa(): ?CarbonInterface
    {
        $bulan = (int) config('bahasa.masa_berlaku_bulan', 24);

        return $this->tanggal_tes?->copy()->addMonths($bulan);
    }

    /** Nama tes yang ramah-pengguna. */
    public function labelJenis(): string
    {
        return (string) config("bahasa.tes.{$this->jenis_tes}.nama", $this->jenis_tes);
    }

    /**
     * Skor asli untuk ditampilkan, mengikuti kelaziman penulisan tiap tes:
     * IELTS & TOEFL iBT skala baru memakai satu desimal (mis. "5,5"),
     * sedangkan TOEFL ITP & TOEIC bilangan bulat (mis. "606").
     */
    public function skorTampil(): string
    {
        $desimal = (int) config("bahasa.tes.{$this->jenis_tes}.desimal", 0);

        return number_format((float) $this->skor_asli, $desimal, ',', '');
    }

    /**
     * Nilai fitur F8 dari sertifikat ini: urutan CEFR + posisi dalam band.
     * Contoh: B1 (urutan 3) pada posisi 0,49 menghasilkan 3,49.
     */
    public function nilaiFitur(): float
    {
        $urutan = (int) config("bahasa.urutan_cefr.{$this->level_cefr}", 1);

        return round($urutan + max(0.0, min(1.0, (float) $this->posisi_band)), 4);
    }

    /**
     * Konversi skor mentah suatu jenis tes menjadi level CEFR beserta posisi
     * relatifnya di dalam band (0–1).
     *
     * Mengembalikan null bila jenis tes belum punya tabel konversi resmi
     * (mis. TOEP/ACEPT) — pada kasus itu level CEFR diisi manual operator.
     *
     * @return array{level: string, posisi: float}|null
     */
    public static function konversiCefr(string $jenisTes, float $skor): ?array
    {
        $tabel = config("bahasa.tes.{$jenisTes}.tabel");

        if (! is_array($tabel) || $tabel === []) {
            return null;
        }

        $levelSebelumnya = null;

        foreach ($tabel as $level => [$bawah, $atas]) {
            if ($skor < $bawah) {
                // Dua kemungkinan:
                //  a) di bawah band terendah → level terendah, posisi 0;
                //  b) jatuh di CELAH antara dua band (mis. IELTS 5,75 yang
                //     berada di antara B1 [5,0–5,5] dan B2 [6,0–6,5]). Skor
                //     seperti itu BELUM mencapai ambang band berikutnya,
                //     sehingga tetap dihitung sebagai band sebelumnya dengan
                //     posisi penuh — bukan dinaikkan ke band yang lebih tinggi.
                return $levelSebelumnya === null
                    ? ['level' => (string) $level, 'posisi' => 0.0]
                    : ['level' => $levelSebelumnya, 'posisi' => 1.0];
            }

            if ($skor <= $atas) {
                // Band dengan satu titik saja (mis. iBT 2026 level C2) → posisi penuh.
                $lebar = (float) $atas - (float) $bawah;
                $posisi = $lebar > 0 ? ($skor - (float) $bawah) / $lebar : 1.0;

                return ['level' => (string) $level, 'posisi' => round($posisi, 3)];
            }

            $levelSebelumnya = (string) $level;
        }

        // Skor melampaui band tertinggi → level tertinggi, posisi penuh.
        return ['level' => (string) array_key_last($tabel), 'posisi' => 1.0];
    }
}
