<?php

namespace App\Filament\Resources\KenaikanGajiBerkalaResource\Pages;

use App\Filament\Resources\KenaikanGajiBerkalaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKenaikanGajiBerkala extends EditRecord
{
    protected static string $resource = KenaikanGajiBerkalaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('cetak_kgb')
                ->label('Cetak Surat KGB')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(fn (): string => route('simpeg.cetak.kgb.single', $this->record))
                ->openUrlInNewTab(),
            Actions\DeleteAction::make(),
        ];
    }
}
