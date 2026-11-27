<?php

namespace App\Filament\Widgets;

use App\Models\MutasiPegawai;
use App\Models\Pegawai;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SimpegStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $pns = Pegawai::where('status_kepegawaian', 'PNS')->count();
        $l = Pegawai::where('status_kepegawaian', 'PNS')->where('jenis_kelamin', 'L')->count();
        $p = Pegawai::where('status_kepegawaian', 'PNS')->where('jenis_kelamin', 'P')->count();
        $pppkPw = Pegawai::where('status_kepegawaian', 'PPPK Paruh Waktu')->count();
        $kontrak = Pegawai::where('status_kepegawaian', 'Kontrak')->count();
        $total = $pns + $pppkPw + $kontrak;
        $mutasi = MutasiPegawai::count();

        return [
            Stat::make('Pegawai PNS (DBASE)', $pns . ' Pegawai')
                ->description("Laki-laki: {$l} • Perempuan: {$p}")
                ->descriptionIcon('heroicon-m-identification')
                ->color('success'),
            Stat::make('PPPK Paruh Waktu', $pppkPw . ' Pegawai')
                ->description('Tenaga PPPK Paruh Waktu RSUD')
                ->descriptionIcon('heroicon-m-clock')
                ->color('info'),
            Stat::make('Tenaga Kontrak', $kontrak . ' Pegawai')
                ->description('SK Direktur (Nakes & Non-Nakes)')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('warning'),
            Stat::make('Total SDM & Mutasi', $total . ' Pegawai')
                ->description("Riwayat Mutasi Tercatat: {$mutasi}")
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
        ];
    }
}
