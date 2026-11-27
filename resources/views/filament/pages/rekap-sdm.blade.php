<x-filament-panels::page>
    @include('filament.pages.partials.print-styles')
    @include('filament.pages.partials.kop-surat')

    @php $r = $this->ringkasan; @endphp

    <div class="simpeg-print-header">
        <h2>REKAPITULASI SUMBER DAYA MANUSIA (SDM) RSUD KOTA BAUBAU</h2>
        <p>PNS / PPPK PENUH WAKTU, PPPK PARUH WAKTU, DAN TENAGA KONTRAK &bull; KEADAAN {{ strtoupper(now()->translatedFormat('d F Y')) }}</p>
    </div>

    <div class="simpeg-summary-grid">
        <div class="simpeg-stat-box">
            <div class="simpeg-stat-label">PNS / PPPK Penuh Waktu</div>
            <div class="simpeg-stat-value">{{ $r['pns'] }}</div>
            <div class="simpeg-stat-sub">{{ $r['pns_pct'] }} dari total SDM</div>
        </div>
        <div class="simpeg-stat-box info">
            <div class="simpeg-stat-label">PPPK Paruh Waktu</div>
            <div class="simpeg-stat-value">{{ $r['pppk_pw'] }}</div>
            <div class="simpeg-stat-sub">{{ $r['pppk_pw_pct'] }} dari total SDM</div>
        </div>
        <div class="simpeg-stat-box warning">
            <div class="simpeg-stat-label">Tenaga Kontrak (SK Direktur)</div>
            <div class="simpeg-stat-value">{{ $r['kontrak'] }}</div>
            <div class="simpeg-stat-sub">{{ $r['kontrak_pct'] }} dari total SDM</div>
        </div>
        <div class="simpeg-stat-box dark-box">
            <div class="simpeg-stat-label">Total Keseluruhan SDM</div>
            <div class="simpeg-stat-value">{{ $r['total'] }}</div>
            <div class="simpeg-stat-sub">100% Pegawai Terdaftar</div>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 18px;">
        <div class="simpeg-card">
            <div class="simpeg-group-header">
                <h3 class="simpeg-group-title">1. Rekapitulasi Berdasarkan Status Kepegawaian</h3>
                <span class="simpeg-badge">{{ $r['total'] }} Orang</span>
            </div>
            <table class="simpeg-table">
                <thead>
                    <tr>
                        <th style="width: 45px;">NO</th>
                        <th class="simpeg-left">STATUS KEPEGAWAIAN</th>
                        <th style="width: 120px;">JUMLAH</th>
                        <th style="width: 120px;">PERSENTASE</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="simpeg-center">1</td>
                        <td class="simpeg-bold">PNS / PPPK Penuh Waktu (DBASE)</td>
                        <td class="simpeg-center simpeg-bold">{{ $r['pns'] }}</td>
                        <td class="simpeg-center">{{ $r['pns_pct'] }}</td>
                    </tr>
                    <tr>
                        <td class="simpeg-center">2</td>
                        <td class="simpeg-bold">PPPK Paruh Waktu</td>
                        <td class="simpeg-center simpeg-bold">{{ $r['pppk_pw'] }}</td>
                        <td class="simpeg-center">{{ $r['pppk_pw_pct'] }}</td>
                    </tr>
                    <tr>
                        <td class="simpeg-center">3</td>
                        <td class="simpeg-bold">Tenaga Kontrak (SK Direktur)</td>
                        <td class="simpeg-center simpeg-bold">{{ $r['kontrak'] }}</td>
                        <td class="simpeg-center">{{ $r['kontrak_pct'] }}</td>
                    </tr>
                    <tr style="background: rgba(16, 185, 129, 0.12);">
                        <td colspan="2" class="simpeg-bold">TOTAL KESELURUHAN</td>
                        <td class="simpeg-center simpeg-bold">{{ $r['total'] }}</td>
                        <td class="simpeg-center simpeg-bold">100.0%</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="simpeg-card">
            <div class="simpeg-group-header">
                <h3 class="simpeg-group-title">2. Rekapitulasi Berdasarkan Tingkat Pendidikan</h3>
            </div>
            <table class="simpeg-table">
                <thead>
                    <tr>
                        <th style="width: 45px;">NO</th>
                        <th class="simpeg-left">TINGKAT PENDIDIKAN</th>
                        <th>PNS / PPPK FULL</th>
                        <th>PPPK PARUH WAKTU</th>
                        <th>TENAGA KONTRAK</th>
                        <th>TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($this->rekapPendidikan as $idx => $row)
                        <tr>
                            <td class="simpeg-center">{{ $idx + 1 }}</td>
                            <td class="simpeg-bold">{{ $row['tingkat'] }}</td>
                            <td class="simpeg-center">{{ $row['pns'] }}</td>
                            <td class="simpeg-center">{{ $row['pppk_pw'] }}</td>
                            <td class="simpeg-center">{{ $row['kontrak'] }}</td>
                            <td class="simpeg-center simpeg-bold">{{ $row['total'] }}</td>
                        </tr>
                    @endforeach
                    <tr style="background: rgba(16, 185, 129, 0.12);">
                        <td colspan="2" class="simpeg-bold">TOTAL</td>
                        <td class="simpeg-center simpeg-bold">{{ $r['pns'] }}</td>
                        <td class="simpeg-center simpeg-bold">{{ $r['pppk_pw'] }}</td>
                        <td class="simpeg-center simpeg-bold">{{ $r['kontrak'] }}</td>
                        <td class="simpeg-center simpeg-bold">{{ $r['total'] }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px;">
            <div class="simpeg-card">
                <div class="simpeg-group-header">
                    <h3 class="simpeg-group-title">3. Rincian Jenis Jabatan PNS / PPPK Full</h3>
                    <span class="simpeg-badge">{{ $r['pns'] }}</span>
                </div>
                <table class="simpeg-table">
                    <thead>
                        <tr>
                            <th style="width: 45px;">NO</th>
                            <th class="simpeg-left">JENIS JABATAN</th>
                            <th style="width: 90px;">JUMLAH</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($this->rekapPnsJabatan as $idx => $row)
                            <tr>
                                <td class="simpeg-center">{{ $idx + 1 }}</td>
                                <td class="simpeg-bold">{{ $row->jenis }}</td>
                                <td class="simpeg-center simpeg-bold">{{ $row->total }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="simpeg-card">
                <div class="simpeg-group-header">
                    <h3 class="simpeg-group-title">4. Rincian Kategori Tenaga Kontrak (SK)</h3>
                    <span class="simpeg-badge">{{ $r['kontrak'] }}</span>
                </div>
                <table class="simpeg-table">
                    <thead>
                        <tr>
                            <th style="width: 45px;">NO</th>
                            <th class="simpeg-left">KATEGORI TENAGA</th>
                            <th style="width: 90px;">JUMLAH</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($this->rekapKontrakKategori as $idx => $row)
                            <tr>
                                <td class="simpeg-center">{{ $idx + 1 }}</td>
                                <td class="simpeg-bold">{{ $row->kategori }}</td>
                                <td class="simpeg-center simpeg-bold">{{ $row->total }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="simpeg-card">
            <div class="simpeg-group-header">
                <h3 class="simpeg-group-title">5. Rekapitulasi Sebaran Per Ruangan / Unit Penempatan</h3>
                <span class="simpeg-badge">{{ $this->rekapRuangan->count() }} Unit</span>
            </div>
            <table class="simpeg-table">
                <thead>
                    <tr>
                        <th style="width: 45px;">NO</th>
                        <th class="simpeg-left">RUANGAN / UNIT PENEMPATAN</th>
                        <th>PNS / PPPK FULL</th>
                        <th>PPPK PARUH WAKTU</th>
                        <th>TENAGA KONTRAK</th>
                        <th>TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($this->rekapRuangan as $idx => $row)
                        <tr>
                            <td class="simpeg-center">{{ $idx + 1 }}</td>
                            <td class="simpeg-bold">{{ $row['ruangan'] }}</td>
                            <td class="simpeg-center">{{ $row['pns'] }}</td>
                            <td class="simpeg-center">{{ $row['pppk_pw'] }}</td>
                            <td class="simpeg-center">{{ $row['kontrak'] }}</td>
                            <td class="simpeg-center simpeg-bold">{{ $row['total'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>
