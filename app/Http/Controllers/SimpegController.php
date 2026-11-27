<?php

namespace App\Http\Controllers;

use App\Models\MasterGolongan;
use App\Models\MasterJabatanStruktural;
use App\Models\MutasiPegawai;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SimpegController extends Controller
{
    public function dashboard()
    {
        $totalPegawai = Pegawai::count();
        $totalStruktural = Pegawai::where('jabatan_jenis', 'Struktural')->count();
        $totalFungsional = Pegawai::where('jabatan_jenis', 'Fungsional')->count();
        $totalNonFungsional = Pegawai::whereNotIn('jabatan_jenis', ['Struktural', 'Fungsional'])->orWhereNull('jabatan_jenis')->count();
        $totalMutasi = MutasiPegawai::count();

        $perGolongan = Pegawai::select('gol_ruang', 'pangkat', 'kode_golongan', DB::raw('count(*) as total'))
            ->whereNotNull('gol_ruang')
            ->groupBy('gol_ruang', 'pangkat', 'kode_golongan')
            ->orderByDesc('kode_golongan')
            ->get();

        $perPendidikan = Pegawai::select('pendidikan_tk', DB::raw('count(*) as total'))
            ->whereNotNull('pendidikan_tk')
            ->groupBy('pendidikan_tk')
            ->orderByDesc('total')
            ->get();

        $perGender = Pegawai::select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')
            ->pluck('total', 'jenis_kelamin');

        $perPenempatan = Pegawai::select('penempatan', DB::raw('count(*) as total'))
            ->whereNotNull('penempatan')
            ->groupBy('penempatan')
            ->orderByDesc('total')
            ->limit(12)
            ->get();

        return view('simpeg.dashboard', compact(
            'totalPegawai',
            'totalStruktural',
            'totalFungsional',
            'totalNonFungsional',
            'totalMutasi',
            'perGolongan',
            'perPendidikan',
            'perGender',
            'perPenempatan'
        ));
    }

    public function index(Request $request)
    {
        $query = Pegawai::query();

        if ($search = trim((string) $request->get('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip_baru', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('jabatan_nama', 'like', "%{$search}%")
                  ->orWhere('penempatan', 'like', "%{$search}%")
                  ->orWhere('pendidikan_nama', 'like', "%{$search}%");
            });
        }

        if ($gol = $request->get('gol_ruang')) {
            $query->where('gol_ruang', $gol);
        }

        if ($jenis = $request->get('jabatan_jenis')) {
            if ($jenis === 'Non Fungsional') {
                $query->where(function ($q) {
                    $q->whereNotIn('jabatan_jenis', ['Struktural', 'Fungsional'])
                      ->orWhereNull('jabatan_jenis');
                });
            } else {
                $query->where('jabatan_jenis', $jenis);
            }
        }

        if ($tk = $request->get('pendidikan_tk')) {
            $query->where('pendidikan_tk', $tk);
        }

        if ($unit = $request->get('penempatan')) {
            $query->where('penempatan', $unit);
        }

        $pegawais = $query->orderBy('no_urut_dbase')->orderBy('id')->paginate(50)->withQueryString();
        $golongans = MasterGolongan::orderByDesc('kode')->get();
        $tingkatPendidikans = Pegawai::whereNotNull('pendidikan_tk')->distinct()->orderBy('pendidikan_tk')->pluck('pendidikan_tk');
        $penempatans = Pegawai::whereNotNull('penempatan')->distinct()->orderBy('penempatan')->pluck('penempatan');

        return view('simpeg.pegawai_index', compact('pegawais', 'golongans', 'tingkatPendidikans', 'penempatans'));
    }

    public function create()
    {
        $golongans = MasterGolongan::orderByDesc('kode')->get();
        $pegawai = new Pegawai(['status_kepegawaian' => 'PNS', 'status_aktif' => 'Aktif', 'sumpah_pns' => 'Sudah']);
        return view('simpeg.pegawai_form', compact('pegawai', 'golongans'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePegawai($request);
        $gol = MasterGolongan::where('gol_ruang', $data['gol_ruang'] ?? '')->first();
        if ($gol) {
            $data['kode_golongan'] = $gol->kode;
            if (empty($data['pangkat'])) {
                $data['pangkat'] = $gol->pangkat;
            }
        }
        if (empty($data['no_urut_dbase'])) {
            $data['no_urut_dbase'] = (int) Pegawai::max('no_urut_dbase') + 1;
        }
        $data['pendidikan_lengkap'] = trim(($data['pendidikan_tk'] ?? '') . ' ' . ($data['pendidikan_nama'] ?? ''));

        Pegawai::create($data);
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function show(Pegawai $pegawai)
    {
        return view('simpeg.pegawai_show', compact('pegawai'));
    }

    public function edit(Pegawai $pegawai)
    {
        $golongans = MasterGolongan::orderByDesc('kode')->get();
        return view('simpeg.pegawai_form', compact('pegawai', 'golongans'));
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $data = $this->validatePegawai($request);
        $gol = MasterGolongan::where('gol_ruang', $data['gol_ruang'] ?? '')->first();
        if ($gol) {
            $data['kode_golongan'] = $gol->kode;
            if (empty($data['pangkat'])) {
                $data['pangkat'] = $gol->pangkat;
            }
        }
        $data['pendidikan_lengkap'] = trim(($data['pendidikan_tk'] ?? '') . ' ' . ($data['pendidikan_nama'] ?? ''));

        $pegawai->update($data);
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai ' . $pegawai->nama . ' berhasil diperbarui.');
    }

    public function destroy(Pegawai $pegawai)
    {
        $nama = $pegawai->nama;
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai ' . $nama . ' berhasil dihapus.');
    }

    public function duk(Request $request)
    {
        // DUK otomatis diurutkan berdasarkan Golongan tertinggi, Masa Kerja Tahun & Bulan, atau Nomor Urut DUK
        $sort = $request->get('sort', 'duk_otomatis');
        $query = Pegawai::where('status_aktif', 'Aktif');

        if ($search = trim((string) $request->get('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")->orWhere('nip_baru', 'like', "%{$search}%");
            });
        }

        if ($sort === 'no_urut_excel') {
            $query->orderBy('no_urut_dbase');
        } else {
            $query->orderByDesc('kode_golongan')
                  ->orderBy('tmt_golongan')
                  ->orderByDesc('mk_tahun')
                  ->orderByDesc('mk_bulan')
                  ->orderBy('tahun_lahir');
        }

        $pegawais = $query->get();
        return view('simpeg.duk', compact('pegawais', 'sort'));
    }

    public function nominatif(Request $request)
    {
        $query = Pegawai::orderBy('no_urut_dbase');
        if ($search = trim((string) $request->get('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip_baru', 'like', "%{$search}%")
                  ->orWhere('penempatan', 'like', "%{$search}%");
            });
        }
        $pegawais = $query->get();
        return view('simpeg.nominatif', compact('pegawais'));
    }

    public function pendidikan(Request $request)
    {
        $tkFilter = $request->get('tk');
        $jurusanFilter = $request->get('jurusan');

        $query = Pegawai::orderBy('pendidikan_tk')
            ->orderBy('pendidikan_nama')
            ->orderByDesc('kode_golongan')
            ->orderBy('no_urut_dbase');

        if ($tkFilter) {
            $query->where('pendidikan_tk', $tkFilter);
        }
        if ($jurusanFilter) {
            $query->where('pendidikan_nama', $jurusanFilter);
        }

        $grouped = $query->get()->groupBy(function ($item) {
            return $item->pendidikan_nama ?: 'Lainnya';
        });

        $rekapTingkat = Pegawai::select('pendidikan_tk', DB::raw('count(*) as total'))
            ->groupBy('pendidikan_tk')
            ->orderByDesc('total')
            ->get();

        $rekapJurusan = Pegawai::select('pendidikan_tk', 'pendidikan_nama', DB::raw('count(*) as total'))
            ->groupBy('pendidikan_tk', 'pendidikan_nama')
            ->orderBy('pendidikan_tk')
            ->orderByDesc('total')
            ->get();

        return view('simpeg.pendidikan', compact('grouped', 'rekapTingkat', 'rekapJurusan', 'tkFilter', 'jurusanFilter'));
    }

    public function rekonsiliasi(Request $request, string $kategori = 'struktural')
    {
        $kategori = strtolower($kategori);
        $query = Pegawai::query();

        if ($kategori === 'struktural') {
            $judul = 'DATA PNS YANG MEMANGKU JABATAN STRUKTURAL UNTUK REKONSILIASI';
            $query->where('jabatan_jenis', 'Struktural')->orderBy('no_urut_dbase');
        } elseif ($kategori === 'fungsional') {
            $judul = 'DATA PNS YANG MEMANGKU JABATAN FUNGSIONAL UNTUK REKONSILIASI';
            $query->where('jabatan_jenis', 'Fungsional')->orderBy('no_urut_dbase');
        } else {
            $kategori = 'non-fungsional';
            $judul = 'DATA PEGAWAI NON FUNGSIONAL UNTUK REKONSILIASI';
            $query->where(function ($q) {
                $q->whereNotIn('jabatan_jenis', ['Struktural', 'Fungsional'])
                  ->orWhereNull('jabatan_jenis');
            })->orderBy('no_urut_dbase');
        }

        $pegawais = $query->get();
        return view('simpeg.rekonsiliasi', compact('pegawais', 'kategori', 'judul'));
    }

    public function mutasi(Request $request)
    {
        $query = MutasiPegawai::orderBy('no_urut')->orderByDesc('id');
        if ($jenis = $request->get('jenis_mutasi')) {
            $query->where('jenis_mutasi', $jenis);
        }
        $mutasis = $query->get();
        $pegawais = Pegawai::orderBy('nama')->get(['id', 'nama', 'nip_baru', 'jenis_kelamin']);
        return view('simpeg.mutasi', compact('mutasis', 'pegawais'));
    }

    public function storeMutasi(Request $request)
    {
        $data = $request->validate([
            'pegawai_id' => 'nullable|exists:pegawais,id',
            'nama' => 'required|string|max:150',
            'nip' => 'nullable|string|max:40',
            'jenis_kelamin' => 'nullable|string|max:10',
            'jenis_mutasi' => 'required|string|max:40',
            'masuk_dari' => 'nullable|string|max:150',
            'keluar_ke' => 'nullable|string|max:150',
            'tanggal_mutasi' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        $data['no_urut'] = (int) MutasiPegawai::max('no_urut') + 1;
        $data['is_meninggal'] = ($data['jenis_mutasi'] === 'Meninggal');

        $mutasi = MutasiPegawai::create($data);

        if ($mutasi->pegawai_id && in_array($mutasi->jenis_mutasi, ['Keluar', 'Pensiun', 'Meninggal'])) {
            Pegawai::where('id', $mutasi->pegawai_id)->update([
                'status_aktif' => $mutasi->jenis_mutasi === 'Keluar' ? 'Pindah' : $mutasi->jenis_mutasi,
                'catatan_mutasi' => $mutasi->keterangan,
            ]);
        }

        return redirect()->route('simpeg.mutasi')->with('success', 'Data mutasi pegawai berhasil dicatat.');
    }

    public function destroyMutasi(MutasiPegawai $mutasi)
    {
        $mutasi->delete();
        return redirect()->route('simpeg.mutasi')->with('success', 'Data mutasi berhasil dihapus.');
    }

    public function exportExcel(Request $request, string $jenis = 'all')
    {
        $allowed = ['all', 'dbase', 'duk', 'nominatif', 'pendidikan', 'struktural', 'fungsional', 'non-fungsional', 'mutasi'];
        $jenis = strtolower($jenis);
        if (!in_array($jenis, $allowed, true)) {
            $jenis = 'all';
        }

        $dbPath = database_path('database.sqlite');
        $tplPath = storage_path('app/template_simpeg.xlsx');
        $scriptPath = storage_path('app/export_excel.py');

        $label = $jenis === 'all' ? 'LENGKAP_9_SHEET' : strtoupper($jenis);
        $downloadName = 'DATA_PEGAWAI_RSUD_BAUBAU_' . $label . '_' . date('Ymd_His') . '.xlsx';
        $outPath = storage_path('app/export_' . $jenis . '_' . uniqid() . '.xlsx');

        $pythonBin = '/Users/ghazur_it/OpenBot/Agents/agent-82d4b05d-fae3-4d39-88ae-b2b3f65fe010/.venv-pdf/bin/python';
        if (!file_exists($pythonBin)) {
            $pythonBin = 'python3';
        }

        $cmd = sprintf(
            '%s %s %s %s %s %s 2>&1',
            escapeshellarg($pythonBin),
            escapeshellarg($scriptPath),
            escapeshellarg($dbPath),
            escapeshellarg($tplPath),
            escapeshellarg($outPath),
            escapeshellarg($jenis)
        );

        exec($cmd, $output, $exitCode);

        if ($exitCode !== 0 || !file_exists($outPath)) {
            abort(500, 'Gagal membuat file Excel: ' . implode("\n", $output));
        }

        return response()->download($outPath, $downloadName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    private function validatePegawai(Request $request): array
    {
        $data = $request->validate([
            'no_urut_dbase' => 'nullable|integer',
            'nip_baru' => 'nullable|string|max:35',
            'nip_lama' => 'nullable|string|max:35',
            'nik' => 'nullable|string|max:30',
            'nama' => 'required|string|max:150',
            'agama' => 'nullable|string|max:30',
            'npwp' => 'nullable|string|max:40',
            'gol_ruang' => 'nullable|string|max:10',
            'pangkat' => 'nullable|string|max:80',
            'tmt_golongan' => 'nullable|date',
            'eselon' => 'nullable|string|max:20',
            'kode_eselon' => 'nullable|string|max:20',
            'tmt_jabatan' => 'nullable|date',
            'mk_tahun' => 'nullable|integer|min:0',
            'mk_bulan' => 'nullable|integer|min:0|max:11',
            'latihan_nama' => 'nullable|string|max:150',
            'latihan_tahun' => 'nullable|string|max:20',
            'latihan_jam' => 'nullable|string|max:20',
            'pendidikan_nama' => 'nullable|string|max:150',
            'pendidikan_lulus_tahun' => 'nullable|string|max:20',
            'pendidikan_tk' => 'nullable|string|max:30',
            'jenis_kelamin' => 'nullable|string|max:5',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'tahun_lahir' => 'nullable|integer',
            'catatan_mutasi' => 'nullable|string|max:255',
            'no_karpeg' => 'nullable|string|max:50',
            'no_karsu_karsi' => 'nullable|string|max:50',
            'sumpah_pns' => 'nullable|string|max:30',
            'no_telp' => 'nullable|string|max:40',
            'jabatan_nama' => 'nullable|string|max:150',
            'jabatan_jenis' => 'nullable|string|max:40',
            'tmt_cpns' => 'nullable|date',
            'tmt_pns' => 'nullable|date',
            'penempatan' => 'nullable|string|max:150',
            'status_kepegawaian' => 'nullable|string|max:30',
            'status_aktif' => 'nullable|string|max:30',
        ]);

        if (!empty($data['tanggal_lahir'])) {
            $data['tahun_lahir'] = (int) substr($data['tanggal_lahir'], 0, 4);
            $data['tanggal_lahir_raw'] = date('d/m/Y', strtotime($data['tanggal_lahir']));
        }
        if (!empty($data['tmt_golongan'])) {
            $data['tmt_golongan_raw'] = date('d/m/Y', strtotime($data['tmt_golongan']));
        }
        if (!empty($data['tmt_cpns'])) {
            $data['tmt_cpns_raw'] = date('dmY', strtotime($data['tmt_cpns']));
        }
        if (!empty($data['tmt_pns'])) {
            $data['tmt_pns_raw'] = date('dmY', strtotime($data['tmt_pns']));
        }
        $data['mk_tahun'] = (int) ($data['mk_tahun'] ?? 0);
        $data['mk_bulan'] = (int) ($data['mk_bulan'] ?? 0);

        return $data;
    }
}
