<?php

namespace App\Filament\Resources\MutasiPegawaiResource\Pages;

use App\Filament\Resources\MutasiPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMutasiPegawai extends EditRecord
{
    protected static string $resource = MutasiPegawaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
