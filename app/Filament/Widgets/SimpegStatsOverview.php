<?php

namespace App\Filament\Widgets;

use App\Models\KenaikanGajiBerkala;
use App\Models\KenaikanPangkat;
use App\Models\MutasiPegawai;
use App\Models\Pegawai;
use App\Models\SipPegawai;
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
        $sipCounts = SipPegawai::summaryCounts();
        $sipWarn = $sipCounts['peringatan'];
        $sipExpired = $sipCounts['kedaluwarsa'];
        $sipPerlu = $sipCounts['perlu_perhatian'];
        $sipMonths = SipPegawai::WARNING_MONTHS;

        $kpCounts = KenaikanPangkat::summaryCounts();
        $kpMonths = KenaikanPangkat::WARNING_MONTHS;
        $kgbCounts = KenaikanGajiBerkala::summaryCounts();
        $kgbMonths = KenaikanGajiBerkala::WARNING_MONTHS;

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
            Stat::make("Peringatan SIP (<= {$sipMonths} Bln)", $sipPerlu . ' SIP')
                ->description("Segera habis: {$sipWarn} • Kedaluwarsa: {$sipExpired}")
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($sipExpired > 0 ? 'danger' : ($sipWarn > 0 ? 'warning' : 'success'))
                ->url('/admin/sip-pegawais?activeTab=peringatan'),
            Stat::make("Naik Pangkat (<= {$kpMonths} Bln)", $kpCounts['perlu_perhatian'] . ' PNS')
                ->description("Segera: {$kpCounts['segera']} • Lewat jatuh tempo: {$kpCounts['lewat']}")
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color($kpCounts['lewat'] > 0 ? 'danger' : ($kpCounts['segera'] > 0 ? 'warning' : 'success'))
                ->url('/admin/kenaikan-pangkats?activeTab=segera'),
            Stat::make("KGB Jatuh Tempo (<= {$kgbMonths} Bln)", $kgbCounts['perlu_perhatian'] . ' PNS')
                ->description("Segera: {$kgbCounts['segera']} • Lewat jatuh tempo: {$kgbCounts['lewat']}")
                ->descriptionIcon('heroicon-m-banknotes')
                ->color($kgbCounts['lewat'] > 0 ? 'danger' : ($kgbCounts['segera'] > 0 ? 'warning' : 'success'))
                ->url('/admin/kenaikan-gaji-berkalas?activeTab=segera'),
            Stat::make('Total SDM & Mutasi', $total . ' Pegawai')
                ->description("Riwayat Mutasi Tercatat: {$mutasi}")
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
        ];
    }
}
