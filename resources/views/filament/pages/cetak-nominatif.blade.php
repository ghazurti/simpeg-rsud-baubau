<x-filament-panels::page>
    @include('filament.pages.partials.print-styles')
    @include('filament.pages.partials.kop-surat')

    <div class="simpeg-print-header">
        <h2>DAFTAR NOMINATIF PNS BLUD RSUD KOTA BAUBAU</h2>
        <p>KEADAAN {{ strtoupper(now()->translatedFormat('d F Y')) }}</p>
    </div>

    <div class="simpeg-toolbar no-print">
        <div class="simpeg-controls">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari Nama, NIP, atau Unit..."
                class="simpeg-input"
                style="width: 260px;"
            >
        </div>
        <div class="simpeg-muted" style="font-size: 12px;">
            Total ditampilkan: <strong>{{ $this->pegawais->count() }}</strong> pegawai
        </div>
    </div>

    <div class="simpeg-card">
        <table class="simpeg-table">
            <thead>
                <tr>
                    <th>NO</th>
                    <th class="simpeg-left">NAMA</th>
                    <th>NIP / KARPEG</th>
                    <th>PANGKAT / GOL</th>
                    <th>TMT GOL</th>
                    <th>JABATAN</th>
                    <th>MK (THN/BLN)</th>
                    <th>PENDIDIKAN (LULUS / TK)</th>
                    <th>TEMPAT &amp; TGL LAHIR</th>
                    <th>JK</th>
                    <th>SUMPAH PNS</th>
                    <th>AGAMA</th>
                    <th>NO. KARSI / KARSU</th>
                </tr>
            </thead>
            <tbody>
                @forelse($this->pegawais as $idx => $p)
                    <tr>
                        <td class="simpeg-center">{{ $idx + 1 }}</td>
                        <td class="simpeg-bold">{{ $p->nama }}</td>
                        <td class="simpeg-mono simpeg-center">
                            <div>{{ $p->nip_baru ?: '-' }}</div>
                            <div class="simpeg-muted">{{ $p->no_karpeg ?: '-' }}</div>
                        </td>
                        <td class="simpeg-center">
                            <div>{{ $p->pangkat }}</div>
                            <div class="simpeg-emerald">{{ $p->gol_ruang }}</div>
                        </td>
                        <td class="simpeg-center">{{ $p->tmt_golongan ? $p->tmt_golongan->format('d/m/Y') : ($p->tmt_golongan_raw ?: '-') }}</td>
                        <td>{{ $p->jabatan_nama ?: '-' }}</td>
                        <td class="simpeg-center">{{ $p->mk_tahun }} thn / {{ $p->mk_bulan }} bln</td>
                        <td>
                            <div class="simpeg-bold">{{ $p->pendidikan_nama ?: '-' }}</div>
                            <div class="simpeg-muted">{{ $p->pendidikan_tk ?: '-' }} ({{ $p->pendidikan_lulus_tahun ?: '-' }})</div>
                        </td>
                        <td class="simpeg-center">
                            <div>{{ $p->tempat_lahir ?: '-' }}</div>
                            <div class="simpeg-muted">{{ $p->tanggal_lahir ? $p->tanggal_lahir->format('d/m/Y') : ($p->tanggal_lahir_raw ?: '-') }}</div>
                        </td>
                        <td class="simpeg-center">{{ $p->jenis_kelamin }}</td>
                        <td class="simpeg-center">{{ $p->sumpah_pns ?: '-' }}</td>
                        <td class="simpeg-center">{{ $p->agama ?: '-' }}</td>
                        <td class="simpeg-center">{{ $p->no_karsu_karsi ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="13" class="simpeg-center" style="padding: 20px;">Tidak ada data pegawai ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
