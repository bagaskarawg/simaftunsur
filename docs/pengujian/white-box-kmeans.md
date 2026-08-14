# Pengujian White Box — Pipeline K-Means SIMAFTUNSUR

> Bahan BAB IV subbab Pengujian. Melengkapi Black Box (`docs/pengujian/rekap-hasil.md`)
> yang menguji perilaku dari sisi pengguna. White Box di sini menguji STRUKTUR
> INTERNAL kode inti algoritma memakai **basis path testing** (Pressman & Maxim, 2020).
>
> Berkas uji: `ml/tests/test_basis_path_train.py` · `ml/tests/test_bobot.py`
> Terakhir dijalankan: 14 Agustus 2026

---

## 1. Ruang Lingkup

Pengujian white box difokuskan pada modul yang memuat **logika algoritma**, bukan
pada CRUD modul pendukung:

| Modul | Berkas | Alasan diuji |
|---|---|---|
| Pelatihan model | `ml/pipeline/train.py` | Inti K-Means & pemilihan k (Elbow) |
| Rekayasa fitur | `ml/pipeline/feature_engineering.py` | Penskalaan & pembobotan blok fitur |

## 2. Metode

Basis path testing menurunkan jumlah **jalur independen** minimum dari
**kompleksitas siklomatik** V(G) pada graf alir tiap fungsi:

```
V(G) = E − N + 2      (E = jumlah sisi, N = jumlah simpul)
V(G) = P + 1          (P = jumlah simpul predikat/percabangan)
```

Rumus kedua yang dipakai di sini karena lebih ringkas untuk kode terstruktur.
Jumlah kasus uji minimum = V(G).

## 3. Perhitungan Kompleksitas Siklomatik

### 3.1 `train_kmeans(X, k, random_state)`

Simpul predikat:
1. `if k < 2`
2. `if k > len(X)`

**V(G) = 2 + 1 = 3** → minimum 3 jalur independen.

| Jalur | Kondisi | Keluaran yang diharapkan | Kasus uji |
|---|---|---|---|
| WB-TRAIN-1 | k sah (2 ≤ k ≤ n) | Model terlatih, `cluster_centers_` berukuran (k, fitur) | `test_wb_train_1_jalur_normal` |
| WB-TRAIN-2 | k < 2 | `ValueError` "k harus >= 2" | `test_wb_train_2_jalur_k_kurang_dari_dua` |
| WB-TRAIN-3 | k > jumlah data | `ValueError` "tidak boleh melebihi jumlah data" | `test_wb_train_3_jalur_k_melebihi_jumlah_data` |

Kasus tambahan (bukan jalur baru, menguji reprodusibilitas):
`test_wb_train_4_hasil_reprodusibel` — dua pelatihan dengan `random_state=42`
menghasilkan label & inertia identik.

### 3.2 `pilih_k_optimal(X, k_min, k_max, random_state)`

Simpul predikat:
1. `if jumlah < 3`
2. `min(k_max, jumlah - 1)` — penjepitan batas atas
3. `min(k_min, batas_atas)` — penjepitan batas bawah
4. `for k in range(...)` — perulangan
5. `if len(set(label)) < 2` → `continue`
6. `if not tabel` → galat

**V(G) = 5 + 1 = 6**, namun dua penjepitan (2 & 3) diuji dalam satu kasus
sehingga terpakai **5 kasus uji**.

| Jalur | Kondisi | Keluaran yang diharapkan | Kasus uji |
|---|---|---|---|
| WB-PILIHK-1 | Data cukup, semua k valid | Tabel evaluasi lengkap k=2..5; nilai metrik berada di rentang sah | `test_wb_pilihk_1_jalur_normal` |
| WB-PILIHK-2 | Jumlah data < 3 | `ValueError` "Data terlalu sedikit" | `test_wb_pilihk_2_jalur_data_terlalu_sedikit` |
| WB-PILIHK-3 | k_max > n − 1 | Batas atas dijepit ke n − 1 | `test_wb_pilihk_3_jalur_kmax_dijepit` |
| WB-PILIHK-4 | k_min > n − 1 | k_min diturunkan ke n − 1 | `test_wb_pilihk_4_jalur_batas_atas_dibawah_kmin` |
| WB-PILIHK-5 | Semua titik identik | Setiap k gagal membentuk ≥ 2 klaster → `ValueError` "Gagal membentuk klaster" | `test_wb_pilihk_5_jalur_klaster_tunggal_dilewati_dan_tabel_kosong` |

> **Temuan pengujian.** Jalur WB-PILIHK-4 semula menaikkan batas atas ke `k_min`,
> sehingga k dapat melampaui (n − 1) dan perhitungan Silhouette gagal dengan pesan
> galat pustaka yang tidak informatif. Kode diperbaiki: yang dijepit adalah k_min
> (diturunkan), bukan batas atas (dinaikkan). Ini contoh nyata manfaat pengujian
> white box — cacat tersebut tidak terlihat dari pengujian black box karena
> antarmuka tidak pernah mengirim k_min sebesar itu.

### 3.3 `_knee_elbow(ks, inertias)` — deteksi siku Elbow

Simpul predikat:
1. `if len(ks) == 1`
2. `(x.max() - x.min()) or 1.0` — pengaman pembagi sumbu-x
3. `(y.max() - y.min()) or 1.0` — pengaman pembagi sumbu-y

**V(G) = 3 + 1 = 4** → 4 jalur independen.

| Jalur | Kondisi | Keluaran yang diharapkan | Kasus uji |
|---|---|---|---|
| WB-KNEE-1 | Hanya satu kandidat k | k tunggal dikembalikan | `test_wb_knee_1_jalur_satu_kandidat` |
| WB-KNEE-2 | Kurva bersiku tegas | k pada titik siku (k = 3) | `test_wb_knee_2_jalur_siku_jelas` |
| WB-KNEE-3 | Seluruh inertia sama | Pembagi diamankan, tidak terjadi pembagian nol | `test_wb_knee_3_jalur_inertia_datar` |
| WB-KNEE-4 | Penurunan linear | Tetap mengembalikan k yang sah | `test_wb_knee_4_jalur_penurunan_linear` |

### 3.4 `bobot_per_fitur()` & `terapkan_bobot()` — pembobotan blok

Diuji pada `ml/tests/test_bobot.py` (6 kasus), mencakup:

1. Bobot tiap blok terbagi rata ke fitur anggotanya (akademik 0,45/4; non-akademik 0,35/3; bahasa 0,20/1).
2. Total seluruh bobot = 1,0.
3. Pengali matriks = **√w**, bukan w.
4. Sumbangan tiap fitur terhadap **jarak Euclidean kuadrat** tepat sebesar w.
5. `pembobotan=False` menghasilkan standardisasi murni (μ = 0, σ = 1).
6. Bobot dinormalkan ulang bila salah satu blok tidak hadir.

Poin 3–4 adalah pembenaran matematis pembobotan: jarak kuadrat menjumlahkan
(aⱼ · selisihⱼ)² = aⱼ² · selisihⱼ². Dengan aⱼ = √wⱼ, sumbangan tiap fitur menjadi
tepat wⱼ. Bila dikalikan wⱼ langsung, sumbangan nyatanya menjadi wⱼ² — blok bahasa
yang diniatkan 0,20 akan merosot menjadi 0,04.

## 4. Hasil Eksekusi & Cakupan Kode

Perintah: `pytest --cov=pipeline --cov-report=term-missing`

| Modul | Pernyataan | Tidak tereksekusi | Cakupan |
|---|---|---|---|
| `pipeline/train.py` | 45 | 0 | **100%** |
| `pipeline/evaluate.py` | 12 | 0 | 100% |
| `pipeline/interpret.py` | 44 | 1 | 98% |
| `pipeline/pelabelan.py` | 61 | 4 | 93% |
| `pipeline/validasi.py` | 73 | 11 | 85% |
| `pipeline/preprocess.py` | 31 | 5 | 84% |
| `pipeline/feature_engineering.py` | 61 | 11 | 82% |
| **Total paket `pipeline`** | **380** | **41** | **89%** |

Seluruh 34 kasus uji berstatus **lulus**.

## 5. Kesimpulan

Modul inti algoritma (`train.py`) tercakup **100%** dan seluruh jalur independen
hasil perhitungan V(G) telah dieksekusi minimal satu kali. Pengujian menemukan
dan memperbaiki satu cacat penjepitan rentang k yang tidak terdeteksi pengujian
black box. Cakupan paket secara keseluruhan 89%; sisa pernyataan yang belum
tereksekusi berada pada cabang penanganan galat pustaka eksternal dan jalur
konfigurasi opsional yang tidak dipakai antarmuka saat ini.
