<?php

namespace App\Filament\Resources\KenaikanGajiBerkalaResource\Pages;

use App\Filament\Resources\KenaikanGajiBerkalaResource;
use App\Models\KenaikanGajiBerkala;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListKenaikanGajiBerkalas extends ListRecords
{
    protected static string $resource = KenaikanGajiBerkalaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('+ Tambah Data KGB'),
            Actions\Action::make('sinkron_pns')
                ->label('Sinkron Jadwal PNS')
                ->icon('heroicon-o-arrow-path')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Sinkronisasi Jadwal KGB')
                ->modalDescription('Sistem akan membentuk jadwal KGB (+2 tahun per siklus) bagi seluruh PNS aktif yang belum memiliki jadwal KGB berjalan.')
                ->action(function () {
                    $res = KenaikanGajiBerkala::generateFromMasterPns();
                    Notification::make()
                        ->title('Sinkronisasi KGB Selesai')
                        ->body("{$res['created']} jadwal baru dibuat, {$res['skipped']} pegawai sudah memiliki jadwal aktif.")
                        ->success()
                        ->send();
                }),
            Actions\Action::make('cetak_daftar_kgb')
                ->label('Cetak Daftar KGB')
                ->icon('heroicon-o-printer')
                ->color('info')
                ->url(fn (): string => route('simpeg.cetak.kgb.daftar', [
                    'tab' => $this->activeTab ?: 'semua',
                ]))
                ->openUrlInNewTab(),
        ];
    }

    public function getTabs(): array
    {
        $c = KenaikanGajiBerkala::summaryCounts();
        $m = KenaikanGajiBerkala::WARNING_MONTHS;

        return [
            'semua' => Tab::make('Semua')
                ->badge($c['total']),
            'segera' => Tab::make("Segera (<= {$m} Bln)")
                ->badge($c['segera'])
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->segera()),
            'lewat' => Tab::make('Lewat Jatuh Tempo')
                ->badge($c['lewat'])
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query->lewatJatuhTempo()),
            'aman' => Tab::make('Terjadwal')
                ->badge($c['aman'])
                ->badgeColor('info')
                ->modifyQueryUsing(fn (Builder $query) => $query->aman()),
            'selesai' => Tab::make('Diterbitkan')
                ->badge($c['selesai'])
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query) => $query->selesai()),
        ];
    }
}
