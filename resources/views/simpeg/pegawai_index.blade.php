@extends('layouts.app')

@section('title', 'Master Pegawai (DBASE) - SIMPEG RSUD Kota Baubau')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4 no-print">
    <div>
        <h2 class="text-lg font-bold text-slate-800">Master Database Pegawai (DBASE-PEGAWAI)</h2>
        <p class="text-xs text-slate-500">Perubahan data di halaman ini otomatis memperbarui DUK, Nominatif, Pendidikan, dan Rekonsiliasi.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('pegawai.create') }}" class="bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">+ Tambah Pegawai</a>
        <a href="{{ route('simpeg.export.excel', 'dbase') }}" class="bg-emerald-900 hover:bg-emerald-950 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">Unduh Excel Sheet DBASE (.xlsx)</a>
        <a href="{{ route('simpeg.export.excel', 'all') }}" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">Unduh Excel Lengkap 9 Sheet (.xlsx)</a>
        <button onclick="window.print()" class="bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold px-3.5 py-2 rounded-lg">Cetak</button>
    </div>
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('pegawai.index') }}" class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm mb-4 grid grid-cols-1 md:grid-cols-6 gap-2.5 text-xs no-print">
    <div class="md:col-span-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari Nama, NIP, NIK, Jabatan, Unit..." class="w-full border border-slate-300 rounded-lg px-3 py-1.5 focus:outline-none focus:border-emerald-600">
    </div>
    <div>
        <select name="gol_ruang" class="w-full border border-slate-300 rounded-lg px-2.5 py-1.5">
            <option value="">-- Semua Golongan --</option>
            @foreach($golongans as $g)
                <option value="{{ $g->gol_ruang }}" {{ request('gol_ruang') == $g->gol_ruang ? 'selected' : '' }}>{{ $g->gol_ruang }} - {{ $g->pangkat }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <select name="jabatan_jenis" class="w-full border border-slate-300 rounded-lg px-2.5 py-1.5">
            <option value="">-- Semua Jenis Jabatan --</option>
            <option value="Struktural" {{ request('jabatan_jenis') == 'Struktural' ? 'selected' : '' }}>Struktural</option>
            <option value="Fungsional" {{ request('jabatan_jenis') == 'Fungsional' ? 'selected' : '' }}>Fungsional</option>
            <option value="Non Fungsional" {{ request('jabatan_jenis') == 'Non Fungsional' ? 'selected' : '' }}>Non-Fungsional</option>
        </select>
    </div>
    <div>
        <select name="pendidikan_tk" class="w-full border border-slate-300 rounded-lg px-2.5 py-1.5">
            <option value="">-- Semua Tingkat Pend. --</option>
            @foreach($tingkatPendidikans as $tk)
                <option value="{{ $tk }}" {{ request('pendidikan_tk') == $tk ? 'selected' : '' }}>{{ $tk }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex gap-1.5">
        <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-3 py-1.5 rounded-lg flex-1">Filter</button>
        <a href="{{ route('pegawai.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold px-3 py-1.5 rounded-lg text-center">Reset</a>
    </div>
</form>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-xs border-collapse">
            <thead>
                <tr class="bg-slate-100 text-slate-700 border-b border-slate-200 text-left">
                    <th class="py-2.5 px-2.5">No</th>
                    <th class="py-2.5 px-2.5">Nama /TTL / Agama</th>
                    <th class="py-2.5 px-2.5">NIP Baru / NIK / NPWP</th>
                    <th class="py-2.5 px-2.5">Pangkat / Gol / TMT</th>
                    <th class="py-2.5 px-2.5">Jabatan & Jenis</th>
                    <th class="py-2.5 px-2.5">MK</th>
                    <th class="py-2.5 px-2.5">Pendidikan</th>
                    <th class="py-2.5 px-2.5">Penempatan / Bagian</th>
                    <th class="py-2.5 px-2.5">No. HP</th>
                    <th class="py-2.5 px-2.5 text-center no-print">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($pegawais as $p)
                <tr class="hover:bg-slate-50 align-top">
                    <td class="py-2 px-2.5 font-medium text-slate-500">{{ $p->no_urut_dbase }}</td>
                    <td class="py-2 px-2.5">
                        <div class="font-bold text-slate-900">{{ $p->nama }}</div>
                        <div class="text-slate-500">{{ $p->tempat_lahir ?: '-' }}, {{ $p->tanggal_lahir ? $p->tanggal_lahir->format('d/m/Y') : ($p->tanggal_lahir_raw ?: '-') }}</div>
                        <div class="text-slate-500">{{ $p->jenis_kelamin }} &bull; {{ $p->agama ?: '-' }}</div>
                    </td>
                    <td class="py-2 px-2.5 font-mono text-[11px]">
                        <div class="font-semibold text-slate-800">NIP: {{ $p->nip_baru ?: '-' }}</div>
                        @if($p->nik)<div class="text-slate-500">NIK: {{ $p->nik }}</div>@endif
                        @if($p->no_karpeg)<div class="text-slate-500">Karpeg: {{ $p->no_karpeg }}</div>@endif
                    </td>
                    <td class="py-2 px-2.5">
                        <span class="inline-block bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded">{{ $p->gol_ruang ?: '-' }}</span>
                        <div class="text-slate-700 font-medium mt-0.5">{{ $p->pangkat ?: '-' }}</div>
                        <div class="text-slate-500 text-[11px]">TMT: {{ $p->tmt_golongan ? $p->tmt_golongan->format('d/m/Y') : ($p->tmt_golongan_raw ?: '-') }}</div>
                    </td>
                    <td class="py-2 px-2.5">
                        <div class="font-semibold text-slate-800">{{ $p->jabatan_nama ?: '-' }}</div>
                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[10px] font-semibold {{ $p->jabatan_jenis == 'Struktural' ? 'bg-indigo-100 text-indigo-800' : ($p->jabatan_jenis == 'Fungsional' ? 'bg-sky-100 text-sky-800' : 'bg-amber-100 text-amber-800') }}">
                            {{ $p->jabatan_jenis ?: 'Non Fungsional' }}
                        </span>
                        @if($p->eselon && $p->eselon !== '-')
                            <span class="text-[11px] text-slate-500">Eselon: {{ $p->eselon }}</span>
                        @endif
                    </td>
                    <td class="py-2 px-2.5 whitespace-nowrap">
                        <span class="font-semibold">{{ $p->mk_tahun }}</span> thn<br>
                        <span class="font-semibold">{{ $p->mk_bulan }}</span> bln
                    </td>
                    <td class="py-2 px-2.5">
                        <div class="font-semibold text-slate-800">{{ $p->pendidikan_tk ?: '-' }}</div>
                        <div class="text-slate-600">{{ $p->pendidikan_nama ?: '-' }}</div>
                        @if($p->pendidikan_lulus_tahun)<div class="text-slate-400 text-[11px]">Lulus: {{ $p->pendidikan_lulus_tahun }}</div>@endif
                    </td>
                    <td class="py-2 px-2.5 text-slate-700">{{ $p->penempatan ?: '-' }}</td>
                    <td class="py-2 px-2.5 font-mono text-[11px]">{{ $p->no_telp ?: '-' }}</td>
                    <td class="py-2 px-2.5 text-center whitespace-nowrap no-print">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('pegawai.edit', $p) }}" class="bg-amber-100 hover:bg-amber-200 text-amber-800 font-semibold px-2.5 py-1 rounded">Edit</a>
                            <form action="{{ route('pegawai.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus pegawai {{ addslashes($p->nama) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-rose-100 hover:bg-rose-200 text-rose-800 font-semibold px-2 py-1 rounded">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="py-6 text-center text-slate-500">Tidak ada data pegawai yang cocok dengan pencarian.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3 border-t border-slate-200 no-print">
        {{ $pegawais->links() }}
    </div>
</div>
@endsection
