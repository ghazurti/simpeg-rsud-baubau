<?php

namespace App\Filament\Resources\TenagaKontrakResource\Pages;

use App\Filament\Resources\TenagaKontrakResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTenagaKontrak extends CreateRecord
{
    protected static string $resource = TenagaKontrakResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['status_kepegawaian'] = 'Kontrak';
        if (empty($data['pendidikan_lengkap']) && !empty($data['pendidikan_nama'])) {
            $data['pendidikan_lengkap'] = $data['pendidikan_nama'];
        }
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
