<?php

namespace App\Filament\Widgets;

use App\Models\Pegawai;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PendidikanChart extends ChartWidget
{
    protected static ?string $heading = 'Distribusi Pegawai per Tingkat Pendidikan';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $rows = Pegawai::select('pendidikan_tk', DB::raw('count(*) as total'))
            ->whereNotNull('pendidikan_tk')
            ->groupBy('pendidikan_tk')
            ->orderByDesc('total')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Pegawai',
                    'data' => $rows->pluck('total')->toArray(),
                    'backgroundColor' => ['#059669', '#0284c7', '#4f46e5', '#d97706', '#e11d48', '#64748b'],
                ],
            ],
            'labels' => $rows->pluck('pendidikan_tk')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
