@extends('layouts.app')

@section('title', ($pegawai->exists ? 'Edit Pegawai' : 'Tambah Pegawai') . ' - SIMPEG RSUD Kota Baubau')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-bold text-slate-800">{{ $pegawai->exists ? 'Edit Data Pegawai: ' . $pegawai->nama : 'Tambah Data Pegawai Baru' }}</h2>
            <p class="text-xs text-slate-500">Data yang disimpan otomatis masuk ke DUK, Nominatif, Pendidikan, dan Rekonsiliasi.</p>
        </div>
        <a href="{{ route('pegawai.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali ke Daftar</a>
    </div>

    <form method="POST" action="{{ $pegawai->exists ? route('pegawai.update', $pegawai) : route('pegawai.store') }}" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-6 text-xs">
        @csrf
        @if($pegawai->exists)
            @method('PUT')
        @endif

        <!-- Identitas Utama -->
        <div>
            <h3 class="font-bold text-sm text-emerald-800 border-b pb-1.5 mb-3">1. Identitas Pegawai</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">No. Urut DBASE</label>
                    <input type="number" name="no_urut_dbase" value="{{ old('no_urut_dbase', $pegawai->no_urut_dbase) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap (Beserta Gelar) *</label>
                    <input type="text" name="nama" required value="{{ old('nama', $pegawai->nama) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                        <option value="L" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) == 'L' ? 'selected' : '' }}>L (Laki-laki)</option>
                        <option value="P" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) == 'P' ? 'selected' : '' }}>P (Perempuan)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">NIP Baru</label>
                    <input type="text" name="nip_baru" value="{{ old('nip_baru', $pegawai->nip_baru) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">NIP Lama</label>
                    <input type="text" name="nip_lama" value="{{ old('nip_lama', $pegawai->nip_lama) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">NIK Kependudukan</label>
                    <input type="text" name="nik" value="{{ old('nik', $pegawai->nik) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">NPWP</label>
                    <input type="text" name="npwp" value="{{ old('npwp', $pegawai->npwp) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $pegawai->tempat_lahir) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($pegawai->tanggal_lahir)->format('Y-m-d')) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Agama</label>
                    <input type="text" name="agama" value="{{ old('agama', $pegawai->agama) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">No. Telp / HP</label>
                    <input type="text" name="no_telp" value="{{ old('no_telp', $pegawai->no_telp) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
            </div>
        </div>

        <!-- Kepangkatan & Jabatan -->
        <div>
            <h3 class="font-bold text-sm text-emerald-800 border-b pb-1.5 mb-3">2. Kepangkatan, Masa Kerja & Jabatan</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Gol. Ruang</label>
                    <select name="gol_ruang" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                        <option value="">-- Pilih Golongan --</option>
                        @foreach($golongans as $g)
                            <option value="{{ $g->gol_ruang }}" {{ old('gol_ruang', $pegawai->gol_ruang) == $g->gol_ruang ? 'selected' : '' }}>{{ $g->gol_ruang }} - {{ $g->pangkat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">TMT Golongan</label>
                    <input type="date" name="tmt_golongan" value="{{ old('tmt_golongan', optional($pegawai->tmt_golongan)->format('Y-m-d')) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Masa Kerja (Tahun)</label>
                    <input type="number" name="mk_tahun" value="{{ old('mk_tahun', $pegawai->mk_tahun ?? 0) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Masa Kerja (Bulan)</label>
                    <input type="number" name="mk_bulan" value="{{ old('mk_bulan', $pegawai->mk_bulan ?? 0) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Nama Jabatan</label>
                    <input type="text" name="jabatan_nama" value="{{ old('jabatan_nama', $pegawai->jabatan_nama) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Jenis Jabatan (Rekonsiliasi)</label>
                    <select name="jabatan_jenis" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                        <option value="Fungsional" {{ old('jabatan_jenis', $pegawai->jabatan_jenis) == 'Fungsional' ? 'selected' : '' }}>Fungsional</option>
                        <option value="Struktural" {{ old('jabatan_jenis', $pegawai->jabatan_jenis) == 'Struktural' ? 'selected' : '' }}>Struktural</option>
                        <option value="Non Fungsional" {{ old('jabatan_jenis', $pegawai->jabatan_jenis) == 'Non Fungsional' ? 'selected' : '' }}>Non Fungsional</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Penempatan / Bagian / Poli</label>
                    <input type="text" name="penempatan" value="{{ old('penempatan', $pegawai->penempatan) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Eselon (Jika Struktural)</label>
                    <input type="text" name="eselon" placeholder="Contoh: III/a, III/b, IV/a" value="{{ old('eselon', $pegawai->eselon) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kode Eselon</label>
                    <input type="text" name="kode_eselon" placeholder="Contoh: 31, 32, 41" value="{{ old('kode_eselon', $pegawai->kode_eselon) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">TMT CPNS</label>
                    <input type="date" name="tmt_cpns" value="{{ old('tmt_cpns', optional($pegawai->tmt_cpns)->format('Y-m-d')) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">TMT PNS</label>
                    <input type="date" name="tmt_pns" value="{{ old('tmt_pns', optional($pegawai->tmt_pns)->format('Y-m-d')) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
            </div>
        </div>

        <!-- Pendidikan, Latihan & Kartu -->
        <div>
            <h3 class="font-bold text-sm text-emerald-800 border-b pb-1.5 mb-3">3. Pendidikan, Diklat & Nomor Kartu</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tingkat Pendidikan</label>
                    <input type="text" name="pendidikan_tk" placeholder="S-2, S-1, D-IV, D-III, SLTA" value="{{ old('pendidikan_tk', $pegawai->pendidikan_tk) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div class="md:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Jurusan / Nama Pendidikan</label>
                    <input type="text" name="pendidikan_nama" value="{{ old('pendidikan_nama', $pegawai->pendidikan_nama) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tahun Lulus</label>
                    <input type="text" name="pendidikan_lulus_tahun" value="{{ old('pendidikan_lulus_tahun', $pegawai->pendidikan_lulus_tahun) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">No. Karpeg</label>
                    <input type="text" name="no_karpeg" value="{{ old('no_karpeg', $pegawai->no_karpeg) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">No. Karsu / Karsi</label>
                    <input type="text" name="no_karsu_karsi" value="{{ old('no_karsu_karsi', $pegawai->no_karsu_karsi) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Sumpah PNS</label>
                    <input type="text" name="sumpah_pns" value="{{ old('sumpah_pns', $pegawai->sumpah_pns) }}" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Status Aktif</label>
                    <select name="status_aktif" class="w-full border border-slate-300 rounded-lg px-3 py-1.5">
                        <option value="Aktif" {{ old('status_aktif', $pegawai->status_aktif) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Pindah" {{ old('status_aktif', $pegawai->status_aktif) == 'Pindah' ? 'selected' : '' }}>Pindah / Keluar</option>
                        <option value="Pensiun" {{ old('status_aktif', $pegawai->status_aktif) == 'Pensiun' ? 'selected' : '' }}>Pensiun</option>
                        <option value="Meninggal" {{ old('status_aktif', $pegawai->status_aktif) == 'Meninggal' ? 'selected' : '' }}>Meninggal</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t">
            <a href="{{ route('pegawai.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 font-semibold">Batal</a>
            <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold shadow-sm">Simpan Data Pegawai</button>
        </div>
    </form>
</div>
@endsection
