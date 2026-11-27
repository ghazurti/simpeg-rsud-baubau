<?php

namespace App\Filament\Widgets;

use App\Models\Pegawai;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class GolonganChart extends ChartWidget
{
    protected static ?string $heading = 'Distribusi Pegawai per Golongan / Ruang';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $rows = Pegawai::select('gol_ruang', 'kode_golongan', DB::raw('count(*) as total'))
            ->whereNotNull('gol_ruang')
            ->groupBy('gol_ruang', 'kode_golongan')
            ->orderByDesc('kode_golongan')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah PNS',
                    'data' => $rows->pluck('total')->toArray(),
                    'backgroundColor' => '#059669',
                    'borderColor' => '#047857',
                ],
            ],
            'labels' => $rows->pluck('gol_ruang')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
