<?php

namespace App\Filament\Resources\MasterGolonganResource\Pages;

use App\Filament\Resources\MasterGolonganResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageMasterGolongans extends ManageRecords
{
    protected static string $resource = MasterGolonganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
