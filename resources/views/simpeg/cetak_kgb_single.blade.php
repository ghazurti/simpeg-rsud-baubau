<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Pemberitahuan KGB - {{ $p?->nama }}</title>
    <style>
        @page { size: A4 portrait; margin: 16mm 20mm; }
        * { box-sizing: border-box; color: #000 !important; background: #fff !important; }
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; line-height: 1.4; margin: 0; padding: 16px; }
        .no-print { text-align: right; margin-bottom: 10px; }
        .no-print button { padding: 6px 14px; border: 1px solid #000; background: #fff; color: #000; cursor: pointer; font-family: Arial, sans-serif; font-size: 9.5pt; }
        .kop { display: flex; align-items: center; justify-content: space-between; border-bottom: 3px double #000; padding-bottom: 7px; margin-bottom: 12px; }
        .kop img { width: 66px; height: 66px; object-fit: contain; }
        .kop-text { text-align: center; flex: 1; padding: 0 10px; }
        .kop-pemda, .kop-dinas { font-size: 11.5pt; font-weight: bold; }
        .kop-rs { font-size: 13.5pt; font-weight: bold; }
        .kop-addr { font-size: 8.8pt; }
        .meta-row { display: flex; justify-content: space-between; margin-bottom: 12px; }
        .meta-left { width: 58%; }
        .meta-right { width: 40%; }
        table.meta { border-collapse: collapse; width: 100%; }
        table.meta td { padding: 1px 3px; vertical-align: top; }
        table.detail { width: 100%; border-collapse: collapse; margin: 8px 0 10px; }
        table.detail td { padding: 3px 5px; vertical-align: top; }
        table.detail td.no { width: 22px; }
        table.detail td.lbl { width: 38%; }
        table.detail td.sep { width: 14px; text-align: center; }
        .indent { text-indent: 32px; text-align: justify; margin: 8px 0; }
        .ttd-wrap { width: 48%; margin-left: auto; margin-top: 20px; text-align: center; }
        .ttd-space { height: 60px; }
        .tembusan { margin-top: 18px; font-size: 9.5pt; }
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

    <div class="meta-row">
        <div class="meta-left">
            <table class="meta">
                <tr><td style="width: 72px;">Nomor</td><td style="width: 10px;">:</td><td>{{ $kgb->nomor_surat ?: '822.3 / ...... / RSUD-BB / ' . now()->year }}</td></tr>
                <tr><td>Lampiran</td><td>:</td><td>-</td></tr>
                <tr><td>Perihal</td><td>:</td><td><strong>Kenaikan Gaji Berkala (KGB)</strong></td></tr>
            </table>
        </div>
        <div class="meta-right">
            <div>Baubau, {{ $kgb->tanggal_surat?->translatedFormat('d F Y') ?: now()->translatedFormat('d F Y') }}</div>
            <div style="margin-top: 6px;">Kepada Yth.</div>
            <div><strong>Kepala Badan Pengelolaan Keuangan dan Aset Daerah Kota Baubau</strong></div>
            <div>di -</div>
            <div style="padding-left: 18px;"><strong>Baubau</strong></div>
        </div>
    </div>

    <p class="indent">Dengan ini diberitahukan bahwa berhubung telah dipenuhinya masa kerja dan syarat-syarat lainnya kepada Pegawai Negeri Sipil tersebut di bawah ini:</p>

    <table class="detail">
        <tr><td class="no">1.</td><td class="lbl">Nama</td><td class="sep">:</td><td><strong>{{ $p?->nama ?: '-' }}</strong></td></tr>
        <tr><td class="no">2.</td><td class="lbl">NIP</td><td class="sep">:</td><td>{{ $p?->nip_baru ?: '-' }}</td></tr>
        <tr><td class="no">3.</td><td class="lbl">Pangkat / Golongan Ruang</td><td class="sep">:</td><td>{{ trim(($kgb->pangkat ?: ($p?->pangkat ?: '-')) . ' / ' . ($kgb->gol_ruang ?: ($p?->gol_ruang ?: '-'))) }}</td></tr>
        <tr><td class="no">4.</td><td class="lbl">Jabatan / Unit Kerja</td><td class="sep">:</td><td>{{ trim(($p?->jabatan_nama ?: '-') . ($p?->penempatan ? ' - ' . $p->penempatan : '')) }}</td></tr>
        <tr><td class="no">5.</td><td class="lbl">Gaji Pokok Lama</td><td class="sep">:</td><td>{{ $kgb->gaji_pokok_lama ? 'Rp ' . number_format((int) $kgb->gaji_pokok_lama, 0, ',', '.') . ',-' : 'Rp ........................,-' }}</td></tr>
        <tr><td class="no"></td><td class="lbl">Atas Dasar SK Terakhir</td><td class="sep">:</td><td>{{ $kgb->dasar_sk_lama ?: '-' }}</td></tr>
        <tr><td class="no"></td><td class="lbl">Tanggal Mulai Berlaku Gaji Lama</td><td class="sep">:</td><td>{{ $kgb->tmt_kgb_lama?->format('d-m-Y') ?: '-' }}</td></tr>
        <tr><td class="no"></td><td class="lbl">Masa Kerja Golongan Lama</td><td class="sep">:</td><td>{{ $kgb->mk_lama_tahun }} Tahun {{ $kgb->mk_lama_bulan }} Bulan</td></tr>
    </table>

    <p style="margin: 6px 0;"><strong>Diberikan Kenaikan Gaji Berkala hingga memperoleh:</strong></p>

    <table class="detail">
        <tr><td class="no">6.</td><td class="lbl">Gaji Pokok Baru</td><td class="sep">:</td><td><strong>{{ $kgb->gaji_pokok_baru ? 'Rp ' . number_format((int) $kgb->gaji_pokok_baru, 0, ',', '.') . ',-' : 'Rp ........................,-' }}</strong></td></tr>
        <tr><td class="no">7.</td><td class="lbl">Berdasarkan Masa Kerja</td><td class="sep">:</td><td><strong>{{ $kgb->mk_baru_tahun }} Tahun {{ $kgb->mk_baru_bulan }} Bulan</strong></td></tr>
        <tr><td class="no">8.</td><td class="lbl">Dalam Golongan / Ruang</td><td class="sep">:</td><td>{{ $kgb->gol_ruang ?: ($p?->gol_ruang ?: '-') }}</td></tr>
        <tr><td class="no">9.</td><td class="lbl">Mulai Tanggal (TMT)</td><td class="sep">:</td><td><strong>{{ $kgb->tmt_kgb_baru?->format('d-m-Y') ?: '-' }}</strong></td></tr>
        <tr><td class="no">10.</td><td class="lbl">Kenaikan Gaji Berkala Berikutnya</td><td class="sep">:</td><td>{{ $kgb->tmt_kgb_berikutnya?->format('d-m-Y') ?: '-' }}</td></tr>
    </table>

    <p class="indent">Diharapkan agar sesuai dengan ketentuan peraturan perundang-undangan yang berlaku, kepada pegawai tersebut dapat dibayarkan penghasilannya berdasarkan gaji pokok yang baru.</p>

    <div class="ttd-wrap">
        <div><strong>Plt. Direktur RSUD Kota Baubau</strong></div>
        <div class="ttd-space"></div>
        <div><strong><u>dr. KENANGAN, MARS., M.Kes</u></strong></div>
    </div>

    <div class="tembusan">
        <strong>Tembusan disampaikan kepada Yth.:</strong><br>
        1. Kepala BKPSDM Kota Baubau;<br>
        2. Bendahara Pengeluaran RSUD Kota Baubau;<br>
        3. Pegawai yang bersangkutan;<br>
        4. Arsip.
    </div>
</body>
</html>
