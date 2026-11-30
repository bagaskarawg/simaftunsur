<?php

/*
|--------------------------------------------------------------------------
| Konversi Sertifikat Bahasa Inggris → CEFR (Fitur F8)
|--------------------------------------------------------------------------
|
| Fitur klasterisasi ke-8 (Skor Bahasa) harus dapat menerima BERBAGAI jenis
| tes (TOEFL, IELTS, TOEIC, dst.) yang skalanya tidak sebanding satu sama
| lain. Konversi LANGSUNG antar-tes (mis. TOEFL ↔ IELTS) tidak dipakai karena
| tidak ada tabel resmi yang dapat disitasi — tabel semacam itu umumnya hanya
| terbit di laman komersial tanpa dasar studi.
|
| Yang dipakai adalah jembatan yang punya dasar resmi: SETIAP tes dipetakan ke
| CEFR (Common European Framework of Reference) oleh penyelenggaranya sendiri,
| lalu level CEFR itulah yang menjadi angka fitur.
|
| RUMUS NILAI FITUR (lihat App\Models\SertifikatBahasa::nilaiFitur()):
|
|     nilai = urutan_cefr + posisi_dalam_band
|
| dengan urutan_cefr A1=1 … C2=6 dan posisi_dalam_band = (skor − batas_bawah)
| / (batas_atas − batas_bawah), bernilai 0–1. Hasilnya kontinu (mis. TOEFL ITP
| 500 → B1 = 3 + 0,61 = 3,61) sehingga tidak menumpuk hanya pada enam nilai.
|
| SUMBER TABEL (seluruhnya terbitan penyelenggara tes):
|   - TOEFL ITP  : ETS (2023), "Mapping the TOEFL ITP Tests onto the Common
|                  European Framework of Reference: Executive Summary". Versi
|                  ETS 2012 (A2 337, B1 460, C1 627) tidak dipakai lagi.
|   - TOEFL iBT  : Papageorgiou, Tannenbaum, Bridgeman & Cho (2015), "The
|                  Association Between TOEFL iBT Test Scores and the CEFR
|                  Levels", ETS Research Memorandum RM-15-06.
|   - TOEFL iBT skala 1–6 : ETS (2026), skala baru berlaku 21 Januari 2026
|                  yang memang dirancang selaras CEFR.
|   - IELTS      : IELTS/Cambridge English, "IELTS and the CEFR".
|   - TOEIC L&R  : ETS, "Mapping the TOEIC Tests on the CEFR".
|
| KETERBATASAN YANG WAJIB DILAPORKAN (BAB III/IV):
|   1. IELTS menegaskan pemetaannya BUKAN kesetaraan eksak dan rentang band-nya
|      sengaja tumpang tindih di titik transisi. Titik potong di bawah dipilih
|      pada zona tumpang tindih agar pemetaan menjadi deterministik.
|   2. TOEIC L&R TIDAK memiliki level C2 — plafonnya C1.
|   3. TOEFL ITP tidak menguji Speaking & Writing, sehingga konstruk yang diukur
|      tidak sepenuhnya setara dengan iBT/IELTS.
|   4. ETS tidak memetakan TOEFL iBT total di bawah B1; batas A1/A2 pada tabel
|      iBT di bawah adalah ASUMSI sistem (ditandai 'asumsi' => true), bukan
|      angka resmi.
|
*/

return [

    /*
    | Masa berlaku sertifikat sejak tanggal tes. Sertifikat kedaluwarsa tidak
    | dipakai sebagai fitur (mengikuti kelaziman TOEFL/IELTS: 2 tahun).
    */
    'masa_berlaku_bulan' => 24,

    /*
    | Urutan level CEFR → angka dasar fitur.
    */
    'urutan_cefr' => [
        'A1' => 1,
        'A2' => 2,
        'B1' => 3,
        'B2' => 4,
        'C1' => 5,
        'C2' => 6,
    ],

    /*
    | Nilai fitur bagi mahasiswa yang TIDAK memiliki sertifikat berlaku.
    | Diperlakukan sebagai A1 (kemampuan BELUM TERVERIFIKASI — bukan terbukti
    | rendah), ditandai `bahasa_diimputasi` pada snapshot fitur agar jejaknya
    | auditable dan dapat dilaporkan apa adanya.
    |
    | JANGAN diubah menjadi 0. Pemegang sertifikat bernilai minimal 2,0; menaruh
    | kelompok tanpa sertifikat di 0 melebarkan jurang antar-kelompok dari satu
    | tingkat menjadi dua, sehingga porsi ragam fitur yang benar-benar mengukur
    | kemampuan turun dari 9,4% menjadi 5,4% (diukur atas 957 mahasiswa, eksekusi
    | 30 November 2026).
    | Logika "nol poin bila tanpa bukti" berlaku pada PENSKORAN (modul
    | Penyaringan Kandidat), bukan pada pembentukan fitur berbasis JARAK.
    */
    'nilai_tanpa_sertifikat' => 1.0,

    /*
    | Tabel konversi per jenis tes.
    |
    | 'rentang' : batas skor yang sah untuk validasi input.
    | 'tabel'   : [level => [batas_bawah, batas_atas]] — HARUS berurutan naik
    |             dan tidak tumpang tindih agar konversi deterministik.
    |             Bernilai null bila tabel resminya belum tersedia; pada kasus
    |             itu level CEFR diisi manual oleh operator.
    */
    'tes' => [

        'toefl_itp' => [
            'nama' => 'TOEFL ITP',
            'rentang' => [310, 677],
            'desimal' => 0,
            'tabel' => [
                'A1' => [310, 342],
                'A2' => [343, 432],
                'B1' => [433, 542],
                'B2' => [543, 619],
                'C1' => [620, 677],
            ],
            'catatan' => 'ETS (2023), skor total. Rentang di bawah 343 tidak dipetakan ETS; diperlakukan A1.',
        ],

        'toefl_ibt' => [
            'nama' => 'TOEFL iBT (skala 0–120, sebelum 2026)',
            'rentang' => [0, 120],
            'desimal' => 0,
            'tabel' => [
                'A1' => [0, 20],
                'A2' => [21, 41],
                'B1' => [42, 71],
                'B2' => [72, 94],
                'C1' => [95, 114],
                'C2' => [115, 120],
            ],
            'asumsi' => true,
            'catatan' => 'Cut score B1/B2/C1/C2 dari ETS RM-15-06 (2015). Batas A1 & A2 adalah asumsi sistem — ETS tidak memetakan skor total di bawah B1.',
        ],

        'toefl_ibt_2026' => [
            'nama' => 'TOEFL iBT (skala 1–6, sejak 21 Januari 2026)',
            'rentang' => [1, 6],
            'desimal' => 1,
            'tabel' => [
                'A1' => [1.0, 1.5],
                'A2' => [2.0, 2.5],
                'B1' => [3.0, 3.5],
                'B2' => [4.0, 4.5],
                'C1' => [5.0, 5.5],
                'C2' => [6.0, 6.0],
            ],
            'catatan' => 'Skala baru ETS memang dirancang selaras CEFR, jadi pemetaannya langsung.',
        ],

        'ielts' => [
            'nama' => 'IELTS Academic',
            'rentang' => [0, 9],
            'desimal' => 1,
            'tabel' => [
                'A1' => [0.0, 3.0],
                'A2' => [3.5, 4.5],
                'B1' => [5.0, 5.5],
                'B2' => [6.0, 6.5],
                'C1' => [7.0, 8.0],
                'C2' => [8.5, 9.0],
            ],
            'catatan' => 'IELTS menyatakan band-nya tumpang tindih di titik transisi (mis. 5.5 berada di antara B1 dan B2) dan pemetaan CEFR bukan kesetaraan eksak. Titik potong di atas dipilih agar deterministik.',
        ],

        'toeic_lr' => [
            'nama' => 'TOEIC Listening & Reading',
            'rentang' => [10, 990],
            'desimal' => 0,
            'tabel' => [
                'A1' => [10, 224],
                'A2' => [225, 549],
                'B1' => [550, 784],
                'B2' => [785, 944],
                'C1' => [945, 990],
            ],
            'catatan' => 'ETS memetakan TOEIC L&R hanya sampai C1 — tidak ada level C2.',
        ],

        'toep' => [
            'nama' => 'TOEP (Test of English Proficiency)',
            'rentang' => [0, 1000],
            'desimal' => 0,
            'tabel' => null,
            'catatan' => 'Tabel konversi CEFR resmi dari PLTI belum diperoleh. Level CEFR diisi manual oleh operator berdasarkan keterangan pada sertifikat.',
        ],

        'acept' => [
            'nama' => 'ACEPT (UGM)',
            'rentang' => [0, 1000],
            'desimal' => 0,
            'tabel' => null,
            'catatan' => 'Tabel konversi CEFR resmi belum diperoleh. Level CEFR diisi manual oleh operator.',
        ],

    ],

];
