@extends('layouts.app')

@section('title', 'Dashboard SIMPEG - RSUD Kota Baubau')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Ringkasan Data Kepegawaian BLUD RSUD Kota Baubau</h2>
        <p class="text-sm text-slate-500">Data terintegrasi dari 9 sheet ke dalam 1 database terpusat (cukup input/ubah 1 kali di Master Pegawai).</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('pegawai.create') }}" class="bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm">+ Tambah Pegawai Baru</a>
        <a href="{{ route('simpeg.export.excel', 'all') }}" class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm">Unduh Excel Lengkap (9 Sheet .xlsx)</a>
    </div>
</div>

<!-- Stat Cards -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    <a href="{{ route('pegawai.index') }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:border-emerald-500 transition">
        <p class="text-xs font-medium text-slate-500 uppercase">Total PNS (DBASE)</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalPegawai }}</p>
        <p class="text-xs text-emerald-700 mt-1">L: {{ $perGender['L'] ?? 0 }} &bull; P: {{ $perGender['P'] ?? 0 }}</p>
    </a>
    <a href="{{ route('simpeg.rekonsiliasi', 'struktural') }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:border-emerald-500 transition">
        <p class="text-xs font-medium text-slate-500 uppercase">Jabatan Struktural</p>
        <p class="text-2xl font-bold text-indigo-700 mt-1">{{ $totalStruktural }}</p>
        <p class="text-xs text-slate-500 mt-1">Eselon III & IV</p>
    </a>
    <a href="{{ route('simpeg.rekonsiliasi', 'fungsional') }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:border-emerald-500 transition">
        <p class="text-xs font-medium text-slate-500 uppercase">Jabatan Fungsional</p>
        <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $totalFungsional }}</p>
        <p class="text-xs text-slate-500 mt-1">Nakes & Medik</p>
    </a>
    <a href="{{ route('simpeg.rekonsiliasi', 'non-fungsional') }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:border-emerald-500 transition">
        <p class="text-xs font-medium text-slate-500 uppercase">Non-Fungsional</p>
        <p class="text-2xl font-bold text-amber-600 mt-1">{{ $totalNonFungsional }}</p>
        <p class="text-xs text-slate-500 mt-1">Pelaksana / Administrasi</p>
    </a>
    <a href="{{ route('simpeg.mutasi') }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:border-emerald-500 transition">
        <p class="text-xs font-medium text-slate-500 uppercase">Catatan Mutasi</p>
        <p class="text-2xl font-bold text-rose-600 mt-1">{{ $totalMutasi }}</p>
        <p class="text-xs text-slate-500 mt-1">Masuk, Keluar, Pensiun, Wafat</p>
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Distribusi Golongan -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4">
        <h3 class="font-bold text-sm text-slate-800 mb-3 border-b pb-2">Distribusi Pangkat / Gol. Ruang</h3>
        <div class="overflow-y-auto max-h-80">
            <table class="w-full text-xs">
                <thead>
                    <tr class="text-left text-slate-500 border-b">
                        <th class="py-1.5">Gol</th>
                        <th class="py-1.5">Pangkat</th>
                        <th class="py-1.5 text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($perGolongan as $g)
                    <tr class="hover:bg-slate-50">
                        <td class="py-1.5 font-semibold">
                            <a href="{{ route('pegawai.index', ['gol_ruang' => $g->gol_ruang]) }}" class="text-emerald-700 hover:underline">{{ $g->gol_ruang }}</a>
                        </td>
                        <td class="py-1.5 text-slate-600">{{ $g->pangkat }}</td>
                        <td class="py-1.5 text-right font-bold">{{ $g->total }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Distribusi Tingkat Pendidikan -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4">
        <h3 class="font-bold text-sm text-slate-800 mb-3 border-b pb-2">Distribusi Tingkat Pendidikan</h3>
        <table class="w-full text-xs">
            <thead>
                <tr class="text-left text-slate-500 border-b">
                    <th class="py-1.5">Tingkat Pendidikan</th>
                    <th class="py-1.5 text-right">Jumlah Pegawai</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($perPendidikan as $pd)
                <tr class="hover:bg-slate-50">
                    <td class="py-2 font-semibold">
                        <a href="{{ route('simpeg.pendidikan', ['tk' => $pd->pendidikan_tk]) }}" class="text-emerald-700 hover:underline">{{ $pd->pendidikan_tk }}</a>
                    </td>
                    <td class="py-2 text-right font-bold">{{ $pd->total }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Distribusi Unit / Ruangan Terbanyak -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4">
        <h3 class="font-bold text-sm text-slate-800 mb-3 border-b pb-2">12 Unit / Bagian Penempatan Terbesar</h3>
        <div class="overflow-y-auto max-h-80">
            <table class="w-full text-xs">
                <thead>
                    <tr class="text-left text-slate-500 border-b">
                        <th class="py-1.5">Bagian / Ruangan</th>
                        <th class="py-1.5 text-right">Pegawai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($perPenempatan as $u)
                    <tr class="hover:bg-slate-50">
                        <td class="py-1.5">
                            <a href="{{ route('pegawai.index', ['penempatan' => $u->penempatan]) }}" class="text-emerald-700 hover:underline">{{ $u->penempatan }}</a>
                        </td>
                        <td class="py-1.5 text-right font-bold">{{ $u->total }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
