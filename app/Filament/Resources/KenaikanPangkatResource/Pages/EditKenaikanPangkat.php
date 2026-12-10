<?php

namespace App\Filament\Resources\KenaikanPangkatResource\Pages;

use App\Filament\Resources\KenaikanPangkatResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKenaikanPangkat extends EditRecord
{
    protected static string $resource = KenaikanPangkatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('cetak_usulan')
                ->label('Cetak Usulan KP')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(fn (): string => route('simpeg.cetak.kp.single', $this->record))
                ->openUrlInNewTab(),
            Actions\DeleteAction::make(),
        ];
    }
}
