<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SipPegawai extends Model
{
    public const WARNING_MONTHS = 30;

    protected static ?array $summaryCache = null;

    public static function clearSummaryCache(): void
    {
        self::$summaryCache = null;
    }

    public static function summaryCounts(): array
    {
        if (self::$summaryCache !== null) {
            return self::$summaryCache;
        }

        $today = Carbon::today()->toDateString();
        $batas = Carbon::today()->addMonths(self::WARNING_MONTHS)->toDateString();

        $row = self::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN tanggal_berakhir IS NOT NULL AND tanggal_berakhir < ? THEN 1 ELSE 0 END) as kedaluwarsa', [$today])
            ->selectRaw('SUM(CASE WHEN tanggal_berakhir IS NOT NULL AND tanggal_berakhir >= ? AND tanggal_berakhir <= ? THEN 1 ELSE 0 END) as peringatan', [$today, $batas])
            ->selectRaw('SUM(CASE WHEN tanggal_berakhir IS NOT NULL AND tanggal_berakhir > ? THEN 1 ELSE 0 END) as aktif', [$batas])
            ->selectRaw('SUM(CASE WHEN tanggal_berakhir IS NULL THEN 1 ELSE 0 END) as tanpa_tanggal')
            ->first();

        $kedaluwarsa = (int) ($row->kedaluwarsa ?? 0);
        $peringatan = (int) ($row->peringatan ?? 0);

        return self::$summaryCache = [
            'total' => (int) ($row->total ?? 0),
            'kedaluwarsa' => $kedaluwarsa,
            'peringatan' => $peringatan,
            'aktif' => (int) ($row->aktif ?? 0),
            'tanpa_tanggal' => (int) ($row->tanpa_tanggal ?? 0),
            'perlu_perhatian' => $kedaluwarsa + $peringatan,
        ];
    }

    public static function warningStatusLabel(): string
    {
        return 'Peringatan <= ' . self::WARNING_MONTHS . ' Bln';
    }

    protected $fillable = [
        'no_urut',
        'pegawai_id',
        'nama',
        'nomor_sip',
        'tanggal_mulai',
        'tanggal_mulai_raw',
        'tanggal_berakhir',
        'tanggal_berakhir_raw',
        'keterangan',
        'file_pdf',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_berakhir' => 'date',
        ];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function scopeKedaluwarsa(Builder $query): Builder
    {
        return $query->whereNotNull('tanggal_berakhir')
            ->whereDate('tanggal_berakhir', '<', Carbon::today());
    }

    public function scopePeringatan(Builder $query): Builder
    {
        $today = Carbon::today();
        $batas = Carbon::today()->addMonths(self::WARNING_MONTHS);

        return $query->whereNotNull('tanggal_berakhir')
            ->whereDate('tanggal_berakhir', '>=', $today)
            ->whereDate('tanggal_berakhir', '<=', $batas);
    }

    public function scopeAktifAman(Builder $query): Builder
    {
        $batas = Carbon::today()->addMonths(self::WARNING_MONTHS);

        return $query->whereNotNull('tanggal_berakhir')
            ->whereDate('tanggal_berakhir', '>', $batas);
    }

    public function scopePerluPerhatian(Builder $query): Builder
    {
        $batas = Carbon::today()->addMonths(self::WARNING_MONTHS);

        return $query->whereNotNull('tanggal_berakhir')
            ->whereDate('tanggal_berakhir', '<=', $batas);
    }

    public function scopeTanpaTanggal(Builder $query): Builder
    {
        return $query->whereNull('tanggal_berakhir');
    }

    public function getStatusSipAttribute(): string
    {
        if (! $this->tanggal_berakhir) {
            return 'Belum Diisi';
        }

        $today = Carbon::today();
        $batas = Carbon::today()->addMonths(self::WARNING_MONTHS);

        if ($this->tanggal_berakhir->lt($today)) {
            return 'Kedaluwarsa';
        }

        if ($this->tanggal_berakhir->lte($batas)) {
            return self::warningStatusLabel();
        }

        return 'Aktif';
    }

    public function getSisaMasaLabelAttribute(): string
    {
        if (! $this->tanggal_berakhir) {
            return '-';
        }

        $today = Carbon::today();
        if ($this->tanggal_berakhir->lt($today)) {
            $hari = (int) $this->tanggal_berakhir->diffInDays($today);
            return "Lewat {$hari} hari";
        }

        $diff = $today->diff($this->tanggal_berakhir);
        if ($diff->y > 0) {
            return trim("Sisa {$diff->y} thn " . ($diff->m > 0 ? "{$diff->m} bln" : ''));
        }
        if ($diff->m > 0) {
            return trim("Sisa {$diff->m} bln " . ($diff->d > 0 ? "{$diff->d} hr" : ''));
        }

        return "Sisa {$diff->d} hari";
    }
}
