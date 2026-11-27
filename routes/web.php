<?php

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
