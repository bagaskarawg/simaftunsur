<?php

use App\Models\Mahasiswa;
use App\Models\SertifikatBahasa;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new
#[Layout('layouts.app')]
#[Title('Sertifikat Bahasa')]
class extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $kataKunci = '';

    #[Url(as: 'tes', except: '')]
    public string $filterTes = '';

    /** 'tutup' | 'tambah' | 'edit'. */
    public string $modeForm = 'tutup';

    public ?int $idEdit = null;

    public ?int $mahasiswa_id = null;

    public string $jenis_tes = 'toefl_itp';

    public string $skor_asli = '';

    /** Hanya dipakai untuk tes yang belum punya tabel konversi resmi. */
    public string $level_cefr_manual = 'B1';

    public string $tanggal_tes = '';

    public string $penyelenggara = '';

    public string $nomor_sertifikat = '';

    public string $keterangan = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('bahasa.lihat'), 403);
    }

    public function updating($properti): void
    {
        if (in_array($properti, ['kataKunci', 'filterTes'], true)) {
            $this->resetPage();
        }
    }

    /** Daftar jenis tes beserta metadatanya (rentang, tabel, catatan). */
    #[Computed]
    public function daftarTes(): array
    {
        return (array) config('bahasa.tes', []);
    }

    /** Metadata jenis tes yang sedang dipilih di form. */
    #[Computed]
    public function tesTerpilih(): array
    {
        return (array) config("bahasa.tes.{$this->jenis_tes}", []);
    }

    /** Jenis tes ini belum punya tabel konversi CEFR resmi? */
    #[Computed]
    public function butuhCefrManual(): bool
    {
        return ! is_array($this->tesTerpilih['tabel'] ?? null);
    }

    /**
     * Pratinjau hasil konversi skor yang sedang diketik operator, supaya
     * hasilnya terlihat sebelum disimpan.
     *
     * @return array{level: string, posisi: float, nilai: float}|null
     */
    #[Computed]
    public function pratinjauKonversi(): ?array
    {
        if ($this->skor_asli === '' || ! is_numeric($this->skor_asli)) {
            return null;
        }

        $hasil = SertifikatBahasa::konversiCefr($this->jenis_tes, (float) $this->skor_asli);
        if ($hasil === null) {
            return null;
        }

        $urutan = (int) config("bahasa.urutan_cefr.{$hasil['level']}", 1);

        return $hasil + ['nilai' => round($urutan + $hasil['posisi'], 3)];
    }

    #[Computed]
    public function opsiMahasiswa()
    {
        return Mahasiswa::query()->orderBy('nama')->get(['id', 'npm', 'nama']);
    }

    #[Computed]
    public function daftar()
    {
        return SertifikatBahasa::query()
            ->with('mahasiswa')
            ->when($this->kataKunci !== '', function ($kueri) {
                $cari = '%'.$this->kataKunci.'%';
                $kueri->where(fn ($q) => $q
                    ->where('penyelenggara', 'like', $cari)
                    ->orWhere('nomor_sertifikat', 'like', $cari)
                    ->orWhereHas('mahasiswa', fn ($m) => $m
                        ->where('nama', 'like', $cari)->orWhere('npm', 'like', $cari)));
            })
            ->when($this->filterTes !== '', fn ($k) => $k->where('jenis_tes', $this->filterTes))
            ->latest('tanggal_tes')
            ->paginate(10);
    }

    public function bukaTambah(): void
    {
        abort_unless(auth()->user()?->can('bahasa.kelola'), 403);
        $this->reset([
            'mahasiswa_id', 'skor_asli', 'tanggal_tes', 'penyelenggara',
            'nomor_sertifikat', 'keterangan', 'idEdit',
        ]);
        $this->jenis_tes = 'toefl_itp';
        $this->level_cefr_manual = 'B1';
        $this->resetValidation();
        $this->modeForm = 'tambah';
    }

    public function bukaEdit(int $id): void
    {
        abort_unless(auth()->user()?->can('bahasa.kelola'), 403);
        $s = SertifikatBahasa::findOrFail($id);
        $this->idEdit = $s->id;
        $this->mahasiswa_id = $s->mahasiswa_id;
        $this->jenis_tes = $s->jenis_tes;
        $this->skor_asli = (string) $s->skor_asli;
        $this->level_cefr_manual = $s->level_cefr;
        $this->tanggal_tes = optional($s->tanggal_tes)->format('Y-m-d') ?? '';
        $this->penyelenggara = (string) $s->penyelenggara;
        $this->nomor_sertifikat = (string) $s->nomor_sertifikat;
        $this->keterangan = (string) $s->keterangan;
        $this->resetValidation();
        $this->modeForm = 'edit';
    }

    public function tutupForm(): void
    {
        $this->modeForm = 'tutup';
    }

    public function simpan(): void
    {
        abort_unless(auth()->user()?->can('bahasa.kelola'), 403);

        [$batasBawah, $batasAtas] = (array) ($this->tesTerpilih['rentang'] ?? [0, 1000]);

        $data = $this->validate([
            'mahasiswa_id' => ['required', Rule::exists('mahasiswa', 'id')],
            'jenis_tes' => ['required', Rule::in(array_keys($this->daftarTes))],
            'skor_asli' => ['required', 'numeric', "between:{$batasBawah},{$batasAtas}"],
            'level_cefr_manual' => ['required', Rule::in(['A1', 'A2', 'B1', 'B2', 'C1', 'C2'])],
            'tanggal_tes' => ['required', 'date', 'before_or_equal:today'],
            'penyelenggara' => ['nullable', 'string', 'max:255'],
            'nomor_sertifikat' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'skor_asli.between' => "Skor harus berada di rentang {$batasBawah}–{$batasAtas} untuk jenis tes ini.",
            'tanggal_tes.before_or_equal' => 'Tanggal tes tidak boleh di masa depan.',
        ]);

        // Konversi CEFR dari tabel resmi; bila tesnya belum punya tabel
        // (mis. TOEP/ACEPT), pakai level yang dipilih operator dengan posisi
        // tengah band agar nilainya tetap wajar.
        $konversi = SertifikatBahasa::konversiCefr($data['jenis_tes'], (float) $data['skor_asli'])
            ?? ['level' => $data['level_cefr_manual'], 'posisi' => 0.5];

        $atribut = [
            'mahasiswa_id' => $data['mahasiswa_id'],
            'jenis_tes' => $data['jenis_tes'],
            'skor_asli' => $data['skor_asli'],
            'level_cefr' => $konversi['level'],
            'posisi_band' => $konversi['posisi'],
            'tanggal_tes' => $data['tanggal_tes'],
            'penyelenggara' => $data['penyelenggara'] ?: null,
            'nomor_sertifikat' => $data['nomor_sertifikat'] ?: null,
            'keterangan' => $data['keterangan'] ?: null,
        ];

        if ($this->modeForm === 'edit' && $this->idEdit) {
            SertifikatBahasa::whereKey($this->idEdit)->firstOrFail()->update($atribut);
            session()->flash('sukses', 'Sertifikat bahasa berhasil diperbarui.');
        } else {
            SertifikatBahasa::create($atribut);
            session()->flash('sukses', 'Sertifikat bahasa berhasil ditambahkan.');
        }

        $this->tutupForm();
        $this->resetPage();
    }

    public function hapus(int $id): void
    {
        abort_unless(auth()->user()?->can('bahasa.kelola'), 403);
        SertifikatBahasa::findOrFail($id)->delete();
        session()->flash('sukses', 'Sertifikat bahasa berhasil dihapus.');
    }
}; ?>

@php
    $kelasCefr = [
        'A1' => 'bg-slate-100 text-slate-600',
        'A2' => 'bg-sky-50 text-sky-700',
        'B1' => 'bg-blue-50 text-blue-700',
        'B2' => 'bg-emerald-50 text-emerald-700',
        'C1' => 'bg-violet-50 text-violet-700',
        'C2' => 'bg-amber-50 text-amber-700',
    ];
@endphp

<div>
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-display text-slate-900">Sertifikat Bahasa</h1>
            <p class="mt-1 text-sm text-slate-500">
                TOEFL, IELTS, TOEIC, dan sejenisnya — disamakan lewat level CEFR sebagai Skor Bahasa Terverifikasi (fitur F8) klasterisasi.
                Mahasiswa tanpa sertifikat berlaku bernilai terendah (A1) yang berarti <em>belum terverifikasi</em>, bukan kemampuannya rendah.
            </p>
        </div>
        @can('bahasa.kelola')
            <x-button wire:click="bukaTambah">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Tambah Sertifikat
            </x-button>
        @endcan
    </div>

    @if (session('sukses'))
        <div class="mb-4 rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">{{ session('sukses') }}</div>
    @endif

    <x-card>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center mb-4">
            <div class="relative w-full sm:max-w-xs">
                <input wire:model.live.debounce.300ms="kataKunci" type="search" placeholder="Cari mahasiswa, penyelenggara, nomor…"
                       class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20" />
            </div>
            <select wire:model.live="filterTes"
                    class="w-full sm:w-auto rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                <option value="">Semua jenis tes</option>
                @foreach ($this->daftarTes as $kode => $meta)
                    <option value="{{ $kode }}">{{ $meta['nama'] }}</option>
                @endforeach
            </select>
        </div>

        @if ($this->daftar->isEmpty())
            <p class="py-10 text-center text-sm text-slate-500">Belum ada sertifikat bahasa yang tercatat.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-slate-500 border-b border-slate-200">
                            <th class="py-2 pr-3 font-medium">Mahasiswa</th>
                            <th class="py-2 pr-3 font-medium">Jenis Tes</th>
                            <th class="py-2 pr-3 font-medium text-right">Skor</th>
                            <th class="py-2 pr-3 font-medium">Level CEFR</th>
                            <th class="py-2 pr-3 font-medium text-right" title="Skor Bahasa Terverifikasi (fitur F8)">Skor F8</th>
                            <th class="py-2 pr-3 font-medium">Berlaku s.d.</th>
                            @can('bahasa.kelola')<th class="py-2 pr-3 font-medium text-right">Aksi</th>@endcan
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($this->daftar as $s)
                            <tr wire:key="bhs-{{ $s->id }}" class="border-b border-slate-50 last:border-0 hover:bg-slate-50">
                                <td class="py-2 pr-3">
                                    <p class="font-medium text-slate-900">{{ $s->mahasiswa?->nama }}</p>
                                    <p class="font-mono text-[11px] text-slate-500">{{ $s->mahasiswa?->npm }}</p>
                                </td>
                                <td class="py-2 pr-3 text-slate-600">{{ $s->labelJenis() }}</td>
                                <td class="py-2 pr-3 text-right font-mono text-slate-900">{{ rtrim(rtrim(number_format($s->skor_asli, 1, ',', ''), '0'), ',') }}</td>
                                <td class="py-2 pr-3">
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium {{ $kelasCefr[$s->level_cefr] ?? 'bg-slate-100 text-slate-600' }}">{{ $s->level_cefr }}</span>
                                </td>
                                <td class="py-2 pr-3 text-right font-mono font-medium text-slate-900">{{ number_format($s->nilaiFitur(), 2, ',', '') }}</td>
                                <td class="py-2 pr-3">
                                    @if ($s->masihBerlaku())
                                        <span class="text-slate-600">{{ optional($s->tanggalKedaluwarsa())->format('d/m/Y') }}</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700">Kedaluwarsa</span>
                                    @endif
                                </td>
                                @can('bahasa.kelola')
                                    <td class="py-2 pr-3">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button type="button" wire:click="bukaEdit({{ $s->id }})" class="px-2 py-1 text-xs font-medium text-primary-700 hover:bg-primary-50 rounded cursor-pointer">Ubah</button>
                                            <button type="button" x-data x-on:click="if (confirm('Yakin hapus sertifikat ini?')) $wire.hapus({{ $s->id }})" class="px-2 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded cursor-pointer">Hapus</button>
                                        </div>
                                    </td>
                                @endcan
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $this->daftar->links() }}</div>
        @endif
    </x-card>

    @if ($modeForm !== 'tutup')
        <x-modal closeAction="tutupForm" maxWidth="2xl" :title="$modeForm === 'edit' ? 'Ubah Sertifikat Bahasa' : 'Tambah Sertifikat Bahasa'">
            <form wire:submit="simpan" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Mahasiswa</label>
                    <x-select-cari
                        wire:model="mahasiswa_id"
                        :options="$this->opsiMahasiswa->map(fn ($m) => ['value' => $m->id, 'label' => $m->npm.' — '.$m->nama])->values()->all()"
                        placeholder="— pilih mahasiswa —"
                        cari-placeholder="Cari NPM atau nama…"
                    />
                    @error('mahasiswa_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label for="bhs-jenis" class="block text-sm font-medium text-slate-700 mb-1.5">Jenis tes</label>
                        <select wire:model.live="jenis_tes" id="bhs-jenis"
                                class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                            @foreach ($this->daftarTes as $kode => $meta)
                                <option value="{{ $kode }}">{{ $meta['nama'] }}</option>
                            @endforeach
                        </select>
                        @error('jenis_tes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="bhs-skor" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Skor
                            <span class="text-slate-400 font-normal">({{ $this->tesTerpilih['rentang'][0] }}–{{ $this->tesTerpilih['rentang'][1] }})</span>
                        </label>
                        <input wire:model.live.debounce.400ms="skor_asli" id="bhs-skor" type="number"
                               step="{{ ($this->tesTerpilih['desimal'] ?? 0) > 0 ? '0.5' : '1' }}"
                               class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm tabular-nums focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20" />
                        @error('skor_asli') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Hasil konversi: otomatis bila tabel resmi tersedia, manual bila belum. --}}
                @if ($this->butuhCefrManual)
                    <div class="rounded-md bg-amber-50 border border-amber-200 px-4 py-3">
                        <label for="bhs-cefr" class="block text-sm font-medium text-slate-700 mb-1.5">Level CEFR (isi manual)</label>
                        <select wire:model="level_cefr_manual" id="bhs-cefr"
                                class="block w-full rounded-md border border-amber-300 bg-white px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                            @foreach (['A1', 'A2', 'B1', 'B2', 'C1', 'C2'] as $lvl)
                                <option value="{{ $lvl }}">{{ $lvl }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1.5 text-xs text-amber-700">{{ $this->tesTerpilih['catatan'] ?? '' }}</p>
                    </div>
                @else
                    <div class="rounded-md bg-slate-50 border border-slate-200 px-4 py-3">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-medium text-slate-500">Hasil konversi (otomatis)</p>
                                @if ($this->pratinjauKonversi)
                                    <p class="mt-0.5 text-sm text-slate-900">
                                        Level <span class="font-semibold">{{ $this->pratinjauKonversi['level'] }}</span>,
                                        posisi {{ number_format($this->pratinjauKonversi['posisi'], 2, ',', '') }} dalam band
                                    </p>
                                @else
                                    <p class="mt-0.5 text-sm text-slate-500">Isi skor untuk melihat hasil konversi.</p>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-medium text-slate-500">Skor F8 terverifikasi</p>
                                <p class="font-mono text-lg font-semibold text-slate-900">
                                    {{ $this->pratinjauKonversi ? number_format($this->pratinjauKonversi['nilai'], 2, ',', '') : '—' }}
                                </p>
                            </div>
                        </div>
                        @if (! empty($this->tesTerpilih['catatan']))
                            <p class="mt-2 text-xs text-slate-500">{{ $this->tesTerpilih['catatan'] }}</p>
                        @endif
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="bhs-tgl" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal tes</label>
                        <input wire:model="tanggal_tes" id="bhs-tgl" type="date"
                               class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20" />
                        @error('tanggal_tes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="bhs-peny" class="block text-sm font-medium text-slate-700 mb-1.5">Penyelenggara <span class="text-slate-400 font-normal">(opsional)</span></label>
                        <input wire:model="penyelenggara" id="bhs-peny" type="text" placeholder="mis. UPT Bahasa UNSUR"
                               class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20" />
                    </div>
                    <div>
                        <label for="bhs-no" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor sertifikat <span class="text-slate-400 font-normal">(opsional)</span></label>
                        <input wire:model="nomor_sertifikat" id="bhs-no" type="text"
                               class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20" />
                    </div>
                </div>

                <p class="text-xs text-slate-500">
                    Sertifikat berlaku {{ config('bahasa.masa_berlaku_bulan') }} bulan sejak tanggal tes. Yang dipakai sebagai fitur klasterisasi
                    adalah level CEFR tertinggi dari sertifikat yang masih berlaku.
                </p>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <x-button variant="ghost" type="button" wire:click="tutupForm">Batal</x-button>
                    <x-button type="submit">
                        <span wire:loading.remove wire:target="simpan">Simpan</span>
                        <span wire:loading wire:target="simpan">Menyimpan…</span>
                    </x-button>
                </div>
            </form>
        </x-modal>
    @endif
</div>
