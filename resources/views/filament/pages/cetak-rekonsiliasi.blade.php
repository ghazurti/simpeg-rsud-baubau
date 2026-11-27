<x-filament-panels::page>
    @include('filament.pages.partials.print-styles')
    @include('filament.pages.partials.kop-surat')

    <div class="simpeg-print-header">
        <h2>{{ $this->judul }}</h2>
        <p>LINGKUP BLUD RUMAH SAKIT UMUM DAERAH KOTA BAUBAU &bull; KEADAAN {{ strtoupper(now()->translatedFormat('d F Y')) }}</p>
    </div>

    <div class="simpeg-toolbar no-print">
        <div class="simpeg-controls">
            <button
                type="button"
                wire:click="$set('kategori', 'struktural')"
                class="simpeg-pill {{ $kategori === 'struktural' ? 'active' : '' }}"
            >
                Jabatan Struktural
            </button>
            <button
                type="button"
                wire:click="$set('kategori', 'fungsional')"
                class="simpeg-pill {{ $kategori === 'fungsional' ? 'active' : '' }}"
            >
                Jabatan Fungsional
            </button>
            <button
                type="button"
                wire:click="$set('kategori', 'non-fungsional')"
                class="simpeg-pill {{ $kategori === 'non-fungsional' ? 'active' : '' }}"
            >
                Non-Fungsional
            </button>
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
                    <th>NIP LAMA</th>
                    <th>NIP BARU</th>
                    <th>TANGGAL LAHIR</th>
                    <th>JK (1=L, 2=P)</th>
                    <th>TMT CPNS</th>
                    <th>TMT PNS</th>
                    <th>KODE GOL</th>
                    <th>TMT GOL. RUANG</th>
                    <th>MK THN</th>
                    <th>MK BLN</th>
                    @if($kategori === 'struktural')
                        <th>KODE ESELON</th>
                    @endif
                    <th class="simpeg-left">NAMA JABATAN</th>
                    <th>TELP / HP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($this->pegawais as $idx => $p)
                    <tr>
                        <td class="simpeg-center">{{ $idx + 1 }}</td>
                        <td class="simpeg-bold">{{ $p->nama }}</td>
                        <td class="simpeg-mono simpeg-center">{{ $p->nip_lama ?: '-' }}</td>
                        <td class="simpeg-mono simpeg-center">{{ $p->nip_baru ?: '-' }}</td>
                        <td class="simpeg-center">{{ $p->tanggal_lahir ? $p->tanggal_lahir->format('d/m/Y') : ($p->tanggal_lahir_raw ?: '-') }}</td>
                        <td class="simpeg-center">{{ $p->jenis_kelamin == 'L' ? '1' : ($p->jenis_kelamin == 'P' ? '2' : $p->jenis_kelamin) }}</td>
                        <td class="simpeg-mono simpeg-center">{{ $p->tmt_cpns_raw ?: ($p->tmt_cpns ? $p->tmt_cpns->format('dmY') : '-') }}</td>
                        <td class="simpeg-mono simpeg-center">{{ $p->tmt_pns_raw ?: ($p->tmt_pns ? $p->tmt_pns->format('dmY') : '-') }}</td>
                        <td class="simpeg-center simpeg-emerald">{{ $p->kode_golongan ?: $p->gol_ruang }}</td>
                        <td class="simpeg-mono simpeg-center">{{ $p->tmt_golongan ? $p->tmt_golongan->format('dmY') : ($p->tmt_golongan_raw ?: '-') }}</td>
                        <td class="simpeg-center simpeg-bold">{{ $p->mk_tahun }}</td>
                        <td class="simpeg-center">{{ $p->mk_bulan }}</td>
                        @if($kategori === 'struktural')
                            <td class="simpeg-center">{{ $p->kode_eselon ?: ($p->eselon ?: '-') }}</td>
                        @endif
                        <td>{{ $p->jabatan_nama ?: '-' }}</td>
                        <td class="simpeg-mono simpeg-center">{{ $p->no_telp ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $kategori === 'struktural' ? 15 : 14 }}" class="simpeg-center" style="padding: 20px;">Tidak ada data pegawai ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
