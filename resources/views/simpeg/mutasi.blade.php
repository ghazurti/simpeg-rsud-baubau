@extends('layouts.app')

@section('title', 'Laporan Data Mutasi Pegawai - SIMPEG RSUD Kota Baubau')

@section('content')
<div class="text-center mb-4">
    <h2 class="text-base md:text-lg font-bold uppercase">LAPORAN DATA MUTASI PEGAWAI</h2>
    <p class="text-xs font-semibold text-slate-600">UNIT ORGANISASI BLUD RUMAH SAKIT UMUM DAERAH KOTA BAUBAU &bull; KEADAAN {{ strtoupper(now()->translatedFormat('d F Y')) }}</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Mutasi -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 no-print h-fit">
        <h3 class="font-bold text-sm text-emerald-800 border-b pb-2 mb-3">+ Catat Mutasi / Pensiun / Wafat</h3>
        <form method="POST" action="{{ route('simpeg.mutasi.store') }}" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Pilih dari Master Pegawai (Opsional)</label>
                <select name="pegawai_id" id="selectPegawai" onchange="fillFromPegawai(this)" class="w-full border border-slate-300 rounded-lg px-2.5 py-1.5">
                    <option value="">-- Ketik Manual atau Pilih Pegawai --</option>
                    @foreach($pegawais as $p)
                        <option value="{{ $p->id }}" data-nama="{{ $p->nama }}" data-nip="{{ $p->nip_baru }}" data-jk="{{ $p->jenis_kelamin }}">
                            {{ $p->nama }} ({{ $p->nip_baru }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Pegawai *</label>
                <input type="text" name="nama" id="mutasiNama" required class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">NIP</label>
                    <input type="text" name="nip" id="mutasiNip" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="mutasiJk" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                        <option value="L">L</option>
                        <option value="P">P</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Jenis Mutasi *</label>
                <select name="jenis_mutasi" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                    <option value="Masuk">Mutasi Masuk</option>
                    <option value="Keluar">Mutasi Keluar / Pindah</option>
                    <option value="Pensiun">Pensiun</option>
                    <option value="Meninggal">Meninggal Dunia</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Masuk Dari (Jika Mutasi Masuk)</label>
                <input type="text" name="masuk_dari" placeholder="Contoh: Puskesmas Sorawolio" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Keluar Ke (Jika Pindah)</label>
                <input type="text" name="keluar_ke" placeholder="Contoh: Dinas Kesehatan" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Keterangan Lengkap & Tanggal</label>
                <textarea name="keterangan" rows="2" placeholder="Contoh: Pensiun (Tanggal 31-12-2026)" class="w-full border border-slate-300 rounded-lg px-3 py-1.5"></textarea>
            </div>
            <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-semibold py-2 rounded-lg">Simpan Catatan Mutasi</button>
        </form>
    </div>

    <!-- Tabel Mutasi -->
    <div class="lg:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3 no-print">
            <div class="flex gap-1.5 text-xs">
                <a href="{{ route('simpeg.mutasi') }}" class="px-3 py-1.5 rounded-lg font-semibold {{ !request('jenis_mutasi') ? 'bg-emerald-700 text-white' : 'bg-white border border-slate-300' }}">Semua ({{ $mutasis->count() }})</a>
                @foreach(['Masuk', 'Keluar', 'Pensiun', 'Meninggal'] as $jm)
                <a href="{{ route('simpeg.mutasi', ['jenis_mutasi' => $jm]) }}" class="px-3 py-1.5 rounded-lg font-semibold {{ request('jenis_mutasi') == $jm ? 'bg-emerald-700 text-white' : 'bg-white border border-slate-300' }}">{{ $jm }}</a>
                @endforeach
            </div>
            <div class="flex gap-2">
                <a href="{{ route('simpeg.export.excel', 'mutasi') }}" class="bg-emerald-800 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">Unduh Excel Mutasi (.xlsx)</a>
                <a href="{{ route('simpeg.export.excel', 'all') }}" class="bg-slate-800 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">Unduh Excel 9 Sheet (.xlsx)</a>
                <button onclick="window.print()" class="bg-white border border-slate-300 text-xs font-semibold px-3 py-1.5 rounded-lg">Cetak</button>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-300 shadow-sm overflow-x-auto">
            <table class="w-full text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-100 text-slate-800 border-b border-slate-300 text-center font-bold">
                        <th rowspan="2" class="border border-slate-300 py-2 px-2">NO</th>
                        <th rowspan="2" class="border border-slate-300 py-2 px-2.5 text-left">NAMA</th>
                        <th rowspan="2" class="border border-slate-300 py-2 px-2.5">NIP</th>
                        <th rowspan="2" class="border border-slate-300 py-2 px-1.5">JK</th>
                        <th colspan="3" class="border border-slate-300 py-1 px-2">MUTASI</th>
                        <th rowspan="2" class="border border-slate-300 py-2 px-2.5 text-left">KETERANGAN</th>
                        <th rowspan="2" class="border border-slate-300 py-2 px-2 no-print">AKSI</th>
                    </tr>
                    <tr class="bg-slate-100 text-slate-700 border-b border-slate-300 text-center font-semibold">
                        <th class="border border-slate-300 py-1 px-2">MASUK DARI</th>
                        <th class="border border-slate-300 py-1 px-2">KELUAR KE</th>
                        <th class="border border-slate-300 py-1 px-2">MENINGGAL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($mutasis as $idx => $m)
                    <tr class="hover:bg-slate-50">
                        <td class="border border-slate-200 py-1.5 px-2 text-center">{{ $idx + 1 }}</td>
                        <td class="border border-slate-200 py-1.5 px-2.5 font-semibold text-slate-900">{{ $m->nama }}</td>
                        <td class="border border-slate-200 py-1.5 px-2.5 font-mono text-center">{{ $m->nip ?: '-' }}</td>
                        <td class="border border-slate-200 py-1.5 px-1.5 text-center">{{ $m->jenis_kelamin ?: '-' }}</td>
                        <td class="border border-slate-200 py-1.5 px-2 text-center">
                            @if($m->jenis_mutasi == 'Masuk')
                                <span class="text-emerald-700 font-semibold">{{ $m->masuk_dari ?: '√' }}</span>
                            @else - @endif
                        </td>
                        <td class="border border-slate-200 py-1.5 px-2 text-center">
                            @if(in_array($m->jenis_mutasi, ['Keluar', 'Pensiun']))
                                <span class="text-amber-700 font-semibold">{{ $m->keluar_ke ?: '√' }}</span>
                            @else - @endif
                        </td>
                        <td class="border border-slate-200 py-1.5 px-2 text-center">
                            @if($m->is_meninggal || $m->jenis_mutasi == 'Meninggal')
                                <span class="text-rose-700 font-bold">√</span>
                            @else - @endif
                        </td>
                        <td class="border border-slate-200 py-1.5 px-2.5">{{ $m->keterangan ?: $m->jenis_mutasi }}</td>
                        <td class="border border-slate-200 py-1.5 px-2 text-center no-print">
                            <form action="{{ route('simpeg.mutasi.destroy', $m) }}" method="POST" onsubmit="return confirm('Hapus catatan mutasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-semibold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function fillFromPegawai(sel) {
    const opt = sel.options[sel.selectedIndex];
    if (!opt || !opt.value) return;
    document.getElementById('mutasiNama').value = opt.getAttribute('data-nama') || '';
    document.getElementById('mutasiNip').value = opt.getAttribute('data-nip') || '';
    document.getElementById('mutasiJk').value = opt.getAttribute('data-jk') || 'L';
}
</script>
@endsection
