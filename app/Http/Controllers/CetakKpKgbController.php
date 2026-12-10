<?php

namespace App\Http\Controllers;

use App\Models\KenaikanGajiBerkala;
use App\Models\KenaikanPangkat;
use Illuminate\Http\Request;

class CetakKpKgbController extends Controller
{
    public function cetakKpSingle(KenaikanPangkat $kenaikanPangkat)
    {
        $kenaikanPangkat->load('pegawai');

        return view('simpeg.cetak_kp_single', [
            'kp' => $kenaikanPangkat,
            'p' => $kenaikanPangkat->pegawai,
        ]);
    }

    public function cetakKpDaftar(Request $request)
    {
        $tab = (string) $request->query('tab', 'semua');
        $query = KenaikanPangkat::with('pegawai')->orderBy('tmt_kp_berikutnya', 'asc');

        $labelTab = match ($tab) {
            'segera' => 'Segera Jatuh Tempo (<= ' . KenaikanPangkat::WARNING_MONTHS . ' Bulan)',
            'lewat' => 'Lewat Jatuh Tempo',
            'aman' => 'Terjadwal',
            'selesai' => 'SK Terbit',
            default => 'Semua Data',
        };

        if ($tab === 'segera') {
            $query->segera();
        } elseif ($tab === 'lewat') {
            $query->lewatJatuhTempo();
        } elseif ($tab === 'aman') {
            $query->aman();
        } elseif ($tab === 'selesai') {
            $query->selesai();
        }

        return view('simpeg.cetak_kp_daftar', [
            'rows' => $query->get(),
            'labelTab' => $labelTab,
        ]);
    }

    public function cetakKgbSingle(KenaikanGajiBerkala $kenaikanGajiBerkala)
    {
        $kenaikanGajiBerkala->load('pegawai');

        return view('simpeg.cetak_kgb_single', [
            'kgb' => $kenaikanGajiBerkala,
            'p' => $kenaikanGajiBerkala->pegawai,
        ]);
    }

    public function cetakKgbDaftar(Request $request)
    {
        $tab = (string) $request->query('tab', 'semua');
        $query = KenaikanGajiBerkala::with('pegawai')->orderBy('tmt_kgb_baru', 'asc');

        $labelTab = match ($tab) {
            'segera' => 'Segera Jatuh Tempo (<= ' . KenaikanGajiBerkala::WARNING_MONTHS . ' Bulan)',
            'lewat' => 'Lewat Jatuh Tempo',
            'aman' => 'Terjadwal',
            'selesai' => 'Diterbitkan',
            default => 'Semua Data',
        };

        if ($tab === 'segera') {
            $query->segera();
        } elseif ($tab === 'lewat') {
            $query->lewatJatuhTempo();
        } elseif ($tab === 'aman') {
            $query->aman();
        } elseif ($tab === 'selesai') {
            $query->selesai();
        }

        return view('simpeg.cetak_kgb_daftar', [
            'rows' => $query->get(),
            'labelTab' => $labelTab,
        ]);
    }
}
