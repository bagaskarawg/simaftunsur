"""
Rakit berkas Markdown revisi sidang menjadi dokumen Word BARU siap salin-tempel.

PENTING: skrip ini TIDAK PERNAH menyentuh naskah Tugas Akhir milik penulis.
Keluarannya adalah berkas .docx BARU yang berdiri sendiri; isinya disalin
sendiri oleh penulis ke naskahnya.

Format sengaja disamakan dengan kelaziman naskah TA (Times New Roman 12,
spasi 1,5, paragraf rata kiri-kanan) supaya hasil salin-tempel tidak merusak
tata letak naskah tujuan.

Keluaran:
    docs/revisi-sidang/Revisi-Sidang-SIMAFTUNSUR.docx   (gabungan seluruh bagian)
    docs/revisi-sidang/docx/*.docx                      (satu berkas per bagian)

Jalankan dari akar proyek:
    ml\\.venv\\Scripts\\python.exe tools\\buat-revisi-sidang-docx.py
"""

from __future__ import annotations

import re
from pathlib import Path

from docx import Document
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.shared import Pt

AKAR = Path(__file__).resolve().parents[1]
SUMBER = AKAR / "docs" / "revisi-sidang"
KELUARAN = SUMBER / "Revisi-Sidang-SIMAFTUNSUR.docx"
KELUARAN_PISAH = SUMBER / "docx"

# Urutan berkas mengikuti alur bab pada naskah. Nilai kedua = nama berkas .docx
# per bagian, dibuat deskriptif agar mudah dikenali saat hendak menyalin.
BERKAS = [
    ("01-bab2-teori-uml.md", "BAB-II-Landasan-Teori-UML.docx"),
    ("02-bab3-dasar-penilaian-dan-fitur.md", "BAB-III-Dasar-Penilaian-dan-Fitur.docx"),
    ("03-bab3-rangkuman-model-dan-flowchart.md", "BAB-III-Rangkuman-Model-dan-Flowchart.docx"),
    ("09-bab3-penelusuran-usecase-kelas.md", "BAB-III-Penelusuran-Use-Case-dan-Kelas.docx"),
    ("04-bab4-pengujian.md", "BAB-IV-Pengujian-White-Box-dan-Black-Box.docx"),
    ("08-bab4-hasil-klasterisasi.md", "BAB-IV-Hasil-Klasterisasi.docx"),
    ("05-abstrak-id-en.md", "Abstrak-Indonesia-dan-Inggris.docx"),
    ("06-daftar-tabel-gambar-dan-tata-tulis.md", "Daftar-Tabel-Gambar-dan-Tata-Tulis.docx"),
    ("07-hki-deskripsi-ciptaan.md", "Draf-Deskripsi-Ciptaan-HKI.docx"),
]

# Tata letak mengikuti kelaziman naskah TA.
FONT_NASKAH = "Times New Roman"
UKURAN_NASKAH = Pt(12)
UKURAN_TABEL = Pt(10)
UKURAN_CATATAN = Pt(10)
SPASI_BARIS = 1.5

# Penanda gaya Markdown yang perlu dibersihkan saat menulis teks polos.
POLA_TEBAL = re.compile(r"\*\*(.+?)\*\*")
POLA_MIRING = re.compile(r"(?<!\*)\*(?!\*)(.+?)(?<!\*)\*(?!\*)")
POLA_KODE = re.compile(r"`([^`]+)`")


POLA_SEGMEN = re.compile(r"(\*\*.+?\*\*|`[^`]+`|(?<!\*)\*[^*]+?\*(?!\*))")

# Emoji & tanda variasi — dibuang dari keluaran Word (lihat tanpa_emoji()).
POLA_EMOJI = re.compile(
    "[\U0001f300-\U0001faff☀-➿⬀-⯿️←-⇿]"
)


def tulis_paragraf_berformat(dokumen: Document, teks: str, gaya: str | None = None):
    """Tulis paragraf sambil menerjemahkan **tebal**, *miring*, dan `kode`."""
    paragraf = dokumen.add_paragraph(style=gaya)

    for bagian in POLA_SEGMEN.split(teks):
        if not bagian:
            continue
        if bagian.startswith("**") and bagian.endswith("**"):
            paragraf.add_run(bagian[2:-2]).bold = True
        elif bagian.startswith("`") and bagian.endswith("`"):
            jalur = paragraf.add_run(bagian[1:-1])
            jalur.font.name = "Consolas"
            jalur.font.size = Pt(10)
        elif bagian.startswith("*") and bagian.endswith("*"):
            paragraf.add_run(bagian[1:-1]).italic = True
        else:
            paragraf.add_run(bagian)

    # Paragraf isi dirata kiri-kanan; butir daftar dibiarkan rata kiri.
    if gaya is None:
        paragraf.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    return paragraf


def bersihkan(teks: str) -> str:
    """Buang penanda Markdown untuk konteks yang tidak mendukung format campuran."""
    teks = POLA_TEBAL.sub(r"\1", teks)
    teks = POLA_KODE.sub(r"\1", teks)
    return POLA_MIRING.sub(r"\1", teks)


def tanpa_emoji(teks: str) -> str:
    """
    Buang emoji: Times New Roman tidak memuatnya sehingga Word mengganti huruf
    secara sepihak dan merusak keseragaman tata tulis naskah.

    Spasi TIDAK dirapatkan di sini — indentasi awal baris dipakai untuk mengenali
    baris lanjutan sebuah butir daftar.
    """
    return POLA_EMOJI.sub("", teks)


def baris_tabel(baris: str) -> list[str]:
    """Pecah satu baris tabel Markdown menjadi daftar sel."""
    return [bersihkan(sel.strip()) for sel in baris.strip().strip("|").split("|")]


def tulis_tabel(dokumen: Document, baris_baris: list[str]) -> None:
    """Tulis blok tabel Markdown (kepala + pemisah + isi) sebagai tabel Word."""
    kepala = baris_tabel(baris_baris[0])
    isi = [baris_tabel(b) for b in baris_baris[2:]]
    lebar = len(kepala)

    tabel = dokumen.add_table(rows=1, cols=lebar)
    tabel.style = "Table Grid"

    def rapikan(sel, tebal: bool) -> None:
        for paragraf in sel.paragraphs:
            paragraf.paragraph_format.space_before = Pt(2)
            paragraf.paragraph_format.space_after = Pt(2)
            paragraf.paragraph_format.line_spacing = 1.0
            for jalur in paragraf.runs:
                jalur.bold = tebal
                jalur.font.name = FONT_NASKAH
                jalur.font.size = UKURAN_TABEL

    for i, judul in enumerate(kepala):
        sel = tabel.rows[0].cells[i]
        sel.text = judul
        rapikan(sel, tebal=True)

    for baris in isi:
        sel_baru = tabel.add_row().cells
        for i in range(lebar):
            sel_baru[i].text = baris[i] if i < len(baris) else ""
            rapikan(sel_baru[i], tebal=False)

    dokumen.add_paragraph()


def tulis_kode(dokumen: Document, baris_baris: list[str]) -> None:
    """Tulis blok kode/rumus sebagai paragraf monospace berspasi tunggal."""
    paragraf = dokumen.add_paragraph()
    jalur = paragraf.add_run("\n".join(baris_baris))
    jalur.font.name = "Consolas"
    jalur.font.size = Pt(10)
    paragraf.paragraph_format.left_indent = Pt(18)
    paragraf.paragraph_format.line_spacing = 1.0


def olah_markdown(dokumen: Document, isi: str) -> None:
    """Terjemahkan satu berkas Markdown menjadi elemen dokumen Word."""
    baris_baris = tanpa_emoji(isi).splitlines()
    i = 0

    # Markdown membungkus paragraf pada ~80 kolom; baris-baris berurutan harus
    # disatukan kembali agar tidak menjadi paragraf terpisah di Word.
    def kumpulkan_paragraf(mulai: int) -> tuple[str, int]:
        potongan: list[str] = []
        j = mulai
        while j < len(baris_baris):
            calon = baris_baris[j].strip()
            if (
                not calon
                or calon.startswith(("#", ">", "|", "```", "---", "***"))
                or re.match(r"^([-*] |\d+\. )", calon)
            ):
                break
            potongan.append(calon)
            j += 1
        return " ".join(potongan), j

    def kumpulkan_lanjutan(mulai: int) -> tuple[str, int]:
        """Baris lanjutan sebuah butir daftar (indentasi, bukan butir baru)."""
        potongan: list[str] = []
        j = mulai
        while j < len(baris_baris):
            mentah = baris_baris[j]
            calon = mentah.strip()
            if (
                not calon
                or not mentah.startswith((" ", "\t"))
                or calon.startswith(("#", ">", "|", "```"))
                or re.match(r"^([-*] |\d+\. )", calon)
            ):
                break
            potongan.append(calon)
            j += 1
        return " ".join(potongan), j

    while i < len(baris_baris):
        baris = baris_baris[i]

        # Blok kode berpagar.
        if baris.startswith("```"):
            j = i + 1
            kode: list[str] = []
            while j < len(baris_baris) and not baris_baris[j].startswith("```"):
                kode.append(baris_baris[j])
                j += 1
            tulis_kode(dokumen, kode)
            i = j + 1
            continue

        # Tabel: baris kepala diikuti baris pemisah.
        if (
            baris.startswith("|")
            and i + 1 < len(baris_baris)
            and set(baris_baris[i + 1].replace("|", "").replace(" ", "")) <= {"-", ":"}
            and baris_baris[i + 1].strip()
        ):
            j = i
            blok: list[str] = []
            while j < len(baris_baris) and baris_baris[j].startswith("|"):
                blok.append(baris_baris[j])
                j += 1
            tulis_tabel(dokumen, blok)
            i = j
            continue

        kupas = baris.strip()

        # Kutipan (catatan editorial) — seluruh blok jadi satu paragraf miring.
        if kupas.startswith(">"):
            potongan: list[str] = []
            j = i
            while j < len(baris_baris) and baris_baris[j].strip().startswith(">"):
                potongan.append(baris_baris[j].strip().lstrip("> ").strip())
                j += 1
            teks = bersihkan(" ".join(p for p in potongan if p))
            if teks:
                paragraf = dokumen.add_paragraph()
                penanda = paragraf.add_run('[CATATAN EDITOR — JANGAN DISALIN KE NASKAH] ')
                penanda.bold = True
                penanda.italic = True
                penanda.font.size = UKURAN_CATATAN
                jalur = paragraf.add_run(teks)
                jalur.italic = True
                jalur.font.size = UKURAN_CATATAN
                paragraf.paragraph_format.line_spacing = 1.0
                paragraf.paragraph_format.left_indent = Pt(18)
            i = j
            continue

        # Judul.
        if kupas.startswith("#"):
            tingkat = len(kupas) - len(kupas.lstrip("#"))
            teks = bersihkan(kupas.lstrip("#").strip())
            dokumen.add_heading(teks, level=min(tingkat, 4))
            i += 1
            continue

        # Garis pemisah.
        if kupas in {"---", "***"}:
            i += 1
            continue

        # Daftar berbutir & bernomor (termasuk baris lanjutannya).
        if re.match(r"^[-*] ", kupas):
            lanjutan, j = kumpulkan_lanjutan(i + 1)
            teks = kupas[2:] + (" " + lanjutan if lanjutan else "")
            tulis_paragraf_berformat(dokumen, teks, gaya="List Bullet")
            i = j
            continue
        if re.match(r"^\d+\. ", kupas):
            lanjutan, j = kumpulkan_lanjutan(i + 1)
            teks = re.sub(r"^\d+\. ", "", kupas) + (" " + lanjutan if lanjutan else "")
            tulis_paragraf_berformat(dokumen, teks, gaya="List Number")
            i = j
            continue

        # Paragraf biasa: satukan baris terbungkus menjadi satu paragraf.
        if kupas:
            teks, j = kumpulkan_paragraf(i)
            if teks:
                tulis_paragraf_berformat(dokumen, teks)
            i = max(j, i + 1)
            continue
        i += 1


def dokumen_baru() -> Document:
    """Dokumen kosong dengan tata letak yang lazim dipakai naskah TA."""
    dokumen = Document()

    normal = dokumen.styles["Normal"]
    normal.font.name = FONT_NASKAH
    normal.font.size = UKURAN_NASKAH
    normal.paragraph_format.line_spacing = SPASI_BARIS
    normal.paragraph_format.space_after = Pt(6)

    # Judul memakai huruf yang sama agar tidak berbenturan dengan gaya naskah
    # tujuan saat disalin.
    for nama_gaya in ("Title", "Heading 1", "Heading 2", "Heading 3", "Heading 4"):
        try:
            gaya = dokumen.styles[nama_gaya]
        except KeyError:
            continue
        gaya.font.name = FONT_NASKAH
        gaya.font.color.rgb = None

    return dokumen


def tulis_kepala(dokumen: Document, judul_bagian: str | None = None) -> None:
    """Halaman kepala: identitas + peringatan bahwa ini bukan naskah TA."""
    judul = dokumen.add_heading(
        judul_bagian or "Revisi Naskah Pasca-Sidang", level=0
    )
    judul.alignment = WD_ALIGN_PARAGRAPH.CENTER

    sub = dokumen.add_paragraph()
    sub.alignment = WD_ALIGN_PARAGRAPH.CENTER
    jalur = sub.add_run(
        "Rancang Bangun Sistem Informasi Kemahasiswaan untuk Klasterisasi "
        "Profil Mahasiswa Menggunakan Algoritma K-Means\n"
        "Bagaskara Wisnu Gunawan — NPM 5520119124\n"
        "Teknik Informatika, Fakultas Teknik, Universitas Suryakancana"
    )
    jalur.italic = True

    peringatan = dokumen.add_paragraph()
    jalur = peringatan.add_run(
        "Dokumen ini adalah BAHAN REVISI yang berdiri sendiri, bukan naskah Tugas "
        "Akhir. Salin bagian yang diperlukan ke naskah secara manual. Paragraf "
        "bertanda [CATATAN EDITOR] adalah petunjuk pengerjaan — jangan ikut disalin."
    )
    jalur.bold = True


def main() -> None:
    KELUARAN_PISAH.mkdir(parents=True, exist_ok=True)

    # 1) Dokumen gabungan seluruh bagian.
    gabungan = dokumen_baru()
    tulis_kepala(gabungan)

    for nama, _ in BERKAS:
        berkas = SUMBER / nama
        if not berkas.exists():
            raise FileNotFoundError(f"Berkas sumber tidak ditemukan: {berkas}")
        gabungan.add_page_break()
        olah_markdown(gabungan, berkas.read_text(encoding="utf-8"))

    gabungan.save(KELUARAN)
    print(f"Gabungan  : {KELUARAN.relative_to(AKAR)}")

    # 2) Satu berkas .docx per bagian agar mudah dibuka & disalin terpisah.
    for nama, nama_docx in BERKAS:
        isi = (SUMBER / nama).read_text(encoding="utf-8")
        bagian = dokumen_baru()
        olah_markdown(bagian, isi)
        tujuan = KELUARAN_PISAH / nama_docx
        bagian.save(tujuan)
        print(f"Per bagian: {tujuan.relative_to(AKAR)}")


if __name__ == "__main__":
    main()
