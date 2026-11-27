<x-filament-panels::page>
    @include('filament.pages.partials.print-styles')
    @include('filament.pages.partials.kop-surat')

    <div class="simpeg-print-header">
        <h2>DATA TENAGA PPPK PARUH WAKTU RSUD KOTA BAUBAU</h2>
        <p>PEMERINTAH KOTA BAUBAU &bull; DINAS KESEHATAN &bull; KEADAAN {{ strtoupper(now()->translatedFormat('d F Y')) }}</p>
    </div>

    <div class="simpeg-toolbar no-print">
        <div class="simpeg-controls">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari Nama, NI PPPK, Jabatan..."
                class="simpeg-input"
                style="width: 260px;"
            >
            <select wire:model.live="ruangan" class="simpeg-select">
                <option value="">Semua Ruangan</option>
                @foreach($this->ruanganOptions as $r)
                    <option value="{{ $r }}">{{ $r }}</option>
                @endforeach
            </select>
        </div>
        <div class="simpeg-muted" style="font-size: 12px;">
            Total ditampilkan: <strong>{{ $this->pegawais->count() }}</strong> pegawai
        </div>
    </div>

    <div class="simpeg-card">
        <table class="simpeg-table">
            <thead>
                <tr>
                    <th style="width: 45px;">NO</th>
                    <th class="simpeg-left">NAMA</th>
                    <th>NOMOR INDUK PPPK</th>
                    <th class="simpeg-left">PENDIDIKAN</th>
                    <th class="simpeg-left">JABATAN</th>
                    <th class="simpeg-left">RUANGAN</th>
                </tr>
            </thead>
            <tbody>
                @forelse($this->pegawais as $idx => $p)
                    <tr>
                        <td class="simpeg-center">{{ $idx + 1 }}</td>
                        <td class="simpeg-bold">{{ $p->nama }}</td>
                        <td class="simpeg-mono simpeg-center">{{ $p->nip_baru ?: '-' }}</td>
                        <td>{{ $p->pendidikan_lengkap ?: ($p->pendidikan_nama ?: '-') }}</td>
                        <td>{{ $p->jabatan_nama ?: '-' }}</td>
                        <td>{{ $p->penempatan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="simpeg-center" style="padding: 20px;">Tidak ada data PPPK Paruh Waktu ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
