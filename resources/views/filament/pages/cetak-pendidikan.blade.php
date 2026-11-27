<x-filament-panels::page>
    @include('filament.pages.partials.print-styles')
    @include('filament.pages.partials.kop-surat')

    <div class="simpeg-print-header">
        <h2>DAFTAR PEGAWAI MENURUT JENIS PENDIDIKAN</h2>
        <p>BLUD RUMAH SAKIT UMUM DAERAH KOTA BAUBAU &bull; KEADAAN {{ strtoupper(now()->translatedFormat('d F Y')) }}</p>
    </div>

    <div class="simpeg-toolbar no-print">
        <div class="simpeg-controls">
            <button
                type="button"
                wire:click="$set('tkFilter', '')"
                class="simpeg-pill {{ $tkFilter === '' ? 'active' : '' }}"
            >
                Semua Tingkat
            </button>
            @foreach($this->rekapTingkat as $rt)
                <button
                    type="button"
                    wire:click="$set('tkFilter', '{{ addslashes($rt->pendidikan_tk) }}')"
                    class="simpeg-pill {{ $tkFilter === $rt->pendidikan_tk ? 'active' : '' }}"
                >
                    {{ $rt->pendidikan_tk }} ({{ $rt->total }})
                </button>
            @endforeach
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 16px;">
        @php $noGlobal = 1; @endphp
        @foreach($this->grouped as $jurusan => $items)
            <div class="simpeg-card">
                <div class="simpeg-group-header">
                    <h3 class="simpeg-group-title">{{ $jurusan }}</h3>
                    <span class="simpeg-badge">{{ $items->count() }} Pegawai</span>
                </div>
                <table class="simpeg-table">
                    <thead>
                        <tr>
                            <th style="width: 40px;">NO</th>
                            <th style="width: 56px;">NO. JNS</th>
                            <th class="simpeg-left">NAMA / NIP</th>
                            <th class="simpeg-left">PANGKAT / GOL</th>
                            <th>JK</th>
                            <th class="simpeg-left">PENDIDIKAN / JURUSAN</th>
                            <th>TAMAT</th>
                            <th class="simpeg-left">BAGIAN / PENEMPATAN</th>
                            <th class="simpeg-left">KET</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $idx => $p)
                            <tr>
                                <td class="simpeg-center">{{ $noGlobal++ }}</td>
                                <td class="simpeg-center simpeg-bold">{{ $idx + 1 }}</td>
                                <td>
                                    <div class="simpeg-bold">{{ $p->nama }}</div>
                                    <div class="simpeg-mono simpeg-muted">{{ $p->nip_baru ?: '-' }}</div>
                                </td>
                                <td>
                                    <div>{{ $p->pangkat }}</div>
                                    <div class="simpeg-emerald">{{ $p->gol_ruang }}</div>
                                </td>
                                <td class="simpeg-center">{{ $p->jenis_kelamin }}</td>
                                <td>{{ $p->pendidikan_tk }} - {{ $p->pendidikan_nama }}</td>
                                <td class="simpeg-center">{{ $p->pendidikan_lulus_tahun ?: '-' }}</td>
                                <td>{{ $p->penempatan ?: '-' }}</td>
                                <td>{{ $p->jabatan_jenis ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
