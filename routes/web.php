<?php

use App\Http\Controllers\CetakKpKgbController;
use App\Http\Controllers\SimpegController;
use Illuminate\Support\Facades\Route;

// Semua tampilan utama dan cetak menggunakan Panel Filament (/admin)
Route::redirect('/', '/admin');
Route::redirect('/duk', '/admin/cetak-duk');
Route::redirect('/nominatif', '/admin/cetak-nominatif');
Route::redirect('/pendidikan', '/admin/cetak-pendidikan');
Route::get('/rekonsiliasi/{kategori?}', fn (?string $kategori = 'struktural') => redirect('/admin/cetak-rekonsiliasi?kategori=' . urlencode($kategori ?? 'struktural')));
Route::redirect('/pegawai', '/admin/pegawais');
Route::redirect('/mutasi', '/admin/mutasi-pegawais');

// Alias route login agar middleware auth diarahkan ke login Filament
Route::get('/login', fn () => redirect('/admin/login'))->name('login');

// Route unduh Excel hanya untuk user yang sudah login
Route::get('/export-excel/{jenis?}', [SimpegController::class, 'exportExcel'])
    ->middleware('auth')
    ->name('simpeg.export.excel');

// Route cetak resmi hitam putih Kenaikan Pangkat & KGB (hanya user login)
Route::middleware('auth')->group(function () {
    Route::get('/cetak/kp/daftar', [CetakKpKgbController::class, 'cetakKpDaftar'])->name('simpeg.cetak.kp.daftar');
    Route::get('/cetak/kp/{kenaikanPangkat}', [CetakKpKgbController::class, 'cetakKpSingle'])->name('simpeg.cetak.kp.single');
    Route::get('/cetak/kgb/daftar', [CetakKpKgbController::class, 'cetakKgbDaftar'])->name('simpeg.cetak.kgb.daftar');
    Route::get('/cetak/kgb/{kenaikanGajiBerkala}', [CetakKpKgbController::class, 'cetakKgbSingle'])->name('simpeg.cetak.kgb.single');
});

// Endpoint Read-Only ber-token untuk sinkronisasi master pegawai ke SI-DIKLAT RSUD
Route::get('/api/diklat-sync/pegawais', function (\Illuminate\Http\Request $request) {
    $expected = (string) env('DIKLAT_SYNC_TOKEN', '');
    if (strlen($expected) < 16) {
        return response()->json(['error' => 'DIKLAT_SYNC_TOKEN belum dikonfigurasi di .env SIMPEG'], 503);
    }
    $provided = (string) ($request->bearerToken() ?: $request->header('X-Sync-Token', ''));
    if ($provided === '' || ! hash_equals($expected, $provided)) {
        return response()->json(['error' => 'Token sinkronisasi tidak valid'], 401);
    }

    $rows = \Illuminate\Support\Facades\DB::table('pegawais')
        ->select(['id', 'nip_baru', 'nip_lama', 'nama', 'penempatan', 'jabatan_nama', 'jabatan_jenis', 'status_kepegawaian', 'status_aktif'])
        ->where(function ($q) {
            $q->whereIn('status_kepegawaian', [
                'PNS',
                'CPNS',
                'PPPK',
                'PPPK Penuh Waktu',
                'PPPK Full Waktu',
                'PPPK Paruh Waktu',
            ])->orWhere('status_kepegawaian', 'like', 'PPPK%');
        })
        ->orderBy('nama')
        ->get()
        ->map(function ($p) {
            $nip = trim((string) ($p->nip_baru ?: $p->nip_lama ?: ('SIMPEG-' . $p->id)));
            $jab = trim((string) ($p->jabatan_nama ?? ''));
            $stPeg = trim((string) ($p->status_kepegawaian ?? 'PNS'));
            $jabDisplay = $jab !== '' ? ($jab . ' · ' . $stPeg) : $stPeg;
            $jabLower = strtolower($jab);
            $isKlinis = str_contains($jabLower, 'dokter')
                || str_contains($jabLower, 'perawat')
                || str_contains($jabLower, 'bidan')
                || str_contains($jabLower, 'apoteker')
                || str_contains($jabLower, 'farmasi')
                || str_contains($jabLower, 'gizi')
                || str_contains($jabLower, 'analis')
                || str_contains($jabLower, 'radiograf')
                || str_contains($jabLower, 'fisioter')
                || str_contains($jabLower, 'sanitarian')
                || str_contains($jabLower, 'rekam medis')
                || str_contains($jabLower, 'elektromed');

            return [
                'nip_nrp' => $nip,
                'nama' => trim((string) $p->nama),
                'unit' => trim((string) ($p->penempatan ?: 'Umum')),
                'profesi' => $isKlinis ? 'Klinis' : 'Non-Klinis',
                'jabatan' => $jabDisplay,
                'status_kepegawaian' => $stPeg,
                'aktif' => strtolower(trim((string) ($p->status_aktif ?? 'Aktif'))) === 'aktif',
            ];
        })
        ->values();

    return response()->json([
        'source' => 'simpeg-rsud-baubau',
        'count' => $rows->count(),
        'employees' => $rows,
    ]);
});
