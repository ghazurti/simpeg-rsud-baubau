<?php

namespace App\Filament\Resources\SipPegawaiResource\Pages;

use App\Filament\Resources\SipPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSipPegawai extends EditRecord
{
    protected static string $resource = SipPegawaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
