<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Usulan Kenaikan Pangkat PNS - RSUD Kota Baubau</title>
    <style>
        @page { size: A4 landscape; margin: 12mm 14mm; }
        * { box-sizing: border-box; color: #000 !important; background: #fff !important; }
        body { font-family: "Times New Roman", Times, serif; font-size: 10pt; margin: 0; padding: 14px; }
        .no-print { text-align: right; margin-bottom: 10px; }
        .no-print button { padding: 6px 14px; border: 1px solid #000; background: #fff; color: #000; cursor: pointer; font-family: Arial, sans-serif; font-size: 9.5pt; }
        .kop { display: flex; align-items: center; justify-content: space-between; border-bottom: 3px double #000; padding-bottom: 6px; margin-bottom: 10px; }
        .kop img { width: 58px; height: 58px; object-fit: contain; }
        .kop-text { text-align: center; flex: 1; padding: 0 10px; }
        .kop-pemda, .kop-dinas { font-size: 11pt; font-weight: bold; }
        .kop-rs { font-size: 13pt; font-weight: bold; }
        .kop-addr { font-size: 8.5pt; }
        .judul { text-align: center; font-weight: bold; font-size: 11.5pt; margin: 8px 0 2px; }
        .subjudul { text-align: center; font-size: 9.5pt; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 4px 6px; vertical-align: top; }
        th { text-align: center; font-weight: bold; }
        .center { text-align: center; }
        .ttd-wrap { width: 32%; margin-left: auto; margin-top: 20px; text-align: center; page-break-inside: avoid; }
        .ttd-space { height: 56px; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="kop">
        <img src="{{ asset('images/logo-baubau.png') }}" alt="Logo Kota Baubau">
        <div class="kop-text">
            <div class="kop-pemda">PEMERINTAH KOTA BAUBAU</div>
            <div class="kop-dinas">DINAS KESEHATAN</div>
            <div class="kop-rs">RUMAH SAKIT UMUM DAERAH</div>
            <div class="kop-addr">Jl. Drs. H. La Ode Manarfa, Badia, Murhum, Baubau, Sulawesi Tenggara 93727</div>
            <div class="kop-addr">Telp. (0402) 2825356 &bull; Pos-el: rsud@baubaukota.go.id</div>
        </div>
        <img src="{{ asset('images/logo-rsud.jpg') }}" alt="Logo RSUD Kota Baubau">
    </div>

    <div class="judul">DAFTAR NOMINATIF JADWAL &amp; USULAN KENAIKAN PANGKAT (KP) PNS</div>
    <div class="subjudul">Kategori: {{ $labelTab }} &bull; Total: {{ $rows->count() }} Pegawai &bull; Dicetak: {{ now()->format('d/m/Y') }}</div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Nama / NIP</th>
                <th>Jabatan / Unit</th>
                <th style="width: 90px;">Gol. Lama</th>
                <th style="width: 78px;">TMT Lama</th>
                <th style="width: 90px;">Gol. Baru</th>
                <th style="width: 78px;">Jatuh Tempo</th>
                <th style="width: 85px;">Jenis KP</th>
                <th style="width: 80px;">Tahap</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $i => $row)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>
                        <strong>{{ $row->pegawai?->nama ?: '-' }}</strong><br>
                        NIP. {{ $row->pegawai?->nip_baru ?: '-' }}
                    </td>
                    <td>
                        {{ $row->pegawai?->jabatan_nama ?: '-' }}
                        @if($row->pegawai?->penempatan)
                            <br>({{ $row->pegawai->penempatan }})
                        @endif
                    </td>
                    <td class="center">{{ $row->gol_ruang_lama ?: '-' }}</td>
                    <td class="center">{{ $row->tmt_golongan_lama?->format('d/m/Y') ?: '-' }}</td>
                    <td class="center"><strong>{{ $row->gol_ruang_baru ?: '-' }}</strong></td>
                    <td class="center">{{ $row->tmt_kp_berikutnya?->format('d/m/Y') ?: '-' }}</td>
                    <td class="center">{{ $row->jenis_kp }}</td>
                    <td class="center">{{ $row->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">Belum ada data kenaikan pangkat pada kategori ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="ttd-wrap">
        <div>Baubau, {{ now()->translatedFormat('d F Y') }}</div>
        <div><strong>Plt. Direktur RSUD Kota Baubau</strong></div>
        <div class="ttd-space"></div>
        <div><strong><u>dr. KENANGAN, MARS., M.Kes</u></strong></div>
    </div>
</body>
</html>
