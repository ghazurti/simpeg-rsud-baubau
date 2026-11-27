<?php

namespace App\Filament\Pages;

use App\Models\Pegawai;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CetakPendidikan extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Laporan & Cetak Resmi';

    protected static ?string $navigationLabel = 'Cetak & Unduh Pendidikan';

    protected static ?string $title = 'Daftar Pegawai Menurut Pendidikan';

    protected static ?int $navigationSort = 12;

    protected static ?string $slug = 'cetak-pendidikan';

    protected static string $view = 'filament.pages.cetak-pendidikan';

    public string $tkFilter = '';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak Pendidikan')
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->extraAttributes(['onclick' => 'window.print(); return false;']),
            Action::make('excel_pendidikan')
                ->label('Unduh Excel Pendidikan (.xlsx)')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->url(route('simpeg.export.excel', 'pendidikan')),
            Action::make('excel_all')
                ->label('Unduh 9 Sheet (.xlsx)')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->url(route('simpeg.export.excel', 'all')),
        ];
    }

    public function getGroupedProperty(): Collection
    {
        $query = Pegawai::where('status_kepegawaian', 'PNS')
            ->orderBy('pendidikan_tk')
            ->orderBy('pendidikan_nama')
            ->orderByDesc('kode_golongan')
            ->orderBy('no_urut_dbase');

        if ($this->tkFilter !== '') {
            $query->where('pendidikan_tk', $this->tkFilter);
        }

        return $query->get()->groupBy(fn ($item) => $item->pendidikan_nama ?: 'Lainnya');
    }

    public function getRekapTingkatProperty(): Collection
    {
        return Pegawai::where('status_kepegawaian', 'PNS')
            ->select('pendidikan_tk', DB::raw('count(*) as total'))
            ->whereNotNull('pendidikan_tk')
            ->where('pendidikan_tk', '!=', '')
            ->groupBy('pendidikan_tk')
            ->orderByDesc('total')
            ->get();
    }
}
