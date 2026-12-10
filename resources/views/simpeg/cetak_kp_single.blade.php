<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Usulan Kenaikan Pangkat - {{ $p?->nama }}</title>
    <style>
        @page { size: A4 portrait; margin: 18mm 20mm; }
        * { box-sizing: border-box; color: #000 !important; background: #fff !important; }
        body { font-family: "Times New Roman", Times, serif; font-size: 11.5pt; line-height: 1.45; margin: 0; padding: 16px; }
        .no-print { text-align: right; margin-bottom: 12px; }
        .no-print button { padding: 6px 14px; border: 1px solid #000; background: #fff; color: #000; cursor: pointer; font-family: Arial, sans-serif; font-size: 10pt; }
        .kop { display: flex; align-items: center; justify-content: space-between; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 14px; }
        .kop img { width: 68px; height: 68px; object-fit: contain; }
        .kop-text { text-align: center; flex: 1; padding: 0 10px; }
        .kop-pemda { font-size: 12pt; font-weight: bold; }
        .kop-dinas { font-size: 12pt; font-weight: bold; }
        .kop-rs { font-size: 14pt; font-weight: bold; letter-spacing: 0.4px; }
        .kop-addr { font-size: 9pt; }
        .judul { text-align: center; font-weight: bold; text-decoration: underline; font-size: 12.5pt; margin: 12px 0 4px; }
        .subjudul { text-align: center; font-size: 10.5pt; margin-bottom: 14px; }
        table.bio { width: 100%; border-collapse: collapse; margin: 10px 0 14px; }
        table.bio td { padding: 4px 6px; vertical-align: top; }
        table.bio td.lbl { width: 36%; }
        table.bio td.sep { width: 3%; text-align: center; }
        table.grid { width: 100%; border-collapse: collapse; margin: 10px 0 14px; }
        table.grid th, table.grid td { border: 1px solid #000; padding: 6px 8px; text-align: left; }
        table.grid th { font-weight: bold; text-align: center; }
        .ttd-wrap { width: 48%; margin-left: auto; margin-top: 24px; text-align: center; }
        .ttd-space { height: 64px; }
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

    <div class="judul">LEMBAR USULAN KENAIKAN PANGKAT PNS</div>
    <div class="subjudul">Periode: {{ $kp->periode_kp ?: ($kp->tmt_kp_berikutnya?->format('d/m/Y') ?: '-') }}</div>

    <p>Dengan ini diusulkan Kenaikan Pangkat Pegawai Negeri Sipil di lingkungan Rumah Sakit Umum Daerah Kota Baubau dengan data sebagai berikut:</p>

    <table class="bio">
        <tr><td class="lbl">1. Nama Lengkap</td><td class="sep">:</td><td><strong>{{ $p?->nama ?: '-' }}</strong></td></tr>
        <tr><td class="lbl">2. NIP</td><td class="sep">:</td><td>{{ $p?->nip_baru ?: '-' }}</td></tr>
        <tr><td class="lbl">3. Tempat / Tanggal Lahir</td><td class="sep">:</td><td>{{ trim(($p?->tempat_lahir ?: '-') . ', ' . ($p?->tanggal_lahir?->format('d-m-Y') ?: ($p?->tahun_lahir ?: '-'))) }}</td></tr>
        <tr><td class="lbl">4. Pendidikan Terakhir</td><td class="sep">:</td><td>{{ $p?->pendidikan_lengkap ?: ($p?->pendidikan_nama ?: '-') }}</td></tr>
        <tr><td class="lbl">5. Jabatan</td><td class="sep">:</td><td>{{ $p?->jabatan_nama ?: '-' }}</td></tr>
        <tr><td class="lbl">6. Unit Kerja / Penempatan</td><td class="sep">:</td><td>{{ $p?->penempatan ?: 'RSUD Kota Baubau' }}</td></tr>
        <tr><td class="lbl">7. Jenis Kenaikan Pangkat</td><td class="sep">:</td><td>{{ $kp->jenis_kp ?: 'Reguler' }}</td></tr>
        <tr><td class="lbl">8. Status Proses</td><td class="sep">:</td><td>{{ $kp->status }}</td></tr>
    </table>

    <table class="grid">
        <thead>
            <tr>
                <th>Uraian</th>
                <th>Pangkat / Golongan Lama</th>
                <th>Pangkat / Golongan Usulan Baru</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Pangkat</strong></td>
                <td>{{ $kp->pangkat_lama ?: '-' }}</td>
                <td><strong>{{ $kp->pangkat_baru ?: '-' }}</strong></td>
            </tr>
            <tr>
                <td><strong>Golongan / Ruang</strong></td>
                <td>{{ $kp->gol_ruang_lama ?: '-' }}</td>
                <td><strong>{{ $kp->gol_ruang_baru ?: '-' }}</strong></td>
            </tr>
            <tr>
                <td><strong>TMT Pangkat</strong></td>
                <td>{{ $kp->tmt_golongan_lama?->format('d-m-Y') ?: '-' }}</td>
                <td><strong>{{ $kp->tmt_kp_berikutnya?->format('d-m-Y') ?: '-' }}</strong></td>
            </tr>
            @if($kp->nomor_sk)
            <tr>
                <td><strong>Nomor / Tanggal SK</strong></td>
                <td colspan="2">{{ $kp->nomor_sk }} (Tanggal: {{ $kp->tanggal_sk?->format('d-m-Y') ?: '-' }})</td>
            </tr>
            @endif
        </tbody>
    </table>

    @if($kp->keterangan)
        <p><strong>Catatan:</strong> {{ $kp->keterangan }}</p>
    @endif

    <p>Demikian lembar usulan kenaikan pangkat ini dibuat untuk diproses lebih lanjut sesuai ketentuan peraturan perundang-undangan yang berlaku.</p>

    <div class="ttd-wrap">
        <div>Baubau, {{ now()->translatedFormat('d F Y') }}</div>
        <div><strong>Plt. Direktur RSUD Kota Baubau</strong></div>
        <div class="ttd-space"></div>
        <div><strong><u>dr. KENANGAN, MARS., M.Kes</u></strong></div>
    </div>
</body>
</html>
