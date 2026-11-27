<?php

namespace App\Filament\Resources\PppkParuhWaktuResource\Pages;

use App\Filament\Resources\PppkParuhWaktuResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPppkParuhWaktus extends ListRecords
{
    protected static string $resource = PppkParuhWaktuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('+ Tambah PPPK Paruh Waktu'),
            Actions\Action::make('cetak')
                ->label('Cetak Daftar PPPK Paruh Waktu')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->url('/admin/cetak-pppk-paruh-waktu'),
        ];
    }
}
