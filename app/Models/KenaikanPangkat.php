<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KenaikanPangkat extends Model
{
    public const WARNING_MONTHS = 6;

    public const STATUS_OPTIONS = [
        'Terjadwal' => 'Terjadwal',
        'Diusulkan' => 'Diusulkan',
        'Proses BKPSDM' => 'Proses BKPSDM',
        'SK Terbit' => 'SK Terbit',
        'Ditunda' => 'Ditunda',
    ];

    public const JENIS_OPTIONS = [
        'Reguler' => 'Reguler (4 Tahun)',
        'Pilihan (Jabatan Fungsional)' => 'Pilihan (Jabatan Fungsional - 3 Tahun)',
        'Pilihan (Jabatan Struktural)' => 'Pilihan (Jabatan Struktural - 3 Tahun)',
        'Penyesuaian Ijazah' => 'Penyesuaian Ijazah',
        'Pengabdian' => 'Pengabdian',
    ];

    public static function yearsForJenis(?string $jenisKp): int
    {
        return in_array($jenisKp, [
            'Pilihan (Jabatan Fungsional)',
            'Pilihan (Jabatan Struktural)',
        ], true) ? 3 : 4;
    }

    protected $guarded = [];

    protected $casts = [
        'tmt_golongan_lama' => 'date',
        'tmt_kp_berikutnya' => 'date',
        'tanggal_sk' => 'date',
        'synced_to_pegawai' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (KenaikanPangkat $kp) {
            if ($kp->tmt_kp_berikutnya && empty($kp->periode_kp)) {
                $kp->periode_kp = self::formatPeriode($kp->tmt_kp_berikutnya);
            }
        });

        static::saved(function (KenaikanPangkat $kp) {
            if ($kp->status === 'SK Terbit' && ! $kp->synced_to_pegawai && $kp->pegawai_id) {
                $pegawai = Pegawai::find($kp->pegawai_id);
                if ($pegawai && $kp->gol_ruang_baru) {
                    $master = MasterGolongan::where('gol_ruang', $kp->gol_ruang_baru)->first();
                    $pegawai->update([
                        'gol_ruang' => $kp->gol_ruang_baru,
                        'pangkat' => $kp->pangkat_baru ?: ($master?->pangkat ?? $pegawai->pangkat),
                        'kode_golongan' => $master?->kode ?? $pegawai->kode_golongan,
                        'tmt_golongan' => $kp->tmt_kp_berikutnya ?: $pegawai->tmt_golongan,
                    ]);
                    $kp->forceFill(['synced_to_pegawai' => true])->saveQuietly();
                }
            }
        });
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }

    public static function formatPeriode(Carbon $date): string
    {
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return ($bulan[$date->month] ?? $date->format('F')) . ' ' . $date->year;
    }

    public static function nextGolongan(?string $currentGol): ?MasterGolongan
    {
        if (! $currentGol) {
            return null;
        }
        $current = MasterGolongan::where('gol_ruang', trim($currentGol))->first();
        if (! $current) {
            return null;
        }

        return MasterGolongan::where('kode', '>', $current->kode)
            ->orderBy('kode', 'asc')
            ->first();
    }

    public static function generateFromMasterPns(): array
    {
        $created = 0;
        $skipped = 0;

        $pegawais = Pegawai::query()
            ->where('status_aktif', 'Aktif')
            ->where('status_kepegawaian', 'PNS')
            ->whereNotNull('tmt_golongan')
            ->get();

        $golMap = MasterGolongan::orderBy('kode', 'asc')->get()->values();
        $golIndex = $golMap->keyBy('gol_ruang');

        foreach ($pegawais as $p) {
            $exists = self::where('pegawai_id', $p->id)
                ->whereIn('status', ['Terjadwal', 'Diusulkan', 'Proses BKPSDM'])
                ->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            $curGol = trim((string) $p->gol_ruang);
            $curMaster = $golIndex->get($curGol);
            $nextMaster = null;
            if ($curMaster) {
                $nextMaster = $golMap->first(fn ($g) => $g->kode > $curMaster->kode);
            }

            $tmtLama = $p->tmt_golongan instanceof Carbon ? $p->tmt_golongan->copy() : Carbon::parse($p->tmt_golongan);
            $tmtBerikutnya = $tmtLama->copy()->addYears(4);

            self::create([
                'pegawai_id' => $p->id,
                'jenis_kp' => 'Reguler',
                'gol_ruang_lama' => $curGol ?: null,
                'pangkat_lama' => $p->pangkat ?: $curMaster?->pangkat,
                'tmt_golongan_lama' => $tmtLama->toDateString(),
                'gol_ruang_baru' => $nextMaster?->gol_ruang ?: $curGol,
                'pangkat_baru' => $nextMaster?->pangkat ?: ($p->pangkat ?: $curMaster?->pangkat),
                'tmt_kp_berikutnya' => $tmtBerikutnya->toDateString(),
                'periode_kp' => self::formatPeriode($tmtBerikutnya),
                'status' => 'Terjadwal',
            ]);
            $created++;
        }

        return ['created' => $created, 'skipped' => $skipped];
    }

    public function scopeBelumSelesai(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['SK Terbit', 'Ditunda']);
    }

    public function scopeLewatJatuhTempo(Builder $query): Builder
    {
        return $query->belumSelesai()
            ->whereNotNull('tmt_kp_berikutnya')
            ->whereDate('tmt_kp_berikutnya', '<', Carbon::today()->toDateString());
    }

    public function scopeSegera(Builder $query): Builder
    {
        $today = Carbon::today();
        $limit = $today->copy()->addMonths(self::WARNING_MONTHS);

        return $query->belumSelesai()
            ->whereNotNull('tmt_kp_berikutnya')
            ->whereDate('tmt_kp_berikutnya', '>=', $today->toDateString())
            ->whereDate('tmt_kp_berikutnya', '<=', $limit->toDateString());
    }

    public function scopeAman(Builder $query): Builder
    {
        $limit = Carbon::today()->addMonths(self::WARNING_MONTHS);

        return $query->belumSelesai()
            ->whereNotNull('tmt_kp_berikutnya')
            ->whereDate('tmt_kp_berikutnya', '>', $limit->toDateString());
    }

    public function scopeSelesai(Builder $query): Builder
    {
        return $query->where('status', 'SK Terbit');
    }

    public static function summaryCounts(): array
    {
        $lewat = self::lewatJatuhTempo()->count();
        $segera = self::segera()->count();
        $aman = self::aman()->count();
        $selesai = self::selesai()->count();
        $total = self::count();

        return [
            'total' => $total,
            'lewat' => $lewat,
            'segera' => $segera,
            'perlu_perhatian' => $lewat + $segera,
            'aman' => $aman,
            'selesai' => $selesai,
        ];
    }

    public function getStatusJadwalAttribute(): string
    {
        if ($this->status === 'SK Terbit') {
            return 'SK Terbit';
        }
        if ($this->status === 'Ditunda') {
            return 'Ditunda';
        }
        if (! $this->tmt_kp_berikutnya) {
            return 'Belum Dijadwalkan';
        }

        $today = Carbon::today();
        $target = $this->tmt_kp_berikutnya->copy()->startOfDay();

        if ($target->lt($today)) {
            return 'Lewat Jatuh Tempo';
        }
        if ($target->lte($today->copy()->addMonths(self::WARNING_MONTHS))) {
            return 'Segera (<= ' . self::WARNING_MONTHS . ' Bln)';
        }

        return 'Terjadwal';
    }

    public function getSisaWaktuLabelAttribute(): string
    {
        if ($this->status === 'SK Terbit') {
            return 'Selesai';
        }
        if (! $this->tmt_kp_berikutnya) {
            return '-';
        }

        $today = Carbon::today();
        $target = $this->tmt_kp_berikutnya->copy()->startOfDay();
        $diffDays = (int) $today->diffInDays($target, false);

        if ($diffDays < 0) {
            $days = abs($diffDays);
            if ($days >= 365) {
                return 'Lewat ' . floor($days / 365) . ' thn ' . floor(($days % 365) / 30) . ' bln';
            }
            if ($days >= 30) {
                return 'Lewat ' . floor($days / 30) . ' bln';
            }

            return 'Lewat ' . $days . ' hari';
        }

        if ($diffDays === 0) {
            return 'Jatuh tempo hari ini';
        }
        if ($diffDays >= 365) {
            return floor($diffDays / 365) . ' thn ' . floor(($diffDays % 365) / 30) . ' bln lagi';
        }
        if ($diffDays >= 30) {
            return floor($diffDays / 30) . ' bln ' . ($diffDays % 30) . ' hr lagi';
        }

        return $diffDays . ' hari lagi';
    }
}
