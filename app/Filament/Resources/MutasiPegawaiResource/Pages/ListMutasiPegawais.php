<?php

namespace App\Filament\Resources\MutasiPegawaiResource\Pages;

use App\Filament\Resources\MutasiPegawaiResource;
use App\Models\MutasiPegawai;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListMutasiPegawais extends ListRecords
{
    protected static string $resource = MutasiPegawaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('+ Catat Mutasi Baru'),
            Actions\Action::make('unduh_mutasi_excel')
                ->label('Unduh Excel Mutasi (.xlsx)')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->url('/export-excel/mutasi')
                ->openUrlInNewTab(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua Mutasi')->badge(MutasiPegawai::count()),
            'masuk' => Tab::make('Mutasi Masuk')
                ->badge(MutasiPegawai::where('jenis_mutasi', 'Masuk')->count())
                ->modifyQueryUsing(fn (Builder $q) => $q->where('jenis_mutasi', 'Masuk')),
            'keluar' => Tab::make('Pindah / Keluar')
                ->badge(MutasiPegawai::where('jenis_mutasi', 'Keluar')->count())
                ->modifyQueryUsing(fn (Builder $q) => $q->where('jenis_mutasi', 'Keluar')),
            'pensiun' => Tab::make('Pensiun')
                ->badge(MutasiPegawai::where('jenis_mutasi', 'Pensiun')->count())
                ->modifyQueryUsing(fn (Builder $q) => $q->where('jenis_mutasi', 'Pensiun')),
            'meninggal' => Tab::make('Meninggal Dunia')
                ->badge(MutasiPegawai::where('jenis_mutasi', 'Meninggal')->count())
                ->modifyQueryUsing(fn (Builder $q) => $q->where('jenis_mutasi', 'Meninggal')),
        ];
    }
}
