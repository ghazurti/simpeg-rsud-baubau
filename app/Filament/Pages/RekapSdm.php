<?php

namespace App\Filament\Pages;

use App\Models\Pegawai;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class RekapSdm extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar-square';

    protected static ?string $navigationGroup = 'Laporan & Cetak Resmi';

    protected static ?string $navigationLabel = 'Rekapitulasi SDM';

    protected static ?string $title = 'Rekapitulasi Pegawai RSUD Kota Baubau';

    protected static ?int $navigationSort = 9;

    protected static ?string $slug = 'rekap-sdm';

    protected static string $view = 'filament.pages.rekap-sdm';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak Rekapitulasi')
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->extraAttributes(['onclick' => 'window.print(); return false;']),
        ];
    }

    public function getRingkasanProperty(): array
    {
        $pns = Pegawai::where('status_kepegawaian', 'PNS')->count();
        $pppkPw = Pegawai::where('status_kepegawaian', 'PPPK Paruh Waktu')->count();
        $kontrak = Pegawai::where('status_kepegawaian', 'Kontrak')->count();
        $total = $pns + $pppkPw + $kontrak;

        $pct = fn (int $n): string => $total > 0 ? number_format(($n / $total) * 100, 1) . '%' : '0%';

        return [
            'pns' => $pns,
            'pns_pct' => $pct($pns),
            'pppk_pw' => $pppkPw,
            'pppk_pw_pct' => $pct($pppkPw),
            'kontrak' => $kontrak,
            'kontrak_pct' => $pct($kontrak),
            'total' => $total,
        ];
    }

    public function getRekapPendidikanProperty(): Collection
    {
        $order = ['S-2', 'S-1', 'D-IV', 'D-III', 'D-I', 'SLTA', 'SLTP', 'SD', 'Belum Diisi'];
        $rows = Pegawai::select('status_kepegawaian', 'pendidikan_tk')->get();

        $matrix = [];
        foreach ($rows as $r) {
            $tk = trim((string) $r->pendidikan_tk);
            if ($tk === '') {
                $tk = 'Belum Diisi';
            }
            if (!isset($matrix[$tk])) {
                $matrix[$tk] = ['tingkat' => $tk, 'pns' => 0, 'pppk_pw' => 0, 'kontrak' => 0, 'total' => 0];
            }
            match ($r->status_kepegawaian) {
                'PNS' => $matrix[$tk]['pns']++,
                'PPPK Paruh Waktu' => $matrix[$tk]['pppk_pw']++,
                'Kontrak' => $matrix[$tk]['kontrak']++,
                default => null,
            };
            $matrix[$tk]['total']++;
        }

        return collect($matrix)->sortBy(function ($item) use ($order) {
            $idx = array_search($item['tingkat'], $order, true);
            return $idx === false ? 99 : $idx;
        })->values();
    }

    public function getRekapRuanganProperty(): Collection
    {
        $rows = Pegawai::select('status_kepegawaian', 'penempatan')->get();

        $matrix = [];
        foreach ($rows as $r) {
            $raw = trim(preg_replace('/\s+/', ' ', (string) $r->penempatan));
            $key = $raw !== '' ? mb_strtoupper($raw) : 'BELUM DIISI';
            if (!isset($matrix[$key])) {
                $matrix[$key] = ['ruangan' => $raw !== '' ? $raw : 'Belum Diisi', 'pns' => 0, 'pppk_pw' => 0, 'kontrak' => 0, 'total' => 0];
            }
            match ($r->status_kepegawaian) {
                'PNS' => $matrix[$key]['pns']++,
                'PPPK Paruh Waktu' => $matrix[$key]['pppk_pw']++,
                'Kontrak' => $matrix[$key]['kontrak']++,
                default => null,
            };
            $matrix[$key]['total']++;
        }

        return collect($matrix)->sortByDesc('total')->values();
    }

    public function getRekapKontrakKategoriProperty(): Collection
    {
        return Pegawai::where('status_kepegawaian', 'Kontrak')
            ->selectRaw("COALESCE(NULLIF(jabatan_jenis, ''), 'Lainnya') as kategori, COUNT(*) as total")
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->get();
    }

    public function getRekapPnsJabatanProperty(): Collection
    {
        return Pegawai::where('status_kepegawaian', 'PNS')
            ->selectRaw("COALESCE(NULLIF(jabatan_jenis, ''), 'Non Fungsional') as jenis, COUNT(*) as total")
            ->groupBy('jenis')
            ->orderByDesc('total')
            ->get();
    }
}
