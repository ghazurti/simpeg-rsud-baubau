<?php

namespace App\Filament\Pages;

use App\Models\Pegawai;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class CetakPppkParuhWaktu extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Laporan & Cetak Resmi';

    protected static ?string $navigationLabel = 'Cetak PPPK Paruh Waktu';

    protected static ?string $title = 'Daftar Tenaga PPPK Paruh Waktu';

    protected static ?int $navigationSort = 14;

    protected static ?string $slug = 'cetak-pppk-paruh-waktu';

    protected static string $view = 'filament.pages.cetak-pppk-paruh-waktu';

    public string $search = '';

    public string $ruangan = '';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak Daftar PPPK Paruh Waktu')
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->extraAttributes(['onclick' => 'window.print(); return false;']),
        ];
    }

    public function getRuanganOptionsProperty(): Collection
    {
        return Pegawai::where('status_kepegawaian', 'PPPK Paruh Waktu')
            ->whereNotNull('penempatan')
            ->distinct()
            ->orderBy('penempatan')
            ->pluck('penempatan');
    }

    public function getPegawaisProperty(): Collection
    {
        $query = Pegawai::where('status_kepegawaian', 'PPPK Paruh Waktu')
            ->orderBy('no_urut_dbase')
            ->orderBy('id');

        if ($search = trim($this->search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip_baru', 'like', "%{$search}%")
                    ->orWhere('jabatan_nama', 'like', "%{$search}%")
                    ->orWhere('penempatan', 'like', "%{$search}%");
            });
        }

        if ($this->ruangan !== '') {
            $query->where('penempatan', $this->ruangan);
        }

        return $query->get();
    }
}
