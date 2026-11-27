<?php

namespace App\Filament\Resources\PegawaiResource\Pages;

use App\Filament\Resources\PegawaiResource;
use App\Models\Pegawai;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListPegawais extends ListRecords
{
    protected static string $resource = PegawaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('+ Tambah Pegawai Baru'),
            Actions\ActionGroup::make([
                Actions\Action::make('unduh_all')
                    ->label('Unduh Excel Lengkap 9 Sheet (.xlsx)')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url('/export-excel/all')
                    ->openUrlInNewTab(),
                Actions\Action::make('unduh_dbase')
                    ->label('Unduh Sheet DBASE-PEGAWAI (.xlsx)')
                    ->icon('heroicon-o-table-cells')
                    ->url('/export-excel/dbase')
                    ->openUrlInNewTab(),
                Actions\Action::make('unduh_duk')
                    ->label('Unduh Sheet DUK (.xlsx)')
                    ->icon('heroicon-o-academic-cap')
                    ->url('/export-excel/duk')
                    ->openUrlInNewTab(),
                Actions\Action::make('unduh_nominatif')
                    ->label('Unduh Sheet NOMINATIF (.xlsx)')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->url('/export-excel/nominatif')
                    ->openUrlInNewTab(),
                Actions\Action::make('unduh_pendidikan')
                    ->label('Unduh Sheet PENDIDIKAN (.xlsx)')
                    ->icon('heroicon-o-book-open')
                    ->url('/export-excel/pendidikan')
                    ->openUrlInNewTab(),
                Actions\Action::make('unduh_struktural')
                    ->label('Unduh Sheet STRUKTURAL (.xlsx)')
                    ->icon('heroicon-o-building-office')
                    ->url('/export-excel/struktural')
                    ->openUrlInNewTab(),
                Actions\Action::make('unduh_fungsional')
                    ->label('Unduh Sheet FUNGSIONAL (.xlsx)')
                    ->icon('heroicon-o-heart')
                    ->url('/export-excel/fungsional')
                    ->openUrlInNewTab(),
                Actions\Action::make('unduh_nonfungsional')
                    ->label('Unduh Sheet NON FUNGSIONAL (.xlsx)')
                    ->icon('heroicon-o-user-group')
                    ->url('/export-excel/non-fungsional')
                    ->openUrlInNewTab(),
            ])
                ->label('Unduh Excel (.xlsx)')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->button(),
        ];
    }

    public function getTabs(): array
    {
        $pns = fn () => Pegawai::where('status_kepegawaian', 'PNS');

        return [
            'semua' => Tab::make('Semua PNS (DBASE)')
                ->badge($pns()->count()),
            'duk' => Tab::make('Urutan DUK (Kepangkatan)')
                ->badge($pns()->where('status_aktif', 'Aktif')->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->reorder()->orderByDesc('kode_golongan')->orderBy('tmt_golongan')->orderByDesc('mk_tahun')->orderByDesc('mk_bulan')),
            'struktural' => Tab::make('Jabatan Struktural')
                ->badge($pns()->where('jabatan_jenis', 'Struktural')->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('jabatan_jenis', 'Struktural')),
            'fungsional' => Tab::make('Jabatan Fungsional')
                ->badge($pns()->where('jabatan_jenis', 'Fungsional')->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('jabatan_jenis', 'Fungsional')),
            'non_fungsional' => Tab::make('Non-Fungsional')
                ->badge($pns()->where(fn ($q) => $q->whereNotIn('jabatan_jenis', ['Struktural', 'Fungsional'])->orWhereNull('jabatan_jenis'))->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->where(fn ($q) => $q->whereNotIn('jabatan_jenis', ['Struktural', 'Fungsional'])->orWhereNull('jabatan_jenis'))),
        ];
    }
}
