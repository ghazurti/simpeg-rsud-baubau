<?php

namespace App\Filament\Resources\MutasiPegawaiResource\Pages;

use App\Filament\Resources\MutasiPegawaiResource;
use App\Models\MutasiPegawai;
use App\Models\Pegawai;
use Filament\Resources\Pages\CreateRecord;

class CreateMutasiPegawai extends CreateRecord
{
    protected static string $resource = MutasiPegawaiResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['no_urut'] = (int) MutasiPegawai::max('no_urut') + 1;
        $data['is_meninggal'] = ($data['jenis_mutasi'] ?? '') === 'Meninggal';
        return $data;
    }

    protected function afterCreate(): void
    {
        $record = $this->record;
        if ($record->pegawai_id && in_array($record->jenis_mutasi, ['Keluar', 'Pensiun', 'Meninggal'])) {
            Pegawai::where('id', $record->pegawai_id)->update([
                'status_aktif' => $record->jenis_mutasi === 'Keluar' ? 'Pindah' : $record->jenis_mutasi,
                'catatan_mutasi' => $record->keterangan,
            ]);
        }
    }
}
