<?php

namespace App\Filament\Pages;

use App\Models\Pegawai;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class CetakNominatif extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Laporan & Cetak Resmi';

    protected static ?string $navigationLabel = 'Cetak & Unduh Nominatif';

    protected static ?string $title = 'Daftar Nominatif PNS';

    protected static ?int $navigationSort = 11;

    protected static ?string $slug = 'cetak-nominatif';

    protected static string $view = 'filament.pages.cetak-nominatif';

    public string $search = '';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak Nominatif')
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->extraAttributes(['onclick' => 'window.print(); return false;']),
            Action::make('excel_nominatif')
                ->label('Unduh Excel Nominatif (.xlsx)')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->url(route('simpeg.export.excel', 'nominatif')),
            Action::make('excel_all')
                ->label('Unduh 9 Sheet (.xlsx)')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->url(route('simpeg.export.excel', 'all')),
        ];
    }

    public function getPegawaisProperty(): Collection
    {
        $query = Pegawai::where('status_kepegawaian', 'PNS')
            ->orderBy('no_urut_dbase');

        if ($search = trim($this->search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip_baru', 'like', "%{$search}%")
                    ->orWhere('penempatan', 'like', "%{$search}%");
            });
        }

        return $query->get();
    }
}
