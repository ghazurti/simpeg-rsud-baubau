<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KenaikanGajiBerkala extends Model
{
    public const WARNING_MONTHS = 3;

    public const STATUS_OPTIONS = [
        'Terjadwal' => 'Terjadwal',
        'Diproses' => 'Diproses',
        'Diterbitkan' => 'Diterbitkan',
        'Ditunda' => 'Ditunda',
    ];

    protected $guarded = [];

    protected $casts = [
        'tanggal_surat' => 'date',
        'tmt_kgb_lama' => 'date',
        'tmt_kgb_baru' => 'date',
        'tmt_kgb_berikutnya' => 'date',
        'synced_to_pegawai' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (KenaikanGajiBerkala $kgb) {
            if ($kgb->tmt_kgb_baru && empty($kgb->tmt_kgb_berikutnya)) {
                $kgb->tmt_kgb_berikutnya = $kgb->tmt_kgb_baru->copy()->addYears(2);
            }
        });

        static::saved(function (KenaikanGajiBerkala $kgb) {
            if ($kgb->status === 'Diterbitkan' && ! $kgb->synced_to_pegawai && $kgb->pegawai_id) {
                $pegawai = Pegawai::find($kgb->pegawai_id);
                if ($pegawai) {
                    $pegawai->update([
                        'mk_tahun' => (int) $kgb->mk_baru_tahun,
                        'mk_bulan' => (int) $kgb->mk_baru_bulan,
                    ]);
                    $kgb->forceFill(['synced_to_pegawai' => true])->saveQuietly();
                }
            }
        });
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }

    public static function generateFromMasterPns(): array
    {
        $created = 0;
        $skipped = 0;
        $today = Carbon::today();
        $cutoff = $today->copy()->subMonths(6);

        $pegawais = Pegawai::query()
            ->where('status_aktif', 'Aktif')
            ->where('status_kepegawaian', 'PNS')
            ->whereNotNull('tmt_golongan')
            ->get();

        foreach ($pegawais as $p) {
            $exists = self::where('pegawai_id', $p->id)
                ->whereIn('status', ['Terjadwal', 'Diproses'])
                ->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            $lastDone = self::where('pegawai_id', $p->id)
                ->where('status', 'Diterbitkan')
                ->orderByDesc('tmt_kgb_baru')
                ->first();

            if ($lastDone && $lastDone->tmt_kgb_baru) {
                $tmtLama = $lastDone->tmt_kgb_baru->copy();
                $tmtBaru = $tmtLama->copy()->addYears(2);
                $mkLamaThn = (int) $lastDone->mk_baru_tahun;
                $mkLamaBln = (int) $lastDone->mk_baru_bulan;
            } else {
                $base = $p->tmt_golongan instanceof Carbon
                    ? $p->tmt_golongan->copy()
                    : Carbon::parse($p->tmt_golongan);

                // Geser per siklus 2 tahunan hingga mendekati periode berjalan
                $tmtLama = $base->copy();
                $tmtBaru = $tmtLama->copy()->addYears(2);
                while ($tmtBaru->lt($cutoff)) {
                    $tmtLama->addYears(2);
                    $tmtBaru->addYears(2);
                }

                $mkLamaThn = (int) ($p->mk_tahun ?? 0);
                $mkLamaBln = (int) ($p->mk_bulan ?? 0);
            }

            self::create([
                'pegawai_id' => $p->id,
                'gol_ruang' => $p->gol_ruang,
                'pangkat' => $p->pangkat,
                'tmt_kgb_lama' => $tmtLama->toDateString(),
                'tmt_kgb_baru' => $tmtBaru->toDateString(),
                'tmt_kgb_berikutnya' => $tmtBaru->copy()->addYears(2)->toDateString(),
                'mk_lama_tahun' => $mkLamaThn,
                'mk_lama_bulan' => $mkLamaBln,
                'mk_baru_tahun' => $mkLamaThn + 2,
                'mk_baru_bulan' => $mkLamaBln,
                'status' => 'Terjadwal',
            ]);
            $created++;
        }

        return ['created' => $created, 'skipped' => $skipped];
    }

    public function scopeBelumSelesai(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['Diterbitkan', 'Ditunda']);
    }

    public function scopeLewatJatuhTempo(Builder $query): Builder
    {
        return $query->belumSelesai()
            ->whereNotNull('tmt_kgb_baru')
            ->whereDate('tmt_kgb_baru', '<', Carbon::today()->toDateString());
    }

    public function scopeSegera(Builder $query): Builder
    {
        $today = Carbon::today();
        $limit = $today->copy()->addMonths(self::WARNING_MONTHS);

        return $query->belumSelesai()
            ->whereNotNull('tmt_kgb_baru')
            ->whereDate('tmt_kgb_baru', '>=', $today->toDateString())
            ->whereDate('tmt_kgb_baru', '<=', $limit->toDateString());
    }

    public function scopeAman(Builder $query): Builder
    {
        $limit = Carbon::today()->addMonths(self::WARNING_MONTHS);

        return $query->belumSelesai()
            ->whereNotNull('tmt_kgb_baru')
            ->whereDate('tmt_kgb_baru', '>', $limit->toDateString());
    }

    public function scopeSelesai(Builder $query): Builder
    {
        return $query->where('status', 'Diterbitkan');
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
        if ($this->status === 'Diterbitkan') {
            return 'Diterbitkan';
        }
        if ($this->status === 'Ditunda') {
            return 'Ditunda';
        }
        if (! $this->tmt_kgb_baru) {
            return 'Belum Dijadwalkan';
        }

        $today = Carbon::today();
        $target = $this->tmt_kgb_baru->copy()->startOfDay();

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
        if ($this->status === 'Diterbitkan') {
            return 'Selesai';
        }
        if (! $this->tmt_kgb_baru) {
            return '-';
        }

        $today = Carbon::today();
        $target = $this->tmt_kgb_baru->copy()->startOfDay();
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
