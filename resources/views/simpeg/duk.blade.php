@extends('layouts.app')

@section('title', 'DUK (Daftar Urut Kepangkatan) - SIMPEG RSUD Kota Baubau')

@section('content')
<div class="text-center mb-4">
    <h2 class="text-base md:text-lg font-bold uppercase">DATA DAFTAR URUT KEPANGKATAN (DUK) PNS BLUD RSUD KOTA BAUBAU</h2>
    <p class="text-xs font-semibold text-slate-600">KEADAAN {{ strtoupper(now()->translatedFormat('d F Y')) }}</p>
</div>

<div class="flex flex-wrap items-center justify-between gap-3 mb-4 no-print">
    <form method="GET" action="{{ route('simpeg.duk') }}" class="flex flex-wrap items-center gap-2 text-xs">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari Nama atau NIP..." class="border border-slate-300 rounded-lg px-3 py-1.5 w-60">
        <select name="sort" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-3 py-1.5">
            <option value="duk_otomatis" {{ $sort == 'duk_otomatis' ? 'selected' : '' }}>Urut DUK Otomatis (Golongan & Masa Kerja)</option>
            <option value="no_urut_excel" {{ $sort == 'no_urut_excel' ? 'selected' : '' }}>Urut Nomor DBASE Excel</option>
        </select>
        <button type="submit" class="bg-emerald-700 text-white font-semibold px-3.5 py-1.5 rounded-lg">Tampilkan</button>
    </form>
    <div class="flex gap-2">
        <a href="{{ route('simpeg.export.excel', 'duk') }}" class="bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">Unduh Excel DUK (.xlsx)</a>
        <a href="{{ route('simpeg.export.excel', 'all') }}" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">Unduh Excel 9 Sheet (.xlsx)</a>
        <button onclick="window.print()" class="bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold px-3.5 py-2 rounded-lg">Cetak DUK</button>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-300 shadow-sm overflow-x-auto">
    <table class="w-full text-[11px] border-collapse">
        <thead>
            <tr class="bg-slate-100 text-slate-800 border-b border-slate-300 text-center font-bold">
                <th rowspan="2" class="border border-slate-300 py-2 px-1.5">NO</th>
                <th rowspan="2" class="border border-slate-300 py-2 px-2 text-left">NAMA</th>
                <th rowspan="2" class="border border-slate-300 py-2 px-2">NIP</th>
                <th colspan="2" class="border border-slate-300 py-1 px-2">PANGKAT</th>
                <th colspan="2" class="border border-slate-300 py-1 px-2">JABATAN</th>
                <th colspan="2" class="border border-slate-300 py-1 px-1.5">MASA KERJA</th>
                <th colspan="3" class="border border-slate-300 py-1 px-2">PENDIDIKAN</th>
                <th rowspan="2" class="border border-slate-300 py-2 px-1.5">JK</th>
                <th rowspan="2" class="border border-slate-300 py-2 px-1.5">THN LAHIR</th>
                <th rowspan="2" class="border border-slate-300 py-2 px-2">PENEMPATAN / KET</th>
            </tr>
            <tr class="bg-slate-100 text-slate-700 border-b border-slate-300 text-center font-semibold">
                <th class="border border-slate-300 py-1 px-2">GOL. RUANG</th>
                <th class="border border-slate-300 py-1 px-2">TMT</th>
                <th class="border border-slate-300 py-1 px-2">NAMA / ESELON</th>
                <th class="border border-slate-300 py-1 px-1.5">JENIS</th>
                <th class="border border-slate-300 py-1 px-1.5">THN</th>
                <th class="border border-slate-300 py-1 px-1.5">BLN</th>
                <th class="border border-slate-300 py-1 px-2">JURUSAN</th>
                <th class="border border-slate-300 py-1 px-1.5">LULUS</th>
                <th class="border border-slate-300 py-1 px-1.5">TK</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @foreach($pegawais as $idx => $p)
            <tr class="hover:bg-slate-50">
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $idx + 1 }}</td>
                <td class="border border-slate-200 py-1.5 px-2 font-semibold text-slate-900">{{ $p->nama }}</td>
                <td class="border border-slate-200 py-1.5 px-2 font-mono text-center">{{ $p->nip_baru ?: '-' }}</td>
                <td class="border border-slate-200 py-1.5 px-2 text-center">
                    <div class="font-medium">{{ $p->pangkat }}</div>
                    <div class="font-bold text-emerald-800">{{ $p->gol_ruang }}</div>
                </td>
                <td class="border border-slate-200 py-1.5 px-2 text-center">{{ $p->tmt_golongan ? $p->tmt_golongan->format('d/m/Y') : ($p->tmt_golongan_raw ?: '-') }}</td>
                <td class="border border-slate-200 py-1.5 px-2">{{ $p->jabatan_nama ?: '-' }}</td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $p->jabatan_jenis ?: '-' }}</td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center font-semibold">{{ $p->mk_tahun }}</td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $p->mk_bulan }}</td>
                <td class="border border-slate-200 py-1.5 px-2">{{ $p->pendidikan_nama ?: '-' }}</td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $p->pendidikan_lulus_tahun ?: '-' }}</td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center font-semibold">{{ $p->pendidikan_tk ?: '-' }}</td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $p->jenis_kelamin }}</td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $p->tahun_lahir ?: '-' }}</td>
                <td class="border border-slate-200 py-1.5 px-2">{{ $p->penempatan ?: '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
