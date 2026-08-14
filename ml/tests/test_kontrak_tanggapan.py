"""U-10: kontrak tanggapan API tidak boleh membuang metadata pembobotan.

Latar belakang: `response_model=TanggapanKlasterisasi` pada FastAPI MENYARING
kunci yang tidak dideklarasikan di skema. Ketika `pembobotan`, `bobot_fitur`,
dan `bobot_blok` belum ada di skema, Laravel menerima tanggapan tanpa ketiganya
lalu menyimpan `pembobotan = false` — padahal jaraknya sudah dibobot. Jejak
audit menjadi menyesatkan tanpa satu pun uji yang gagal.

Uji ini mengunci kontrak tersebut: setiap kunci yang dihasilkan orchestrator
harus dikenali skema tanggapan.
"""
import numpy as np
import pytest

from pipeline import jalankan_klasterisasi
from schemas import TanggapanKlasterisasi


@pytest.fixture
def data_mahasiswa() -> list[dict]:
    """Dua belas mahasiswa dengan seluruh 8 fitur terisi."""
    rng = np.random.default_rng(42)

    return [
        {
            "id": i + 1,
            "npm": f"2020000{i:04d}",
            "nama": f"Mahasiswa {i + 1}",
            "ipk_rata_rata": float(np.clip(2.4 + (i % 4) * 0.4 + rng.normal(0, 0.05), 0, 4)),
            "ipk_terakhir": float(np.clip(2.5 + (i % 4) * 0.4 + rng.normal(0, 0.05), 0, 4)),
            "tren": float(rng.normal(0, 0.05)),
            "konsistensi": float(abs(rng.normal(0.1, 0.03))),
            "skor_prestasi": float((i % 4) * 8),
            "skor_kegiatan": float((i % 3) * 10),
            "skor_pengabdian": float((i % 2) * 15),
            "skor_bahasa": 1.0 + (i % 5) * 0.8,
            "bahasa_diimputasi": i % 3 == 0,
        }
        for i in range(12)
    ]


def test_u10_seluruh_kunci_hasil_dikenali_skema_tanggapan(data_mahasiswa):
    hasil = jalankan_klasterisasi(data_mahasiswa, k_min=2, k_max=4, n_bootstrap=0)

    dikenali = set(TanggapanKlasterisasi.model_fields)
    tak_dikenali = set(hasil) - dikenali

    assert not tak_dikenali, (
        "Kunci berikut dihasilkan orchestrator tetapi TIDAK ada di "
        f"TanggapanKlasterisasi sehingga akan dibuang FastAPI: {sorted(tak_dikenali)}"
    )


def test_u10_metadata_pembobotan_lolos_serialisasi(data_mahasiswa):
    """Setelah divalidasi skema, metadata bobot harus tetap utuh."""
    hasil = jalankan_klasterisasi(data_mahasiswa, k_min=2, k_max=4, n_bootstrap=0)

    tanggapan = TanggapanKlasterisasi(**hasil).model_dump()

    assert tanggapan["pembobotan"] is True
    assert tanggapan["bobot_blok"] == {
        "akademik": 0.45,
        "non_akademik": 0.35,
        "bahasa": 0.20,
    }
    # Bobot per fitur ikut terkirim dan totalnya tetap 1,0.
    assert tanggapan["bobot_fitur"]
    assert np.isclose(sum(tanggapan["bobot_fitur"].values()), 1.0)


def test_u10_pembobotan_dimatikan_tercatat_apa_adanya(data_mahasiswa):
    hasil = jalankan_klasterisasi(
        data_mahasiswa, k_min=2, k_max=4, n_bootstrap=0, pembobotan=False
    )

    tanggapan = TanggapanKlasterisasi(**hasil).model_dump()

    assert tanggapan["pembobotan"] is False
    assert tanggapan["bobot_fitur"] == {}


def test_u10_peringatan_imputasi_bahasa_dilaporkan(data_mahasiswa):
    """Proporsi imputasi wajib muncul di peringatan, bukan disembunyikan."""
    hasil = jalankan_klasterisasi(data_mahasiswa, k_min=2, k_max=4, n_bootstrap=0)

    gabungan = " ".join(hasil["peringatan"])

    assert "sertifikat bahasa" in gabungan
    assert "diimputasi" in gabungan
