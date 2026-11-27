<x-filament-panels::page>
    @include('filament.pages.partials.print-styles')
    @include('filament.pages.partials.kop-surat')

    <div class="simpeg-print-header">
        <h2>LAMPIRAN SK DIREKTUR &mdash; TENAGA PELAYANAN KESEHATAN NON ASN DAN TENAGA KESEHATAN (TENAGA KONTRAK)</h2>
        <p>RSUD KOTA BAUBAU TAHUN {{ date('Y') }} &bull; KEADAAN {{ strtoupper(now()->translatedFormat('d F Y')) }}</p>
    </div>

    <div class="simpeg-toolbar no-print">
        <div class="simpeg-controls">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari Nama, Kedudukan, Ruangan..."
                class="simpeg-input"
                style="width: 240px;"
            >
            <select wire:model.live="kategori" class="simpeg-select">
                <option value="">Semua Kategori Tenaga</option>
                @foreach($this->kategoriOptions as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
            <select wire:model.live="ruangan" class="simpeg-select">
                <option value="">Semua Ruangan</option>
                @foreach($this->ruanganOptions as $r)
                    <option value="{{ $r }}">{{ $r }}</option>
                @endforeach
            </select>
        </div>
        <div class="simpeg-muted" style="font-size: 12px;">
            Total ditampilkan: <strong>{{ $this->grouped->flatten(1)->count() }}</strong> tenaga kontrak
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 16px;">
        @php $noGlobal = 1; @endphp
        @forelse($this->grouped as $kategoriNama => $items)
            <div class="simpeg-card">
                <div class="simpeg-group-header">
                    <h3 class="simpeg-group-title">{{ $this->kategoriOptions[$kategoriNama] ?? $kategoriNama }}</h3>
                    <span class="simpeg-badge">{{ $items->count() }} Orang</span>
                </div>
                <table class="simpeg-table">
                    <thead>
                        <tr>
                            <th style="width: 45px;">NO</th>
                            <th style="width: 50px;">SUB</th>
                            <th class="simpeg-left">NAMA</th>
                            <th class="simpeg-left">PENDIDIKAN</th>
                            <th class="simpeg-left">KEDUDUKAN DALAM SK</th>
                            <th class="simpeg-left">RUANGAN</th>
                            <th class="simpeg-left">KET</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $idx => $p)
                            <tr>
                                <td class="simpeg-center">{{ $noGlobal++ }}</td>
                                <td class="simpeg-center simpeg-bold">{{ $idx + 1 }}</td>
                                <td class="simpeg-bold">{{ $p->nama }}</td>
                                <td>{{ $p->pendidikan_nama ?: '-' }}</td>
                                <td>{{ $p->jabatan_nama ?: '-' }}</td>
                                <td>{{ $p->penempatan ?: '-' }}</td>
                                <td>{{ $p->catatan_mutasi ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @empty
            <div class="simpeg-card" style="padding: 24px; text-align: center;">
                Tidak ada data tenaga kontrak ditemukan.
            </div>
        @endforelse
    </div>
</x-filament-panels::page>
