<?php

use App\Models\SertifikatBahasa;
use Tests\TestCase;

// Konversi membaca tabel dari config/bahasa.php, jadi butuh aplikasi ter-boot.
uses(TestCase::class);

/**
 * Konversi skor berbagai jenis tes bahasa ke level CEFR (fitur F8).
 * Angka acuan berasal dari tabel resmi penyelenggara tes — lihat config/bahasa.php.
 */
it('memetakan skor TOEFL ITP ke level CEFR sesuai tabel ETS', function (float $skor, string $level) {
    expect(SertifikatBahasa::konversiCefr('toefl_itp', $skor)['level'])->toBe($level);
})->with([
    [320, 'A1'],
    [342, 'A1'],
    [343, 'A2'],
    [432, 'A2'],
    [433, 'B1'],
    [500, 'B1'],
    [543, 'B2'],
    [619, 'B2'],
    [620, 'C1'],
    [677, 'C1'],
]);

it('memetakan skor IELTS ke level CEFR', function (float $skor, string $level) {
    expect(SertifikatBahasa::konversiCefr('ielts', $skor)['level'])->toBe($level);
})->with([
    [3.0, 'A1'],
    [4.5, 'A2'],
    [5.5, 'B1'],
    [6.5, 'B2'],
    [7.5, 'C1'],
    [9.0, 'C2'],
]);

it('memetakan skor TOEIC L&R ke level CEFR dan berhenti di C1', function (float $skor, string $level) {
    expect(SertifikatBahasa::konversiCefr('toeic_lr', $skor)['level'])->toBe($level);
})->with([
    [200, 'A1'],
    [400, 'A2'],
    [600, 'B1'],
    [800, 'B2'],
    [990, 'C1'], // TOEIC tidak memetakan C2 — plafonnya C1.
]);

it('menghitung posisi relatif di dalam band CEFR', function () {
    // TOEFL ITP band B1 = 433–542 (lebar 109, ETS 2023). Skor 487,5 tepat di tengah.
    $hasil = SertifikatBahasa::konversiCefr('toefl_itp', 487.5);

    expect($hasil['level'])->toBe('B1')
        ->and($hasil['posisi'])->toBeGreaterThan(0.49)
        ->and($hasil['posisi'])->toBeLessThan(0.51);
});

it('memberi posisi penuh pada band yang hanya satu titik', function () {
    // Skala iBT 1–6: C2 hanya bernilai 6,0.
    $hasil = SertifikatBahasa::konversiCefr('toefl_ibt_2026', 6.0);

    expect($hasil['level'])->toBe('C2')
        ->and($hasil['posisi'])->toBe(1.0);
});

it('menjepit skor di luar tabel ke band terdekat', function () {
    $terlaluRendah = SertifikatBahasa::konversiCefr('toefl_itp', 100);
    $terlaluTinggi = SertifikatBahasa::konversiCefr('toefl_itp', 800);

    expect($terlaluRendah['level'])->toBe('A1')
        ->and($terlaluRendah['posisi'])->toBe(0.0)
        ->and($terlaluTinggi['level'])->toBe('C1')
        ->and($terlaluTinggi['posisi'])->toBe(1.0);
});

it('menahan skor di celah antar-band pada band yang lebih rendah', function (string $jenis, float $skor, string $level) {
    // Tabel CEFR memiliki celah antar-band (mis. IELTS B1 berakhir 5,5 dan B2
    // mulai 6,0). Skor di celah itu BELUM mencapai ambang band berikutnya,
    // sehingga harus tetap dihitung sebagai band di bawahnya — bukan melompat
    // ke level tertinggi.
    $hasil = SertifikatBahasa::konversiCefr($jenis, $skor);

    expect($hasil['level'])->toBe($level)
        ->and($hasil['posisi'])->toBe(1.0);
})->with([
    ['ielts', 4.75, 'A2'],
    ['ielts', 5.75, 'B1'],
    ['ielts', 6.75, 'B2'],
    ['ielts', 8.25, 'C1'],
    ['toefl_ibt_2026', 1.75, 'A1'],
    ['toefl_ibt_2026', 3.75, 'B1'],
    ['toefl_ibt_2026', 5.75, 'C1'],
]);

it('mengembalikan null untuk tes yang belum punya tabel konversi resmi', function () {
    expect(SertifikatBahasa::konversiCefr('toep', 500))->toBeNull()
        ->and(SertifikatBahasa::konversiCefr('acept', 500))->toBeNull();
});

it('menyusun nilai fitur F8 dari urutan CEFR ditambah posisi band', function () {
    $sertifikat = new SertifikatBahasa([
        'jenis_tes' => 'toefl_itp',
        'skor_asli' => 501,
        'level_cefr' => 'B1',
        'posisi_band' => 0.5,
    ]);

    // B1 = urutan 3, ditambah posisi 0,5.
    expect($sertifikat->nilaiFitur())->toBe(3.5);
});
