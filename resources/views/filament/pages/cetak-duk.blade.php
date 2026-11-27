<x-filament-panels::page>
    @include('filament.pages.partials.print-styles')
    @include('filament.pages.partials.kop-surat')

    <div class="simpeg-print-header">
        <h2>DATA DAFTAR URUT KEPANGKATAN (DUK) PNS BLUD RSUD KOTA BAUBAU</h2>
        <p>KEADAAN {{ strtoupper(now()->translatedFormat('d F Y')) }}</p>
    </div>

    <div class="simpeg-toolbar no-print">
        <div class="simpeg-controls">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari Nama atau NIP..."
                class="simpeg-input"
                style="width: 240px;"
            >
            <select wire:model.live="sort" class="simpeg-select">
                <option value="duk_otomatis">Urut DUK Otomatis (Golongan &amp; Masa Kerja)</option>
                <option value="no_urut_excel">Urut Nomor DBASE Excel</option>
            </select>
        </div>
        <div class="simpeg-muted" style="font-size: 12px;">
            Total ditampilkan: <strong>{{ $this->pegawais->count() }}</strong> pegawai aktif
        </div>
    </div>

    <div class="simpeg-card">
        <table class="simpeg-table">
            <thead>
                <tr>
                    <th rowspan="2">NO</th>
                    <th rowspan="2" class="simpeg-left">NAMA</th>
                    <th rowspan="2">NIP</th>
                    <th colspan="2">PANGKAT</th>
                    <th colspan="2">JABATAN</th>
                    <th colspan="2">MASA KERJA</th>
                    <th colspan="3">PENDIDIKAN</th>
                    <th rowspan="2">JK</th>
                    <th rowspan="2">THN LAHIR</th>
                    <th rowspan="2">PENEMPATAN / KET</th>
                </tr>
                <tr>
                    <th>GOL. RUANG</th>
                    <th>TMT</th>
                    <th>NAMA / ESELON</th>
                    <th>JENIS</th>
                    <th>THN</th>
                    <th>BLN</th>
                    <th>JURUSAN</th>
                    <th>LULUS</th>
                    <th>TK</th>
                </tr>
            </thead>
            <tbody>
                @forelse($this->pegawais as $idx => $p)
                    <tr>
                        <td class="simpeg-center">{{ $idx + 1 }}</td>
                        <td class="simpeg-bold">{{ $p->nama }}</td>
                        <td class="simpeg-mono simpeg-center">{{ $p->nip_baru ?: '-' }}</td>
                        <td class="simpeg-center">
                            <div>{{ $p->pangkat }}</div>
                            <div class="simpeg-emerald">{{ $p->gol_ruang }}</div>
                        </td>
                        <td class="simpeg-center">{{ $p->tmt_golongan ? $p->tmt_golongan->format('d/m/Y') : ($p->tmt_golongan_raw ?: '-') }}</td>
                        <td>{{ $p->jabatan_nama ?: '-' }}</td>
                        <td class="simpeg-center">{{ $p->jabatan_jenis ?: '-' }}</td>
                        <td class="simpeg-center simpeg-bold">{{ $p->mk_tahun }}</td>
                        <td class="simpeg-center">{{ $p->mk_bulan }}</td>
                        <td>{{ $p->pendidikan_nama ?: '-' }}</td>
                        <td class="simpeg-center">{{ $p->pendidikan_lulus_tahun ?: '-' }}</td>
                        <td class="simpeg-center simpeg-bold">{{ $p->pendidikan_tk ?: '-' }}</td>
                        <td class="simpeg-center">{{ $p->jenis_kelamin }}</td>
                        <td class="simpeg-center">{{ $p->tahun_lahir ?: '-' }}</td>
                        <td>{{ $p->penempatan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="15" class="simpeg-center" style="padding: 20px;">Tidak ada data pegawai ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
