"""U-08: pembobotan blok fitur (akademik 45% / non-akademik 35% / bahasa 20%).

Menguji tiga hal yang menentukan kebenaran metodologisnya:
  1. Bobot tiap blok terbagi rata ke fitur anggotanya dan totalnya 1,0.
  2. Pengali pada matriks adalah AKAR bobot, sehingga kontribusi tiap fitur
     terhadap JARAK KUADRAT persis sebesar bobotnya (bukan bobot kuadrat).
  3. pembobotan=False menghasilkan matriks standardisasi apa adanya.
"""
import numpy as np
import pytest

from pipeline.feature_engineering import (
    BLOK_FITUR,
    FITUR_NUMERIK_DEFAULT,
    bobot_per_fitur,
    feature_engineering,
    terapkan_bobot,
)
from pipeline.preprocess import preprocess


@pytest.fixture
def data_delapan_fitur() -> list[dict]:
    """Enam mahasiswa dengan seluruh 8 fitur terisi."""
    return [
        {
            "id": i + 1,
            "ipk_rata_rata": 2.5 + i * 0.2,
            "ipk_terakhir": 2.6 + i * 0.2,
            "tren": -0.1 + i * 0.05,
            "konsistensi": 0.3 - i * 0.03,
            "skor_prestasi": i * 8,
            "skor_kegiatan": i * 5,
            "skor_pengabdian": i * 3,
            "skor_bahasa": 1.0 + i * 0.6,
        }
        for i in range(6)
    ]


def test_u08_bobot_terbagi_rata_dan_total_satu():
    bobot = bobot_per_fitur(list(FITUR_NUMERIK_DEFAULT))

    assert np.isclose(sum(bobot.values()), 1.0)

    # Akademik: 0,45 dibagi 4 fitur.
    for fitur in BLOK_FITUR["akademik"]["fitur"]:
        assert np.isclose(bobot[fitur], 0.45 / 4)

    # Non-akademik: 0,35 dibagi 3 fitur.
    for fitur in BLOK_FITUR["non_akademik"]["fitur"]:
        assert np.isclose(bobot[fitur], 0.35 / 3)

    # Bahasa: 0,20 untuk satu fitur — fitur paling berpengaruh.
    assert np.isclose(bobot["skor_bahasa"], 0.20)


def test_u08_total_bobot_per_blok_sesuai_45_35_20():
    bobot = bobot_per_fitur(list(FITUR_NUMERIK_DEFAULT))

    for nama, blok in BLOK_FITUR.items():
        total = sum(bobot[f] for f in blok["fitur"])
        assert np.isclose(total, blok["bobot"]), nama


def test_u08_pengali_adalah_akar_bobot():
    nama_fitur = list(FITUR_NUMERIK_DEFAULT)
    X = np.ones((3, len(nama_fitur)))

    X_berbobot, bobot = terapkan_bobot(X, nama_fitur)

    for i, fitur in enumerate(nama_fitur):
        assert np.isclose(X_berbobot[0, i], np.sqrt(bobot[fitur]))


def test_u08_kontribusi_jarak_kuadrat_sesuai_bobot():
    """Inti pembenaran akar bobot: sumbangan tiap fitur ke jarak kuadrat = w."""
    nama_fitur = list(FITUR_NUMERIK_DEFAULT)
    # Dua titik yang berselisih tepat 1 pada SETIAP fitur.
    a = np.zeros((1, len(nama_fitur)))
    b = np.ones((1, len(nama_fitur)))

    a_bobot, bobot = terapkan_bobot(a, nama_fitur)
    b_bobot, _ = terapkan_bobot(b, nama_fitur)

    selisih_kuadrat = (b_bobot - a_bobot) ** 2

    for i, fitur in enumerate(nama_fitur):
        assert np.isclose(selisih_kuadrat[0, i], bobot[fitur])

    # Total jarak kuadrat = 1,0 karena seluruh bobot berjumlah 1,0.
    assert np.isclose(selisih_kuadrat.sum(), 1.0)


def test_u08_pembobotan_mati_sama_dengan_standardisasi(data_delapan_fitur):
    df = preprocess(data_delapan_fitur)

    X_polos, nama, _, bobot_kosong = feature_engineering(df, pembobotan=False)
    X_bobot, _, _, bobot = feature_engineering(df, pembobotan=True)

    assert bobot_kosong == {}
    assert nama == FITUR_NUMERIK_DEFAULT

    # Tanpa bobot: standardisasi murni (rata-rata 0, simpangan baku 1).
    assert np.allclose(X_polos.mean(axis=0), 0.0, atol=1e-9)
    assert np.allclose(X_polos.std(axis=0, ddof=0), 1.0, atol=1e-9)

    # Dengan bobot: tiap kolom = kolom tanpa bobot dikali akar bobotnya.
    for i, fitur in enumerate(nama):
        assert np.allclose(X_bobot[:, i], X_polos[:, i] * np.sqrt(bobot[fitur]))


def test_u08_bobot_menyesuaikan_saat_fitur_tak_lengkap():
    """Bila satu blok absen, bobot dinormalkan ulang agar tetap berjumlah 1."""
    nama_fitur = ["ipk_rata_rata", "ipk_terakhir", "tren", "konsistensi"]

    bobot = bobot_per_fitur(nama_fitur)

    assert np.isclose(sum(bobot.values()), 1.0)
    # Hanya blok akademik yang hadir → keempatnya berbagi rata.
    for fitur in nama_fitur:
        assert np.isclose(bobot[fitur], 0.25)
