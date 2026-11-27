<?php

namespace App\Filament\Resources\PegawaiResource\Pages;

use App\Filament\Resources\PegawaiResource;
use App\Models\MasterGolongan;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPegawai extends EditRecord
{
    protected static string $resource = PegawaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (!empty($data['gol_ruang'])) {
            $g = MasterGolongan::where('gol_ruang', $data['gol_ruang'])->first();
            if ($g) {
                $data['kode_golongan'] = $g->kode;
                $data['pangkat'] = $data['pangkat'] ?: $g->pangkat;
            }
        }
        if (!empty($data['tanggal_lahir'])) {
            $data['tahun_lahir'] = (int) substr($data['tanggal_lahir'], 0, 4);
            $data['tanggal_lahir_raw'] = date('d/m/Y', strtotime($data['tanggal_lahir']));
        }
        if (!empty($data['tmt_golongan'])) {
            $data['tmt_golongan_raw'] = date('d/m/Y', strtotime($data['tmt_golongan']));
        }
        $data['pendidikan_lengkap'] = trim(($data['pendidikan_tk'] ?? '') . ' ' . ($data['pendidikan_nama'] ?? ''));
        return $data;
    }
}
