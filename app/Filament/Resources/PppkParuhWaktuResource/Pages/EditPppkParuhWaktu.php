<?php

namespace App\Filament\Resources\PppkParuhWaktuResource\Pages;

use App\Filament\Resources\PppkParuhWaktuResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPppkParuhWaktu extends EditRecord
{
    protected static string $resource = PppkParuhWaktuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
