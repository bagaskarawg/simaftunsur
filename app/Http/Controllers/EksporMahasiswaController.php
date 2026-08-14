<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\NilaiIpkSemester;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Ekspor data mahasiswa ke CSV & PDF (catatan sidang 14 Agustus 2026).
 *
 * Filter pada halaman daftar diteruskan lewat query string dengan alias yang
 * SAMA seperti atribut #[Url] komponen (q, prodi, angkatan, status, jk,
 * ipkmin, ipkmaks), sehingga yang terekspor persis sama dengan yang terlihat
 * operator di layar.
 */
class EksporMahasiswaController extends Controller
{
    /** Judul kolom ekspor, dipakai bersama oleh CSV & PDF. */
    private const KOLOM = [
        'NPM', 'Nama', 'NIK', 'Prodi', 'Angkatan', 'Semester', 'Jenis Kelamin', 'Status',
        'Email', 'No. Telepon', 'No. Telepon Orang Tua', 'Alamat',
        'IPK Rata-rata', 'IPK Terakhir', 'Tren IPK', 'Konsistensi IPK',
        'Skor Prestasi', 'Skor Kegiatan', 'Skor Pengabdian',
        'Skor Bahasa Terverifikasi', 'Level CEFR',
    ];

    public function csv(Request $request): StreamedResponse
    {
        abort_unless($request->user()?->can('mahasiswa.lihat'), 403);

        $mahasiswa = $this->kueriTersaring($request)->get();

        return response()->streamDownload(function () use ($mahasiswa) {
            $handle = fopen('php://output', 'w');
            // BOM agar Excel di Windows mengenali UTF-8.
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, self::KOLOM);
            foreach ($mahasiswa as $m) {
                fputcsv($handle, array_values($this->baris($m)));
            }
            fclose($handle);
        }, 'data-mahasiswa-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function pdf(Request $request): Response
    {
        abort_unless($request->user()?->can('mahasiswa.lihat'), 403);

        $mahasiswa = $this->kueriTersaring($request)->get();

        $pdf = Pdf::loadView('mahasiswa.pdf', [
            'mahasiswa' => $mahasiswa,
            'filter' => $this->ringkasanFilter($request),
            'dicetak' => now()->format('d-m-Y H:i'),
            'oleh' => $request->user()?->nama,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-mahasiswa-'.now()->format('Ymd-His').'.pdf');
    }

    /**
     * Kueri mahasiswa dengan filter yang sama persis seperti halaman daftar.
     *
     * @return Builder<Mahasiswa>
     */
    private function kueriTersaring(Request $request): Builder
    {
        $kataKunci = trim((string) $request->query('q', ''));
        $prodi = (string) $request->query('prodi', '');
        $angkatan = (string) $request->query('angkatan', '');
        $status = (string) $request->query('status', '');
        $jk = (string) $request->query('jk', '');
        $ipkMin = $request->query('ipkmin');
        $ipkMaks = $request->query('ipkmaks');

        return Mahasiswa::query()
            ->with(['programStudi', 'nilaiIpkSemester', 'prestasi', 'kegiatanKemahasiswaan', 'pengabdianHibah', 'sertifikatBahasa'])
            ->when($kataKunci !== '', function ($kueri) use ($kataKunci) {
                $istilah = '%'.$kataKunci.'%';
                $kueri->where(fn ($w) => $w->where('npm', 'like', $istilah)
                    ->orWhere('nama', 'like', $istilah));
            })
            ->when($prodi !== '', fn ($k) => $k->where('program_studi_id', $prodi))
            ->when($angkatan !== '', fn ($k) => $k->where('angkatan', $angkatan))
            ->when($status !== '', fn ($k) => $k->where('status', $status))
            ->when($jk !== '', fn ($k) => $k->where('jenis_kelamin', $jk))
            ->when(is_numeric($ipkMin) || is_numeric($ipkMaks), fn ($k) => $k->whereIn(
                'id',
                $this->idDenganRentangIpk(
                    is_numeric($ipkMin) ? (float) $ipkMin : null,
                    is_numeric($ipkMaks) ? (float) $ipkMaks : null,
                ),
            ))
            ->orderBy('npm');
    }

    /**
     * ID mahasiswa yang rata-rata IPK-nya berada di rentang tertentu.
     * Nilai sudah di-cast float (aman dari injeksi) dan diinterpolasi langsung
     * karena binding pada havingRaw tidak andal lintas driver.
     *
     * @return Collection<int, int>
     */
    private function idDenganRentangIpk(?float $min, ?float $maks): Collection
    {
        return NilaiIpkSemester::query()
            ->select('mahasiswa_id')
            ->groupBy('mahasiswa_id')
            ->when($min !== null, fn ($s) => $s->havingRaw('avg(ipk) >= '.$min))
            ->when($maks !== null, fn ($s) => $s->havingRaw('avg(ipk) <= '.$maks))
            ->pluck('mahasiswa_id');
    }

    /**
     * Satu baris ekspor untuk seorang mahasiswa.
     *
     * @return array<string, string|int|float|null>
     */
    private function baris(Mahasiswa $m): array
    {
        $sertifikat = $m->sertifikatBahasaTerbaik();

        return [
            'npm' => $m->npm,
            'nama' => $m->nama,
            'nik' => $m->nik,
            'prodi' => $m->programStudi?->nama,
            'angkatan' => $m->angkatan,
            'semester' => $m->semester_aktif,
            'jenis_kelamin' => $m->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
            'status' => str_replace('_', '-', (string) $m->status),
            'email' => $m->email,
            'telepon' => $m->nomor_telepon,
            'telepon_ortu' => $m->nomor_telepon_orang_tua,
            'alamat' => $m->alamat,
            'ipk_rata_rata' => number_format($m->ipkRataRata(), 2, ',', ''),
            'ipk_terakhir' => $m->ipkTerakhir() !== null ? number_format($m->ipkTerakhir(), 2, ',', '') : '-',
            'tren' => number_format($m->tren(), 4, ',', ''),
            'konsistensi' => number_format($m->konsistensi(), 4, ',', ''),
            'skor_prestasi' => $m->skorPrestasi(),
            'skor_kegiatan' => $m->skorKegiatan(),
            'skor_pengabdian' => $m->skorPengabdian(),
            'skor_bahasa' => number_format($m->skorBahasa(), 2, ',', ''),
            // Tanpa sertifikat berlaku, kemampuan bahasa BELUM TERVERIFIKASI —
            // ditandai agar tidak terbaca sebagai hasil tes yang rendah.
            'cefr' => $sertifikat?->level_cefr ?? '(belum terverifikasi)',
        ];
    }

    /**
     * Ringkasan filter aktif untuk dicantumkan di kepala PDF.
     *
     * @return array<int, string>
     */
    private function ringkasanFilter(Request $request): array
    {
        $peta = [
            'q' => 'Pencarian',
            'prodi' => 'Prodi (ID)',
            'angkatan' => 'Angkatan',
            'status' => 'Status',
            'jk' => 'Jenis kelamin',
            'ipkmin' => 'IPK minimum',
            'ipkmaks' => 'IPK maksimum',
        ];

        $aktif = [];
        foreach ($peta as $kunci => $label) {
            $nilai = trim((string) $request->query($kunci, ''));
            if ($nilai !== '') {
                $aktif[] = "{$label}: {$nilai}";
            }
        }

        return $aktif;
    }
}
