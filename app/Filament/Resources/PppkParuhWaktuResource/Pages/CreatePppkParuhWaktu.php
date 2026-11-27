<?php

namespace App\Filament\Resources\PppkParuhWaktuResource\Pages;

use App\Filament\Resources\PppkParuhWaktuResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePppkParuhWaktu extends CreateRecord
{
    protected static string $resource = PppkParuhWaktuResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['status_kepegawaian'] = 'PPPK Paruh Waktu';
        if (empty($data['pendidikan_nama']) && !empty($data['pendidikan_lengkap'])) {
            $data['pendidikan_nama'] = $data['pendidikan_lengkap'];
        }
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
