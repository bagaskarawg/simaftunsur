<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Mahasiswa FT UNSUR</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { color: #1e293b; font-size: 9px; margin: 0; }
        h1 { font-size: 15px; margin: 0; }
        .muted { color: #64748b; }
        .header { border-bottom: 2px solid #1e3a8a; padding-bottom: 8px; margin-bottom: 10px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #e2e8f0; padding: 4px 5px; text-align: left; }
        table.data th { background: #f1f5f9; font-size: 8.5px; }
        table.data td.num, table.data th.num { text-align: right; }
        .foot { margin-top: 14px; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Data Mahasiswa</h1>
        <div class="muted">Fakultas Teknik, Universitas Suryakancana (SIMAFTUNSUR)</div>
        <div class="muted">
            {{ count($mahasiswa) }} mahasiswa
            @if (! empty($filter)) — filter aktif: {{ implode(' · ', $filter) }} @endif
        </div>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>NPM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th class="num">Angk.</th>
                <th class="num">Smt.</th>
                <th>Status</th>
                <th class="num">IPK Rata</th>
                <th class="num">IPK Akhir</th>
                <th class="num">Prestasi</th>
                <th class="num">Kegiatan</th>
                <th class="num">Pengabdian</th>
                <th class="num">Bahasa*</th>
                <th>Level CEFR</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswa as $m)
                @php $sertifikat = $m->sertifikatBahasaTerbaik(); @endphp
                <tr>
                    <td>{{ $m->npm }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->programStudi?->nama }}</td>
                    <td class="num">{{ $m->angkatan }}</td>
                    <td class="num">{{ $m->semester_aktif }}</td>
                    <td>{{ str_replace('_', '-', (string) $m->status) }}</td>
                    <td class="num">{{ number_format($m->ipkRataRata(), 2) }}</td>
                    <td class="num">{{ $m->ipkTerakhir() !== null ? number_format($m->ipkTerakhir(), 2) : '-' }}</td>
                    <td class="num">{{ $m->skorPrestasi() }}</td>
                    <td class="num">{{ $m->skorKegiatan() }}</td>
                    <td class="num">{{ $m->skorPengabdian() }}</td>
                    <td class="num">{{ number_format($m->skorBahasa(), 2) }}</td>
                    <td>{{ $sertifikat?->level_cefr ?? '(belum terverifikasi)' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="foot">
        Dicetak {{ $dicetak }}@if ($oleh) oleh {{ $oleh }}@endif.
        *Kolom Bahasa memuat skor bahasa TERVERIFIKASI. Nilai "(belum terverifikasi)" berarti mahasiswa belum
        memiliki sertifikat bahasa yang berlaku, sehingga skornya diisi nilai terendah (A1) — ini menandakan
        kemampuannya BELUM DIUKUR, bukan terbukti rendah.
    </div>
</body>
</html>
