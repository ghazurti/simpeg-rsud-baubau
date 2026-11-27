<?php

namespace App\Filament\Pages;

use App\Models\Pegawai;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class CetakRekonsiliasi extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-check';

    protected static ?string $navigationGroup = 'Laporan & Cetak Resmi';

    protected static ?string $navigationLabel = 'Cetak Rekonsiliasi';

    protected static ?string $title = 'Daftar Rekonsiliasi Jabatan';

    protected static ?int $navigationSort = 13;

    protected static ?string $slug = 'cetak-rekonsiliasi';

    protected static string $view = 'filament.pages.cetak-rekonsiliasi';

    public string $kategori = 'struktural';

    public function mount(): void
    {
        $param = strtolower((string) request()->query('kategori', 'struktural'));
        if (in_array($param, ['struktural', 'fungsional', 'non-fungsional'], true)) {
            $this->kategori = $param;
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak Rekonsiliasi')
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->extraAttributes(['onclick' => 'window.print(); return false;']),
            Action::make('excel_rekon')
                ->label('Unduh Excel (.xlsx)')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->url(fn () => route('simpeg.export.excel', $this->kategori)),
            Action::make('excel_all')
                ->label('Unduh 9 Sheet (.xlsx)')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->url(route('simpeg.export.excel', 'all')),
        ];
    }

    public function getJudulProperty(): string
    {
        return match ($this->kategori) {
            'fungsional' => 'DATA PNS YANG MEMANGKU JABATAN FUNGSIONAL UNTUK REKONSILIASI',
            'non-fungsional' => 'DATA PEGAWAI NON FUNGSIONAL UNTUK REKONSILIASI',
            default => 'DATA PNS YANG MEMANGKU JABATAN STRUKTURAL UNTUK REKONSILIASI',
        };
    }

    public function getPegawaisProperty(): Collection
    {
        $query = Pegawai::where('status_kepegawaian', 'PNS');

        if ($this->kategori === 'struktural') {
            $query->where('jabatan_jenis', 'Struktural');
        } elseif ($this->kategori === 'fungsional') {
            $query->where('jabatan_jenis', 'Fungsional');
        } else {
            $query->where(function ($q) {
                $q->whereNotIn('jabatan_jenis', ['Struktural', 'Fungsional'])
                    ->orWhereNull('jabatan_jenis');
            });
        }

        return $query->orderBy('no_urut_dbase')->get();
    }
}
