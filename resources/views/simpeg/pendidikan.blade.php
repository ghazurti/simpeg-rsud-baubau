@extends('layouts.app')

@section('title', 'Daftar Pegawai Menurut Pendidikan - SIMPEG RSUD Kota Baubau')

@section('content')
<div class="text-center mb-4">
    <h2 class="text-base md:text-lg font-bold uppercase">DAFTAR PEGAWAI MENURUT JENIS PENDIDIKAN</h2>
    <p class="text-xs font-semibold text-slate-600">BLUD RUMAH SAKIT UMUM DAERAH KOTA BAUBAU &bull; KEADAAN {{ strtoupper(now()->translatedFormat('d F Y')) }}</p>
</div>

<div class="flex flex-wrap items-center justify-between gap-2 mb-4 no-print">
    <div class="flex flex-wrap gap-1.5 text-xs">
        <a href="{{ route('simpeg.pendidikan') }}" class="px-3 py-1.5 rounded-lg font-semibold {{ !$tkFilter ? 'bg-emerald-700 text-white' : 'bg-white border border-slate-300 text-slate-700' }}">Semua Tingkat</a>
        @foreach($rekapTingkat as $rt)
            @if($rt->pendidikan_tk)
            <a href="{{ route('simpeg.pendidikan', ['tk' => $rt->pendidikan_tk]) }}" class="px-3 py-1.5 rounded-lg font-semibold {{ $tkFilter == $rt->pendidikan_tk ? 'bg-emerald-700 text-white' : 'bg-white border border-slate-300 text-slate-700' }}">
                {{ $rt->pendidikan_tk }} ({{ $rt->total }})
            </a>
            @endif
        @endforeach
    </div>
    <div class="flex gap-2">
        <a href="{{ route('simpeg.export.excel', 'pendidikan') }}" class="bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold px-3.5 py-1.5 rounded-lg">Unduh Excel Pendidikan (.xlsx)</a>
        <a href="{{ route('simpeg.export.excel', 'all') }}" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-3.5 py-1.5 rounded-lg">Unduh Excel 9 Sheet (.xlsx)</a>
        <button onclick="window.print()" class="bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold px-3.5 py-1.5 rounded-lg">Cetak Daftar Pendidikan</button>
    </div>
</div>

<div class="space-y-5">
    @php $noGlobal = 1; @endphp
    @foreach($grouped as $jurusan => $items)
    <div class="bg-white rounded-xl border border-slate-300 shadow-sm overflow-hidden">
        <div class="bg-emerald-50 border-b border-slate-300 px-4 py-2 flex items-center justify-between">
            <h3 class="font-bold text-xs text-emerald-950 uppercase">{{ $jurusan }}</h3>
            <span class="text-xs font-bold bg-emerald-700 text-white px-2.5 py-0.5 rounded-full">{{ $items->count() }} Pegawai</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-[11px] border-collapse">
                <thead>
                    <tr class="bg-slate-100 text-slate-700 border-b border-slate-200 text-left">
                        <th class="py-1.5 px-2.5 w-10">NO</th>
                        <th class="py-1.5 px-2.5 w-14">NO. JNS</th>
                        <th class="py-1.5 px-2.5">NAMA / NIP</th>
                        <th class="py-1.5 px-2.5">PANGKAT / GOL</th>
                        <th class="py-1.5 px-2.5 text-center">JK</th>
                        <th class="py-1.5 px-2.5">PENDIDIKAN / JURUSAN</th>
                        <th class="py-1.5 px-2.5 text-center">TAMAT</th>
                        <th class="py-1.5 px-2.5">BAGIAN / PENEMPATAN</th>
                        <th class="py-1.5 px-2.5">KET</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($items as $idx => $p)
                    <tr class="hover:bg-slate-50">
                        <td class="py-1.5 px-2.5 text-slate-500">{{ $noGlobal++ }}</td>
                        <td class="py-1.5 px-2.5 font-semibold">{{ $idx + 1 }}</td>
                        <td class="py-1.5 px-2.5">
                            <div class="font-bold text-slate-900">{{ $p->nama }}</div>
                            <div class="font-mono text-slate-500">{{ $p->nip_baru ?: '-' }}</div>
                        </td>
                        <td class="py-1.5 px-2.5">
                            <div>{{ $p->pangkat }}</div>
                            <div class="font-bold text-emerald-800">{{ $p->gol_ruang }}</div>
                        </td>
                        <td class="py-1.5 px-2.5 text-center">{{ $p->jenis_kelamin }}</td>
                        <td class="py-1.5 px-2.5">{{ $p->pendidikan_tk }} - {{ $p->pendidikan_nama }}</td>
                        <td class="py-1.5 px-2.5 text-center">{{ $p->pendidikan_lulus_tahun ?: '-' }}</td>
                        <td class="py-1.5 px-2.5">{{ $p->penempatan ?: '-' }}</td>
                        <td class="py-1.5 px-2.5">{{ $p->jabatan_jenis ?: '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
</div>
@endsection
