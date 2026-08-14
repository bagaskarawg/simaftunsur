"""
Tahap rekayasa fitur (feature engineering).

Memilih atribut yang dipakai untuk klasterisasi, melakukan one-hot encoding
pada atribut kategorikal (program studi), menyeragamkan skala antar-fitur
memakai StandardScaler (default) atau MinMaxScaler, lalu menerapkan BOBOT BLOK
FITUR. Penyeragaman skala penting karena K-Means berbasis jarak Euclidean —
fitur berskala besar (mis. semester) akan mendominasi bila tidak diskalakan.
"""

from __future__ import annotations

import math

import numpy as np
import pandas as pd
from sklearn.preprocessing import MinMaxScaler, StandardScaler

# Fitur numerik bawaan untuk klasterisasi profil mahasiswa.
# F1–F4 diturunkan dari riwayat IPK per semester (lihat Model Mahasiswa di
# Laravel: ipkRataRata(), ipkTerakhir(), tren(), konsistensi()); F5–F7 dari
# rubrik SKKM; F8 dari level CEFR sertifikat bahasa.
# semester_aktif TIDAK termasuk 8 fitur inti (bisa ditambahkan eksplisit lewat
# parameter `fitur` bila ingin dipakai sebagai konteks).
FITUR_NUMERIK_DEFAULT = [
    "ipk_rata_rata",
    "ipk_terakhir",
    "tren",
    "konsistensi",
    "skor_prestasi",
    "skor_kegiatan",
    "skor_pengabdian",
    "skor_bahasa",
]

# Fitur numerik tambahan yang valid dipakai bila diminta eksplisit via `fitur`,
# meski bukan bagian 8 fitur inti.
FITUR_NUMERIK_OPSIONAL = [
    "semester_aktif",
]

# Atribut kategorikal yang didukung untuk one-hot encoding.
FITUR_KATEGORIKAL = ["program_studi"]

# ---------------------------------------------------------------------------
# Bobot blok fitur
# ---------------------------------------------------------------------------
# Proporsi kontribusi tiap BLOK fitur terhadap jarak antar-mahasiswa. Angkanya
# mengikuti proporsi komponen penilaian pada Pedoman Pemilihan Mahasiswa
# Berprestasi (BPTI): capaian akademik 45%, capaian non-akademik 35%, dan
# kemampuan bahasa 20%.
#
# CATATAN PENTING — ini BUKAN penjumlahan berbobot untuk memeringkat mahasiswa
# (yang akan menjadikannya SAW/WP). Tidak ada skor tunggal yang dihasilkan;
# bobot hanya mengatur seberapa besar tiap blok memengaruhi JARAK pada K-Means
# yang tetap unsupervised.
BLOK_FITUR: dict[str, dict] = {
    "akademik": {
        "bobot": 0.45,
        "fitur": ["ipk_rata_rata", "ipk_terakhir", "tren", "konsistensi"],
    },
    "non_akademik": {
        "bobot": 0.35,
        "fitur": ["skor_prestasi", "skor_kegiatan", "skor_pengabdian"],
    },
    "bahasa": {
        "bobot": 0.20,
        "fitur": ["skor_bahasa"],
    },
}


def bobot_per_fitur(nama_fitur: list[str]) -> dict[str, float]:
    """
    Bagi bobot tiap blok rata kepada fitur anggotanya, lalu normalkan terhadap
    fitur yang benar-benar dipakai.

    Fitur di luar seluruh blok (mis. semester_aktif atau hasil one-hot prodi)
    diberi bobot sisa yang dibagi rata; bila tidak ada sisa, bobotnya kecil
    tetapi tidak nol agar informasinya tidak hilang sama sekali.

    Mengembalikan peta {nama_fitur: bobot} yang jumlahnya 1,0.
    """
    bobot: dict[str, float] = {}

    for blok in BLOK_FITUR.values():
        anggota = [f for f in blok["fitur"] if f in nama_fitur]
        if not anggota:
            continue
        # Bobot blok dibagi rata ke fitur anggotanya yang tersedia.
        for fitur in anggota:
            bobot[fitur] = blok["bobot"] / len(anggota)

    # Fitur di luar blok (konteks/one-hot) — beri porsi kecil yang seragam.
    lainnya = [f for f in nama_fitur if f not in bobot]
    if lainnya:
        sisa = max(0.0, 1.0 - sum(bobot.values()))
        porsi = (sisa if sisa > 0 else 0.05) / len(lainnya)
        for fitur in lainnya:
            bobot[fitur] = porsi

    total = sum(bobot.values())
    if total <= 0:
        # Tidak ada bobot yang bisa dihitung → seragam.
        return {f: 1.0 / len(nama_fitur) for f in nama_fitur}

    return {f: b / total for f, b in bobot.items()}


def terapkan_bobot(X: np.ndarray, nama_fitur: list[str]) -> tuple[np.ndarray, dict[str, float]]:
    """
    Kalikan tiap kolom fitur dengan AKAR bobotnya.

    Akar, bukan bobot itu sendiri, karena jarak Euclidean kuadrat menjumlahkan
    (a_j * selisih_j)^2 = a_j^2 * selisih_j^2. Dengan a_j = sqrt(w_j),
    kontribusi tiap fitur terhadap jarak kuadrat menjadi tepat sebesar w_j —
    sesuai proporsi blok yang diniatkan. Bila memakai w_j langsung, kontribusi
    nyatanya menjadi w_j^2 (blok bahasa 0,20 akan turun jadi 0,04).

    Mengembalikan (X_berbobot, peta bobot yang dipakai).
    """
    bobot = bobot_per_fitur(nama_fitur)
    pengali = np.array([math.sqrt(bobot[f]) for f in nama_fitur], dtype=float)

    return X * pengali, bobot


def feature_engineering(
    df: pd.DataFrame,
    fitur: list[str] | None = None,
    skema_penskalaan: str = "standard",
    pembobotan: bool = True,
) -> tuple[np.ndarray, list[str], object, dict[str, float]]:
    """
    Bentuk matriks fitur terskala (dan berbobot) dari DataFrame bersih.

    Parameter
    ---------
    df : pandas.DataFrame
        Keluaran tahap preprocess.
    fitur : list[str] | None
        Daftar nama atribut yang dipakai. Bila None, memakai
        FITUR_NUMERIK_DEFAULT. Boleh menyertakan "program_studi" untuk
        mengikutkan prodi (akan di-one-hot).
    skema_penskalaan : str
        "standard" (StandardScaler, default) atau "minmax" (MinMaxScaler).
    pembobotan : bool
        True (default) menerapkan bobot blok 45/35/20. False membuat seluruh
        fitur berbobot sama — dipakai untuk pembanding pada laporan.

    Mengembalikan
    -------------
    tuple
        (X, nama_fitur, scaler, bobot)
        - X : np.ndarray matriks fitur terskala (dan berbobot).
        - nama_fitur : list[str] nama kolom akhir (termasuk hasil one-hot).
        - scaler : objek scaler yang sudah dilatih (untuk audit/reuse).
        - bobot : dict[str, float] bobot final tiap fitur; kosong bila
          pembobotan dimatikan.
    """
    fitur = list(fitur) if fitur else list(FITUR_NUMERIK_DEFAULT)

    numerik_valid = set(FITUR_NUMERIK_DEFAULT) | set(FITUR_NUMERIK_OPSIONAL)
    kolom_numerik = [k for k in fitur if k in numerik_valid and k in df.columns]
    kolom_kategorikal = [k for k in fitur if k in FITUR_KATEGORIKAL and k in df.columns]

    if not kolom_numerik and not kolom_kategorikal:
        raise ValueError(
            "Tidak ada fitur valid yang dapat dipakai. "
            f"Diminta: {fitur}; tersedia di data: {list(df.columns)}."
        )

    bagian = []
    nama_fitur: list[str] = []

    # Fitur numerik.
    if kolom_numerik:
        bagian.append(df[kolom_numerik].to_numpy(dtype=float))
        nama_fitur.extend(kolom_numerik)

    # Fitur kategorikal → one-hot (pakai pandas agar tanpa dependensi versi
    # OneHotEncoder yang berubah-ubah antar rilis scikit-learn).
    if kolom_kategorikal:
        dummies = pd.get_dummies(
            df[kolom_kategorikal], prefix=kolom_kategorikal, dtype=float
        )
        bagian.append(dummies.to_numpy(dtype=float))
        nama_fitur.extend(dummies.columns.tolist())

    matriks = np.hstack(bagian)

    scaler = _buat_scaler(skema_penskalaan)
    X = scaler.fit_transform(matriks)

    bobot: dict[str, float] = {}
    if pembobotan:
        X, bobot = terapkan_bobot(X, nama_fitur)

    return X, nama_fitur, scaler, bobot


def _buat_scaler(skema: str):
    """Kembalikan instance scaler sesuai skema yang diminta."""
    skema = (skema or "standard").lower()
    if skema == "minmax":
        return MinMaxScaler()
    if skema == "standard":
        return StandardScaler()
    raise ValueError(f"Skema penskalaan tidak dikenal: '{skema}' (pakai 'standard' atau 'minmax').")
