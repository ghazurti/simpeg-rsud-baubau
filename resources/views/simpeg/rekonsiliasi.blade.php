@extends('layouts.app')

@section('title', 'Rekonsiliasi ' . ucfirst($kategori) . ' - SIMPEG RSUD Kota Baubau')

@section('content')
<div class="text-center mb-4">
    <h2 class="text-base md:text-lg font-bold uppercase">{{ $judul }}</h2>
    <p class="text-xs font-semibold text-slate-600">LINGKUP BLUD RUMAH SAKIT UMUM DAERAH KOTA BAUBAU &bull; KEADAAN {{ strtoupper(now()->translatedFormat('d F Y')) }}</p>
</div>

<div class="flex flex-wrap items-center justify-between gap-2 mb-4 no-print">
    <div class="flex gap-2 text-xs">
        <a href="{{ route('simpeg.rekonsiliasi', 'struktural') }}" class="px-3.5 py-1.5 rounded-lg font-semibold {{ $kategori == 'struktural' ? 'bg-emerald-700 text-white' : 'bg-white border border-slate-300 text-slate-700' }}">Jabatan Struktural</a>
        <a href="{{ route('simpeg.rekonsiliasi', 'fungsional') }}" class="px-3.5 py-1.5 rounded-lg font-semibold {{ $kategori == 'fungsional' ? 'bg-emerald-700 text-white' : 'bg-white border border-slate-300 text-slate-700' }}">Jabatan Fungsional</a>
        <a href="{{ route('simpeg.rekonsiliasi', 'non-fungsional') }}" class="px-3.5 py-1.5 rounded-lg font-semibold {{ $kategori == 'non-fungsional' ? 'bg-emerald-700 text-white' : 'bg-white border border-slate-300 text-slate-700' }}">Non-Fungsional</a>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('simpeg.export.excel', $kategori) }}" class="bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">Unduh Excel {{ ucfirst($kategori) }} (.xlsx)</a>
        <a href="{{ route('simpeg.export.excel', 'all') }}" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">Unduh Excel 9 Sheet (.xlsx)</a>
        <button onclick="window.print()" class="bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold px-3.5 py-2 rounded-lg">Cetak</button>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-300 shadow-sm overflow-x-auto">
    <table class="w-full text-[11px] border-collapse">
        <thead>
            <tr class="bg-slate-100 text-slate-800 border-b border-slate-300 text-center font-bold">
                <th class="border border-slate-300 py-2 px-1.5">NO</th>
                <th class="border border-slate-300 py-2 px-2 text-left">NAMA</th>
                <th class="border border-slate-300 py-2 px-2">NIP LAMA</th>
                <th class="border border-slate-300 py-2 px-2">NIP BARU</th>
                <th class="border border-slate-300 py-2 px-2">TANGGAL LAHIR</th>
                <th class="border border-slate-300 py-2 px-1.5">JK (1=L, 2=P)</th>
                <th class="border border-slate-300 py-2 px-2">TMT CPNS</th>
                <th class="border border-slate-300 py-2 px-2">TMT PNS</th>
                <th class="border border-slate-300 py-2 px-1.5">KODE GOL</th>
                <th class="border border-slate-300 py-2 px-2">TMT GOL. RUANG</th>
                <th class="border border-slate-300 py-2 px-1.5">MK THN</th>
                <th class="border border-slate-300 py-2 px-1.5">MK BLN</th>
                @if($kategori == 'struktural')
                <th class="border border-slate-300 py-2 px-1.5">KODE ESELON</th>
                @endif
                <th class="border border-slate-300 py-2 px-2 text-left">NAMA JABATAN</th>
                <th class="border border-slate-300 py-2 px-2">TELP / HP</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @foreach($pegawais as $idx => $p)
            <tr class="hover:bg-slate-50">
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $idx + 1 }}</td>
                <td class="border border-slate-200 py-1.5 px-2 font-semibold text-slate-900">{{ $p->nama }}</td>
                <td class="border border-slate-200 py-1.5 px-2 font-mono text-center">{{ $p->nip_lama ?: '-' }}</td>
                <td class="border border-slate-200 py-1.5 px-2 font-mono text-center">{{ $p->nip_baru ?: '-' }}</td>
                <td class="border border-slate-200 py-1.5 px-2 text-center">{{ $p->tanggal_lahir ? $p->tanggal_lahir->format('d/m/Y') : ($p->tanggal_lahir_raw ?: '-') }}</td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $p->jenis_kelamin == 'L' ? '1' : ($p->jenis_kelamin == 'P' ? '2' : $p->jenis_kelamin) }}</td>
                <td class="border border-slate-200 py-1.5 px-2 font-mono text-center">{{ $p->tmt_cpns_raw ?: ($p->tmt_cpns ? $p->tmt_cpns->format('dmY') : '-') }}</td>
                <td class="border border-slate-200 py-1.5 px-2 font-mono text-center">{{ $p->tmt_pns_raw ?: ($p->tmt_pns ? $p->tmt_pns->format('dmY') : '-') }}</td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center font-bold text-emerald-800">{{ $p->kode_golongan ?: $p->gol_ruang }}</td>
                <td class="border border-slate-200 py-1.5 px-2 font-mono text-center">{{ $p->tmt_golongan ? $p->tmt_golongan->format('dmY') : ($p->tmt_golongan_raw ?: '-') }}</td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center font-semibold">{{ $p->mk_tahun }}</td>
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $p->mk_bulan }}</td>
                @if($kategori == 'struktural')
                <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $p->kode_eselon ?: ($p->eselon ?: '-') }}</td>
                @endif
                <td class="border border-slate-200 py-1.5 px-2">{{ $p->jabatan_nama ?: '-' }}</td>
                <td class="border border-slate-200 py-1.5 px-2 font-mono text-center">{{ $p->no_telp ?: '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
