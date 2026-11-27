<?php

namespace App\Filament\Resources\TenagaKontrakResource\Pages;

use App\Filament\Resources\TenagaKontrakResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTenagaKontraks extends ListRecords
{
    protected static string $resource = TenagaKontrakResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('+ Tambah Tenaga Kontrak'),
            Actions\Action::make('cetak')
                ->label('Cetak Daftar Kontrak')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->url('/admin/cetak-tenaga-kontrak'),
        ];
    }
}
