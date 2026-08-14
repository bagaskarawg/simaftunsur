<?php

namespace Database\Factories;

use App\Models\Mahasiswa;
use App\Models\SertifikatBahasa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SertifikatBahasa>
 */
class SertifikatBahasaFactory extends Factory
{
    protected $model = SertifikatBahasa::class;

    public function definition(): array
    {
        $jenis = fake()->randomElement(['toefl_itp', 'ielts', 'toeic_lr']);
        $skor = match ($jenis) {
            'ielts' => fake()->randomElement([4.5, 5.0, 5.5, 6.0, 6.5, 7.0]),
            'toeic_lr' => fake()->numberBetween(300, 900),
            default => fake()->numberBetween(400, 620),
        };

        $konversi = SertifikatBahasa::konversiCefr($jenis, (float) $skor)
            ?? ['level' => 'A1', 'posisi' => 0.0];

        return [
            'mahasiswa_id' => Mahasiswa::factory(),
            'jenis_tes' => $jenis,
            'skor_asli' => $skor,
            'level_cefr' => $konversi['level'],
            'posisi_band' => $konversi['posisi'],
            'tanggal_tes' => fake()->dateTimeBetween('-18 months', '-1 month')->format('Y-m-d'),
            'penyelenggara' => fake()->randomElement(['UPT Bahasa UNSUR', 'ETS Indonesia', 'IDP Indonesia']),
            'nomor_sertifikat' => strtoupper(fake()->bothify('??-########')),
        ];
    }

    /** Sertifikat dengan jenis tes & skor tertentu, konversi CEFR mengikuti. */
    public function dengan(string $jenisTes, float $skor): static
    {
        return $this->state(function () use ($jenisTes, $skor) {
            $konversi = SertifikatBahasa::konversiCefr($jenisTes, $skor)
                ?? ['level' => 'A1', 'posisi' => 0.0];

            return [
                'jenis_tes' => $jenisTes,
                'skor_asli' => $skor,
                'level_cefr' => $konversi['level'],
                'posisi_band' => $konversi['posisi'],
            ];
        });
    }

    /** Sertifikat yang sudah kedaluwarsa (di luar masa berlaku). */
    public function kedaluwarsa(): static
    {
        $bulan = (int) config('bahasa.masa_berlaku_bulan', 24);

        return $this->state(fn () => [
            'tanggal_tes' => now()->subMonths($bulan + 2)->toDateString(),
        ]);
    }
}
