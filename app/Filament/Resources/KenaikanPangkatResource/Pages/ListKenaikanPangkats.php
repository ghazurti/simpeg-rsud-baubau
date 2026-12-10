<?php

namespace App\Filament\Resources\KenaikanPangkatResource\Pages;

use App\Filament\Resources\KenaikanPangkatResource;
use App\Models\KenaikanPangkat;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListKenaikanPangkats extends ListRecords
{
    protected static string $resource = KenaikanPangkatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('+ Tambah Usulan KP'),
            Actions\Action::make('sinkron_pns')
                ->label('Sinkron Jadwal PNS')
                ->icon('heroicon-o-arrow-path')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Sinkronisasi Jadwal Kenaikan Pangkat')
                ->modalDescription('Sistem akan membentuk jadwal KP Reguler (+4 tahun dari TMT Golongan) bagi seluruh PNS aktif yang belum memiliki jadwal aktif.')
                ->action(function () {
                    $res = KenaikanPangkat::generateFromMasterPns();
                    Notification::make()
                        ->title('Sinkronisasi KP Selesai')
                        ->body("{$res['created']} jadwal baru dibuat, {$res['skipped']} pegawai sudah memiliki jadwal aktif.")
                        ->success()
                        ->send();
                }),
            Actions\Action::make('cetak_daftar_kp')
                ->label('Cetak Daftar Usulan KP')
                ->icon('heroicon-o-printer')
                ->color('info')
                ->url(fn (): string => route('simpeg.cetak.kp.daftar', [
                    'tab' => $this->activeTab ?: 'semua',
                ]))
                ->openUrlInNewTab(),
        ];
    }

    public function getTabs(): array
    {
        $c = KenaikanPangkat::summaryCounts();
        $m = KenaikanPangkat::WARNING_MONTHS;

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
            'selesai' => Tab::make('SK Terbit')
                ->badge($c['selesai'])
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query) => $query->selesai()),
        ];
    }
}
