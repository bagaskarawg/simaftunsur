"""U-09: pengujian WHITE BOX (basis path testing) untuk modul pelatihan K-Means.

Setiap kasus uji di bawah menelusuri satu JALUR INDEPENDEN pada graf alir
fungsi `train_kmeans`, `pilih_k_optimal`, dan `_knee_elbow`. Perhitungan
kompleksitas siklomatik dan pemetaan jalur → kasus uji didokumentasikan di
docs/pengujian/white-box-kmeans.md.

Penamaan mengikuti dokumen: WB-<fungsi>-<nomor jalur>.
"""
import numpy as np
import pytest

from pipeline.train import (
    N_INIT,
    RANDOM_STATE,
    _knee_elbow,
    pilih_k_optimal,
    train_kmeans,
)


@pytest.fixture
def X_tiga_gugus() -> np.ndarray:
    """15 titik yang membentuk tiga gugus terpisah jelas."""
    rng = np.random.default_rng(RANDOM_STATE)
    pusat = np.array([[0.0, 0.0], [8.0, 8.0], [0.0, 8.0]])

    return np.vstack([p + rng.normal(0, 0.25, size=(5, 2)) for p in pusat])


# ---------------------------------------------------------------------------
# train_kmeans — V(G) = 3 → 3 jalur independen
# ---------------------------------------------------------------------------

def test_wb_train_1_jalur_normal(X_tiga_gugus):
    """WB-TRAIN-1: k sah → melewati kedua penjaga, model terlatih."""
    model = train_kmeans(X_tiga_gugus, 3)

    assert model.n_clusters == 3
    assert model.cluster_centers_.shape == (3, 2)
    assert len(model.labels_) == len(X_tiga_gugus)
    # Parameter reprodusibilitas benar-benar terpasang.
    assert model.random_state == RANDOM_STATE
    assert model.n_init == N_INIT


def test_wb_train_2_jalur_k_kurang_dari_dua(X_tiga_gugus):
    """WB-TRAIN-2: k < 2 → penjaga pertama aktif."""
    with pytest.raises(ValueError, match="k harus >= 2"):
        train_kmeans(X_tiga_gugus, 1)


def test_wb_train_3_jalur_k_melebihi_jumlah_data(X_tiga_gugus):
    """WB-TRAIN-3: k > jumlah data → penjaga kedua aktif."""
    with pytest.raises(ValueError, match="tidak boleh melebihi jumlah data"):
        train_kmeans(X_tiga_gugus, len(X_tiga_gugus) + 1)


def test_wb_train_4_hasil_reprodusibel(X_tiga_gugus):
    """Pelengkap: random_state tetap → label identik pada dua pelatihan."""
    a = train_kmeans(X_tiga_gugus, 3)
    b = train_kmeans(X_tiga_gugus, 3)

    assert np.array_equal(a.labels_, b.labels_)
    assert a.inertia_ == pytest.approx(b.inertia_)


# ---------------------------------------------------------------------------
# pilih_k_optimal — V(G) = 5 → 5 jalur independen
# ---------------------------------------------------------------------------

def test_wb_pilihk_1_jalur_normal(X_tiga_gugus):
    """WB-PILIHK-1: data cukup, seluruh k menghasilkan tabel evaluasi."""
    k, tabel = pilih_k_optimal(X_tiga_gugus, k_min=2, k_max=5)

    assert 2 <= k <= 5
    assert [b["k"] for b in tabel] == [2, 3, 4, 5]
    for baris in tabel:
        assert baris["inertia"] >= 0
        assert -1.0 <= baris["silhouette"] <= 1.0
        assert baris["davies_bouldin"] >= 0


def test_wb_pilihk_2_jalur_data_terlalu_sedikit():
    """WB-PILIHK-2: jumlah data < 3 → penjaga aktif."""
    with pytest.raises(ValueError, match="Data terlalu sedikit"):
        pilih_k_optimal(np.array([[0.0, 0.0], [1.0, 1.0]]))


def test_wb_pilihk_3_jalur_kmax_dijepit():
    """WB-PILIHK-3: k_max > jumlah data - 1 → batas atas dijepit."""
    X = np.array([[0.0], [0.1], [5.0], [5.1]])

    k, tabel = pilih_k_optimal(X, k_min=2, k_max=99)

    # Hanya k = 2..3 yang mungkin untuk 4 baris data.
    assert max(b["k"] for b in tabel) <= len(X) - 1
    assert k <= len(X) - 1


def test_wb_pilihk_4_jalur_batas_atas_dibawah_kmin():
    """
    WB-PILIHK-4: k_min yang diminta melebihi (jumlah_data - 1) → k_min
    DITURUNKAN ke batas itu, bukan batas atas yang dinaikkan, agar Silhouette
    tetap terdefinisi (butuh 2 <= jumlah label <= jumlah_data - 1).
    """
    X = np.array([[0.0], [0.1], [5.0]])  # 3 baris → k maksimum yang sah = 2.

    k, tabel = pilih_k_optimal(X, k_min=3, k_max=8)

    assert k == 2
    assert [b["k"] for b in tabel] == [2]


def test_wb_pilihk_5_jalur_klaster_tunggal_dilewati_dan_tabel_kosong():
    """
    WB-PILIHK-5: seluruh titik identik → tiap k hanya menghasilkan satu klaster
    berbeda, sehingga cabang `continue` diambil untuk semua k dan tabel berakhir
    kosong → memicu galat "gagal membentuk klaster".
    """
    X = np.zeros((6, 2))

    with pytest.raises(ValueError, match="Gagal membentuk klaster"):
        pilih_k_optimal(X, k_min=2, k_max=4)


# ---------------------------------------------------------------------------
# _knee_elbow — V(G) = 4 → 4 jalur independen
# ---------------------------------------------------------------------------

def test_wb_knee_1_jalur_satu_kandidat():
    """WB-KNEE-1: hanya satu k → langsung dikembalikan."""
    assert _knee_elbow([3], [120.0]) == 3


def test_wb_knee_2_jalur_siku_jelas():
    """WB-KNEE-2: kurva dengan siku tegas di k=3."""
    ks = [2, 3, 4, 5, 6]
    inertias = [500.0, 120.0, 100.0, 92.0, 88.0]

    assert _knee_elbow(ks, inertias) == 3


def test_wb_knee_3_jalur_inertia_datar():
    """WB-KNEE-3: seluruh inertia sama → rentang_y = 0, pembagi diamankan."""
    ks = [2, 3, 4]
    inertias = [100.0, 100.0, 100.0]

    hasil = _knee_elbow(ks, inertias)

    assert hasil in ks  # tidak melempar ZeroDivisionError


def test_wb_knee_4_jalur_penurunan_linear():
    """WB-KNEE-4: penurunan linear → tidak ada siku menonjol, tetap sah."""
    ks = [2, 3, 4, 5]
    inertias = [400.0, 300.0, 200.0, 100.0]

    hasil = _knee_elbow(ks, inertias)

    assert hasil in ks
