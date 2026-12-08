<?php

namespace App\Filament\Resources\SipPegawaiResource\Pages;

use App\Filament\Resources\SipPegawaiResource;
use App\Models\SipPegawai;
use App\Services\SipExcelImporter;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class ListSipPegawais extends ListRecords
{
    protected static string $resource = SipPegawaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('+ Tambah SIP'),
            Actions\Action::make('impor_sip_excel')
                ->label('Impor Excel SIP (.xlsx)')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success')
                ->form([
                    Forms\Components\FileUpload::make('file')
                        ->label('File Rekapan SIP (.xlsx)')
                        ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
                        ->disk('local')
                        ->directory('imports/sip')
                        ->required(),
                    Forms\Components\Toggle::make('replace')
                        ->label('Ganti seluruh data SIP lama sebelum impor')
                        ->default(false),
                ])
                ->action(function (array $data) {
                    $path = Storage::disk('local')->path($data['file']);
                    try {
                        $result = app(SipExcelImporter::class)->import($path, (bool) ($data['replace'] ?? false));
                        Notification::make()
                            ->title('Impor SIP Berhasil')
                            ->body("{$result['imported']} baru, {$result['updated']} diperbarui, {$result['matched_pegawai']} cocok master pegawai.")
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Impor SIP Gagal')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    } finally {
                        Storage::disk('local')->delete($data['file']);
                    }
                }),
        ];
    }

    public function getTabs(): array
    {
        $months = SipPegawai::WARNING_MONTHS;

        return [
            'semua' => Tab::make('Semua SIP')
                ->badge(SipPegawai::count()),
            'peringatan' => Tab::make("Peringatan <= {$months} Bln")
                ->badge(SipPegawai::peringatan()->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->peringatan()),
            'kedaluwarsa' => Tab::make('Kedaluwarsa')
                ->badge(SipPegawai::kedaluwarsa()->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query->kedaluwarsa()),
            'aktif' => Tab::make("Aktif (> {$months} Bln)")
                ->badge(SipPegawai::aktifAman()->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query) => $query->aktifAman()),
            'tanpa_tanggal' => Tab::make('Tanpa Tanggal')
                ->badge(SipPegawai::tanpaTanggal()->count())
                ->badgeColor('gray')
                ->modifyQueryUsing(fn (Builder $query) => $query->tanpaTanggal()),
        ];
    }
}
