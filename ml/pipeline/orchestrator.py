"""
Perangkai (orchestrator) seluruh tahap pipeline menjadi satu pemanggilan.

Dipakai oleh lapisan API (FastAPI) maupun skrip uji mandiri. Mengembalikan
struktur hasil siap-JSON untuk dikonsumsi Laravel: k terpilih, metrik
evaluasi, tabel evaluasi per-k (Elbow/Silhouette), profil klaster, serta
koordinat PCA per mahasiswa.
"""

from __future__ import annotations

import sklearn

from .evaluate import evaluate
from .feature_engineering import (
    BLOK_FITUR,
    FITUR_NUMERIK_DEFAULT,
    feature_engineering,
)
from .interpret import interpret_clusters
from .preprocess import preprocess
from .train import RANDOM_STATE, pilih_k_optimal, train_kmeans
from .validasi import (
    N_BOOTSTRAP_DEFAULT,
    stabilitas_bootstrap,
    uji_beda_kruskal,
)

# Ambang volume data minimum sesuai Batasan Masalah (100 mahasiswa aktif
# >= 3 semester). Di bawah ini hasil tetap dihitung TAPI diberi peringatan
# agar tidak diklaim sebagai bukti kualitas (lihat CLAUDE.md §2 & §8).
AMBANG_VOLUME_MINIMUM = 100


def jalankan_klasterisasi(
    data: list[dict],
    fitur: list[str] | None = None,
    k: int | None = None,
    k_min: int = 2,
    k_max: int = 8,
    skema_penskalaan: str = "standard",
    konfigurasi_label: dict | None = None,
    n_bootstrap: int = N_BOOTSTRAP_DEFAULT,
    pembobotan: bool = True,
) -> dict:
    """
    Jalankan klasterisasi K-Means ujung-ke-ujung.

    Parameter
    ---------
    data : list[dict]
        Data mahasiswa + fitur turunan dari Laravel.
    fitur : list[str] | None
        Atribut yang dipakai; None → FITUR_NUMERIK_DEFAULT.
    k : int | None
        Jumlah klaster. None → ditentukan otomatis via Elbow (siku WCSS)
        pada rentang [k_min, k_max]; Silhouette/DBI sebagai evaluasi.
    k_min, k_max : int
        Rentang pencarian k saat k otomatis.
    skema_penskalaan : str
        "standard" atau "minmax".
    n_bootstrap : int
        Iterasi bootstrap untuk uji stabilitas Jaccard; 0 = lewati.
    pembobotan : bool
        True → terapkan bobot blok 45/35/20 (akademik/non-akademik/bahasa).
        False → seluruh fitur berbobot sama (pembanding untuk laporan).

    Mengembalikan
    -------------
    dict
        Struktur hasil siap-JSON (lihat modul schemas untuk bentuk pastinya).
    """
    fitur = fitur or list(FITUR_NUMERIK_DEFAULT)

    # 1) Pra-pemrosesan.
    df = preprocess(data)

    # 2) Rekayasa fitur (seleksi + encoding + penskalaan + pembobotan blok).
    X, nama_fitur, _scaler, bobot = feature_engineering(
        df, fitur, skema_penskalaan, pembobotan
    )

    # 3) Penentuan k.
    if k is None:
        k_terpilih, tabel_evaluasi = pilih_k_optimal(X, k_min, k_max)
        metode_k = "otomatis (Elbow — siku WCSS)"
    else:
        k_terpilih = int(k)
        # Tetap hitung tabel evaluasi rentang untuk grafik Elbow/Silhouette.
        try:
            _, tabel_evaluasi = pilih_k_optimal(X, k_min, k_max)
        except ValueError:
            tabel_evaluasi = []
        metode_k = "manual (ditentukan pengguna)"

    # 4) Pelatihan model final pada k terpilih.
    model = train_kmeans(X, k_terpilih)

    # 5) Evaluasi metrik internal.
    metrik = evaluate(model, X)

    # 6) Interpretasi & visualisasi.
    fitur_asli = [f for f in FITUR_NUMERIK_DEFAULT if f in df.columns]
    profil_klaster, titik = interpret_clusters(
        model, df, X, fitur_asli, nama_fitur, konfigurasi_label
    )

    # 7) Validasi lanjutan (PELENGKAP): stabilitas bootstrap-Jaccard & uji
    #    beda antar-klaster Kruskal-Wallis. Bernilai None bila tak terdefinisi
    #    (mis. hanya 1 klaster / data terlalu sedikit).
    stabilitas = stabilitas_bootstrap(
        X, model.labels_, k_terpilih, n_bootstrap=n_bootstrap
    )
    uji_beda = uji_beda_kruskal(df, fitur_asli, model.labels_)

    return {
        "k_terpilih": int(k_terpilih),
        "metode_pemilihan_k": metode_k,
        "fitur_dipakai": nama_fitur,
        "pembobotan": bool(pembobotan),
        "bobot_fitur": bobot,
        "bobot_blok": {nama: blok["bobot"] for nama, blok in BLOK_FITUR.items()},
        "skema_penskalaan": skema_penskalaan,
        "random_state": int(RANDOM_STATE),
        "versi_algoritma": f"scikit-learn {sklearn.__version__}",
        "jumlah_data": int(len(df)),
        "metrik": metrik,
        "evaluasi_k": tabel_evaluasi,
        "profil_klaster": profil_klaster,
        "hasil": titik,
        "stabilitas": stabilitas,
        "uji_beda": uji_beda,
        "peringatan": _susun_peringatan(df, pembobotan),
    }


def _susun_peringatan(df, pembobotan: bool) -> list[str]:
    """Kumpulkan peringatan kejujuran data untuk ditampilkan ke pengguna."""
    peringatan: list[str] = []
    jumlah = int(len(df))

    if jumlah < AMBANG_VOLUME_MINIMUM:
        peringatan.append(
            f"Volume data ({jumlah}) di bawah ambang minimum "
            f"({AMBANG_VOLUME_MINIMUM} mahasiswa). Hasil bersifat indikatif/"
            "simulasi — JANGAN diklaim sebagai bukti kualitas klaster."
        )

    # Proporsi Skor Bahasa hasil imputasi wajib dilaporkan: bila mayoritas
    # mahasiswa belum punya sertifikat, fitur F8 nyaris tidak membawa
    # informasi pembeda dan klaster tidak boleh ditafsirkan seolah-olah
    # kemampuan bahasanya terukur.
    if "bahasa_diimputasi" in df.columns and jumlah > 0:
        terimputasi = int(df["bahasa_diimputasi"].sum())
        if terimputasi:
            persen = terimputasi / jumlah * 100
            pesan = (
                f"{terimputasi} dari {jumlah} mahasiswa ({persen:.1f}%) tidak memiliki "
                "sertifikat bahasa yang berlaku; Skor Bahasa (F8) mereka diimputasi "
                "pada level terendah (A1) — bukan hasil pengukuran."
            )
            if persen >= 50:
                pesan += (
                    " Karena melebihi separuh data, fitur F8 hampir tidak membawa "
                    "informasi pembeda pada klasterisasi ini."
                )
            peringatan.append(pesan)

    if pembobotan:
        peringatan.append(
            "Fitur diberi bobot per blok (akademik 45%, non-akademik 35%, bahasa 20%) "
            "mengikuti proporsi Pedoman Mawapres BPTI. Bobot memengaruhi jarak "
            "antar-mahasiswa, sehingga hasil tidak dapat dibandingkan langsung dengan "
            "eksekusi tanpa pembobotan."
        )

    return peringatan
