<x-filament-panels::page>
    @include('filament.pages.partials.print-styles')
    @include('filament.pages.partials.kop-surat')

    @php $tot = $this->totals; @endphp

    <div class="simpeg-print-header">
        <h2>DATA PEGAWAI RUMAH SAKIT UMUM DAERAH KOTA BAUBAU</h2>
        <p>PER {{ strtoupper($bulan) }} TAHUN {{ $tahun }}</p>
    </div>

    <div class="simpeg-toolbar no-print">
        <div class="simpeg-controls">
            <button
                type="button"
                wire:click="$set('mode', 'rincian')"
                class="simpeg-pill {{ $mode === 'rincian' ? 'active' : '' }}"
            >
                Rincian Jenis Tenaga ({{ $this->rincian->count() }})
            </button>
            <button
                type="button"
                wire:click="$set('mode', 'ringkas')"
                class="simpeg-pill {{ $mode === 'ringkas' ? 'active' : '' }}"
            >
                Rekap Ringkas (9 Kelompok)
            </button>
        </div>

        <div class="simpeg-controls">
            <select wire:model.live="bulan" class="simpeg-select" title="Bulan Laporan">
                @foreach(\App\Filament\Pages\RekapJenisTenaga::BULAN_OPTIONS as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
            <input
                type="number"
                wire:model.live="tahun"
                min="2020"
                max="2099"
                class="simpeg-input"
                style="width: 90px; text-align: center;"
                title="Tahun Laporan"
            >
            <input
                type="date"
                wire:model.live="tanggalCetak"
                class="simpeg-input"
                title="Tanggal Cetak / Tanda Tangan"
            >
        </div>
    </div>

    <div class="no-print" style="margin-bottom: 12px; font-size: 12px; color: #065f46; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 8px 12px;">
        <strong>Otomatis dari Database:</strong> Seluruh angka di bawah dihitung langsung dari data pegawai aktif (<strong>{{ $tot['total'] }}</strong> pegawai). Jika ada penambahan/edit pegawai, rekapan langsung berubah otomatis.
    </div>

    @if($showSettings)
        <div class="simpeg-card no-print" style="padding: 14px; margin-bottom: 14px;">
            <div style="font-size: 12px; font-weight: 700; margin-bottom: 10px;">Pengaturan Penandatangan (TTD)</div>
            <div class="simpeg-controls" style="margin-bottom: 12px;">
                <input type="text" wire:model.live="kotaTtd" placeholder="Kota (Baubau)" class="simpeg-input" style="width: 130px;">
                <input type="text" wire:model.live="jabatanTtd" placeholder="Jabatan (Pembuat Daftar)" class="simpeg-input" style="width: 180px;">
                <input type="text" wire:model.live="namaTtd" placeholder="Nama Penandatangan" class="simpeg-input" style="width: 240px;">
                <input type="text" wire:model.live="nipTtd" placeholder="NIP" class="simpeg-input" style="width: 220px;">
                <button type="button" wire:click="simpanKeterangan" class="simpeg-pill active">Simpan Keterangan</button>
            </div>
            <div class="simpeg-muted" style="font-size: 11px;">
                Anda juga dapat mengisi kolom <strong>Keterangan</strong> langsung di baris tabel di bawah (misalnya: <em>3 orang ASN Tubel</em>), lalu klik <strong>Simpan Keterangan</strong>.
            </div>
        </div>
    @endif

    <div class="simpeg-card">
        @if($mode === 'rincian')
            <table class="simpeg-table">
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 44px;">NO</th>
                        <th rowspan="2" class="simpeg-left">JENIS TENAGA</th>
                        <th colspan="4">STATUS KEPEGAWAIAN</th>
                        <th rowspan="2" style="width: 72px;">TOTAL</th>
                        <th rowspan="2" class="simpeg-left">KETERANGAN</th>
                    </tr>
                    <tr>
                        <th style="width: 78px;">ASN</th>
                        <th style="width: 78px;">PPPK</th>
                        <th style="width: 96px;">PARUH WAKTU</th>
                        <th style="width: 104px;">PEGAWAI KONTRAK</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($this->rincian as $row)
                        <tr>
                            <td class="simpeg-center">{{ $row['no'] }}</td>
                            <td class="simpeg-bold">{{ $row['jenis_tenaga'] }}</td>
                            <td class="simpeg-center">{{ $row['jml_asn'] > 0 ? $row['jml_asn'] : '-' }}</td>
                            <td class="simpeg-center">{{ $row['jml_pppk'] > 0 ? $row['jml_pppk'] : '-' }}</td>
                            <td class="simpeg-center">{{ $row['jml_paruh_waktu'] > 0 ? $row['jml_paruh_waktu'] : '-' }}</td>
                            <td class="simpeg-center">{{ $row['jml_kontrak'] > 0 ? $row['jml_kontrak'] : '-' }}</td>
                            <td class="simpeg-center simpeg-bold simpeg-emerald">{{ $row['total'] > 0 ? $row['total'] : '-' }}</td>
                            <td>
                                @if($showSettings)
                                    <input
                                        type="text"
                                        wire:model="keteranganMap.{{ $row['jenis_tenaga'] }}"
                                        placeholder="Catatan opsional..."
                                        class="simpeg-input"
                                        style="width: 100%; padding: 4px 6px; font-size: 11px;"
                                    >
                                @else
                                    {{ $row['keterangan'] }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    <tr style="background: rgba(16, 185, 129, 0.14); font-weight: 800;">
                        <td colspan="2" class="simpeg-center simpeg-bold">TOTAL</td>
                        <td class="simpeg-center simpeg-bold">{{ $tot['asn'] }}</td>
                        <td class="simpeg-center simpeg-bold">{{ $tot['pppk'] }}</td>
                        <td class="simpeg-center simpeg-bold">{{ $tot['pw'] }}</td>
                        <td class="simpeg-center simpeg-bold">{{ $tot['kontrak'] }}</td>
                        <td class="simpeg-center simpeg-bold">{{ $tot['total'] }}</td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        @else
            <table class="simpeg-table">
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 44px;">NO</th>
                        <th rowspan="2" class="simpeg-left">JENIS TENAGA</th>
                        <th colspan="4">STATUS KEPEGAWAIAN</th>
                        <th rowspan="2" style="width: 72px;">TOTAL</th>
                        <th rowspan="2" class="simpeg-left">KETERANGAN</th>
                    </tr>
                    <tr>
                        <th style="width: 78px;">ASN</th>
                        <th style="width: 78px;">PPPK</th>
                        <th style="width: 96px;">PARUH WAKTU</th>
                        <th style="width: 104px;">PEGAWAI KONTRAK</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($this->ringkas as $idx => $row)
                        <tr>
                            <td class="simpeg-center">{{ $idx + 1 }}</td>
                            <td class="simpeg-bold">{{ $row['kelompok'] }}</td>
                            <td class="simpeg-center">{{ $row['jml_asn'] > 0 ? $row['jml_asn'] : '-' }}</td>
                            <td class="simpeg-center">{{ $row['jml_pppk'] > 0 ? $row['jml_pppk'] : '-' }}</td>
                            <td class="simpeg-center">{{ $row['jml_paruh_waktu'] > 0 ? $row['jml_paruh_waktu'] : '-' }}</td>
                            <td class="simpeg-center">{{ $row['jml_kontrak'] > 0 ? $row['jml_kontrak'] : '-' }}</td>
                            <td class="simpeg-center simpeg-bold simpeg-emerald">{{ $row['total'] }}</td>
                            <td>{{ $row['keterangan'] }}</td>
                        </tr>
                    @endforeach
                    <tr style="background: rgba(16, 185, 129, 0.14); font-weight: 800;">
                        <td colspan="2" class="simpeg-center simpeg-bold">TOTAL</td>
                        <td class="simpeg-center simpeg-bold">{{ $tot['asn'] }}</td>
                        <td class="simpeg-center simpeg-bold">{{ $tot['pppk'] }}</td>
                        <td class="simpeg-center simpeg-bold">{{ $tot['pw'] }}</td>
                        <td class="simpeg-center simpeg-bold">{{ $tot['kontrak'] }}</td>
                        <td class="simpeg-center simpeg-bold">{{ $tot['total'] }}</td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        @endif
    </div>

    <div style="display: flex; justify-content: flex-end; margin-top: 26px; padding-right: 32px;">
        <div style="text-align: center; min-width: 240px; font-size: 12px; line-height: 1.5;">
            <div>{{ $this->tanggalTtdFormatted }}</div>
            <div style="font-weight: 600;">{{ $jabatanTtd }}</div>
            <div style="height: 62px;"></div>
            <div style="font-weight: 800; text-decoration: underline;">{{ $namaTtd }}</div>
            <div>{{ $nipTtd }}</div>
        </div>
    </div>
</x-filament-panels::page>
