@extends('layouts.app')

@section('title', 'Daftar Nominatif PNS - SIMPEG RSUD Kota Baubau')

@section('content')
<div class="text-center mb-4">
    <h2 class="text-base md:text-lg font-bold uppercase">DAFTAR NOMINATIF PNS BLUD RSUD KOTA BAUBAU</h2>
    <p class="text-xs font-semibold text-slate-600">KEADAAN {{ strtoupper(now()->translatedFormat('d F Y')) }}</p>
</div>

<div class="flex flex-wrap items-center justify-between gap-3 mb-4 no-print">
    <form method="GET" action="{{ route('simpeg.nominatif') }}" class="flex items-center gap-2 text-xs">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari Nama, NIP, atau Unit..." class="border border-slate-300 rounded-lg px-3 py-1.5 w-64">
        <button type="submit" class="bg-emerald-700 text-white font-semibold px-3.5 py-1.5 rounded-lg">Cari</button>
    </form>
    <div class="flex gap-2">
        <a href="{{ route('simpeg.export.excel', 'nominatif') }}" class="bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">Unduh Excel Nominatif (.xlsx)</a>
        <a href="{{ route('simpeg.export.excel', 'all') }}" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">Unduh Excel 9 Sheet (.xlsx)</a>
        <button onclick="window.print()" class="bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold px-3.5 py-2 rounded-lg">Cetak Nominatif</button>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-300 shadow-sm overflow-x-auto">
    <table class="w-full text-[11px] border-collapse">
        <thead>
            <tr class="bg-slate-100 text-slate-800 border-b border-slate-300 text-center font-bold">
                <th class="border border-slate-300 py-2 px-1.5">NO</th>
                <th class="border border-slate-300 py-2 px-2 text-left">NAMA</th>
                <th class="border border-slate-300 py-2 px-2">NIP / KARPEG</th>
                <th class="border border-slate-300 py-2 px-2">PANGKAT / GOL</th>
                <th class="border border-slate-300 py-2 px-2">TMT GOL</th>
                <th class="border border-slate-300 py-2 px-2">JABATAN</th>
                <th class="border border-slate-300 py-2 px-1.5">MK (THN/BLN)</th>
                <th class="border border-slate-300 py-2 px-2">PENDIDIKAN (LULUS / TK)</th>
                <th class="border border-slate-300 py-2 px-2">TEMPAT & TGL LAHIR</th>
                <th class="border border-slate-300 py-2 px-1.5">JK</th>
                <th class="border border-slate-300 py-2 px-1.5">SUMPAH PNS</th>
                <th class="border border-slate-300 py-2 px-1.5">AGAMA</th>
                <th class="border border-slate-300 py-2 px-2">NO. KARSI / KARSU</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @foreach($pegawais as $idx => $p)
            <tr class="hover:bg-slate-50">
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $idx + 1 }}</td>
                <td class="border border-slate-200 py-1.5 px-2 font-semibold text-slate-900">{{ $p->nama }}</td>
                <td class="border border-slate-200 py-1.5 px-2 font-mono text-center">
                    <div>{{ $p->nip_baru ?: '-' }}</div>
                    <div class="text-slate-500">{{ $p->no_karpeg ?: '-' }}</div>
                </td>
                <td class="border border-slate-200 py-1.5 px-2 text-center">
                    <div>{{ $p->pangkat }}</div>
                    <div class="font-bold text-emerald-800">{{ $p->gol_ruang }}</div>
                </td>
                <td class="border border-slate-200 py-1.5 px-2 text-center">{{ $p->tmt_golongan ? $p->tmt_golongan->format('d/m/Y') : ($p->tmt_golongan_raw ?: '-') }}</td>
                <td class="border border-slate-200 py-1.5 px-2">{{ $p->jabatan_nama ?: '-' }}</td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $p->mk_tahun }} thn / {{ $p->mk_bulan }} bln</td>
                <td class="border border-slate-200 py-1.5 px-2">
                    <div class="font-medium">{{ $p->pendidikan_nama ?: '-' }}</div>
                    <div class="text-slate-500">{{ $p->pendidikan_tk ?: '-' }} ({{ $p->pendidikan_lulus_tahun ?: '-' }})</div>
                </td>
                <td class="border border-slate-200 py-1.5 px-2 text-center">
                    <div>{{ $p->tempat_lahir ?: '-' }}</div>
                    <div class="text-slate-500">{{ $p->tanggal_lahir ? $p->tanggal_lahir->format('d/m/Y') : ($p->tanggal_lahir_raw ?: '-') }}</div>
                </td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $p->jenis_kelamin }}</td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $p->sumpah_pns ?: '-' }}</td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $p->agama ?: '-' }}</td>
                <td class="border border-slate-200 py-1.5 px-2 text-center">{{ $p->no_karsu_karsi ?: '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
