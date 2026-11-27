<?php

namespace App\Filament\Pages;

use App\Filament\Resources\TenagaKontrakResource;
use App\Models\Pegawai;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class CetakTenagaKontrak extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Laporan & Cetak Resmi';

    protected static ?string $navigationLabel = 'Cetak Tenaga Kontrak';

    protected static ?string $title = 'Daftar Tenaga Kontrak (SK Direktur)';

    protected static ?int $navigationSort = 15;

    protected static ?string $slug = 'cetak-tenaga-kontrak';

    protected static string $view = 'filament.pages.cetak-tenaga-kontrak';

    public string $search = '';

    public string $kategori = '';

    public string $ruangan = '';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak Daftar Kontrak')
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->extraAttributes(['onclick' => 'window.print(); return false;']),
        ];
    }

    public function getKategoriOptionsProperty(): array
    {
        return TenagaKontrakResource::KATEGORI_OPTIONS;
    }

    public function getRuanganOptionsProperty(): Collection
    {
        return Pegawai::where('status_kepegawaian', 'Kontrak')
            ->whereNotNull('penempatan')
            ->distinct()
            ->orderBy('penempatan')
            ->pluck('penempatan');
    }

    public function getGroupedProperty(): Collection
    {
        $query = Pegawai::where('status_kepegawaian', 'Kontrak')
            ->orderBy('no_urut_dbase')
            ->orderBy('id');

        if ($search = trim($this->search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('jabatan_nama', 'like', "%{$search}%")
                    ->orWhere('penempatan', 'like', "%{$search}%")
                    ->orWhere('pendidikan_nama', 'like', "%{$search}%");
            });
        }

        if ($this->kategori !== '') {
            $query->where('jabatan_jenis', $this->kategori);
        }

        if ($this->ruangan !== '') {
            $query->where('penempatan', $this->ruangan);
        }

        return $query->get()->groupBy(fn ($item) => $item->jabatan_jenis ?: 'Lainnya');
    }
}
