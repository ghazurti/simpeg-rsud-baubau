<?php

namespace App\Filament\Resources\TenagaKontrakResource\Pages;

use App\Filament\Resources\TenagaKontrakResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTenagaKontrak extends EditRecord
{
    protected static string $resource = TenagaKontrakResource::class;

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
