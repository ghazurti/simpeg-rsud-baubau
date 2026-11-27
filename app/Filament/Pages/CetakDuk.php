<?php

namespace App\Filament\Pages;

use App\Models\Pegawai;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class CetakDuk extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'Laporan & Cetak Resmi';

    protected static ?string $navigationLabel = 'Cetak & Unduh DUK';

    protected static ?string $title = 'Daftar Urut Kepangkatan (DUK)';

    protected static ?int $navigationSort = 10;

    protected static ?string $slug = 'cetak-duk';

    protected static string $view = 'filament.pages.cetak-duk';

    public string $search = '';

    public string $sort = 'duk_otomatis';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak DUK')
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->extraAttributes(['onclick' => 'window.print(); return false;']),
            Action::make('excel_duk')
                ->label('Unduh Excel DUK (.xlsx)')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->url(route('simpeg.export.excel', 'duk')),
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
            ->where('status_aktif', 'Aktif');

        if ($search = trim($this->search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip_baru', 'like', "%{$search}%");
            });
        }

        if ($this->sort === 'no_urut_excel') {
            $query->orderBy('no_urut_dbase');
        } else {
            $query->orderByDesc('kode_golongan')
                ->orderBy('tmt_golongan')
                ->orderByDesc('mk_tahun')
                ->orderByDesc('mk_bulan')
                ->orderBy('tahun_lahir');
        }

        return $query->get();
    }
}
