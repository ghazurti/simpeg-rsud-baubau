<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Pegawai extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tmt_golongan' => 'date',
        'tmt_jabatan' => 'date',
        'tanggal_lahir' => 'date',
        'tmt_cpns' => 'date',
        'tmt_pns' => 'date',
        'tanggal_masuk_rs' => 'date',
        'tanggal_nonaktif' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (Pegawai $pegawai) {
            if (empty($pegawai->tanggal_masuk_rs)) {
                $pegawai->tanggal_masuk_rs = Carbon::today()->toDateString();
            }
        });
    }

    public function scopePeriodeBulan(Builder $query, int $tahun, int $bulan): Builder
    {
        $akhirBulan = Carbon::create($tahun, $bulan, 1)->endOfMonth()->toDateString();

        return $query
            ->where(function (Builder $q) use ($akhirBulan) {
                $q->whereNull('tanggal_masuk_rs')
                    ->orWhereDate('tanggal_masuk_rs', '<=', $akhirBulan);
            })
            ->where(function (Builder $q) use ($akhirBulan) {
                $q->where(function (Builder $aktif) {
                    $aktif->where('status_aktif', 'Aktif')
                        ->whereNull('tanggal_nonaktif');
                })->orWhere(function (Builder $nonaktif) use ($akhirBulan) {
                    $nonaktif->whereNotNull('tanggal_nonaktif')
                        ->whereDate('tanggal_nonaktif', '>', $akhirBulan);
                });
            });
    }

    public function mutasis(): HasMany
    {
        return $this->hasMany(MutasiPegawai::class);
    }

    public function kenaikanPangkats(): HasMany
    {
        return $this->hasMany(KenaikanPangkat::class);
    }

    public function kenaikanGajiBerkalas(): HasMany
    {
        return $this->hasMany(KenaikanGajiBerkala::class);
    }

    public function getUsiaAttribute(): ?int
    {
        if ($this->tanggal_lahir) {
            return $this->tanggal_lahir->age;
        }
        if ($this->tahun_lahir) {
            return (int) date('Y') - (int) $this->tahun_lahir;
        }
        return null;
    }

    public function getBupTahunAttribute(): ?int
    {
        $bup = 58;
        $jab = strtolower((string) $this->jabatan_nama);
        if (str_contains($jab, 'utama')) {
            $bup = 65;
        } elseif (str_contains($jab, 'madya') || str_contains($jab, 'dokter') || str_contains($jab, 'apoteker') || str_contains($jab, 'ners')) {
            $bup = 60;
        }
        if ($this->tanggal_lahir) {
            return $this->tanggal_lahir->year + $bup;
        }
        if ($this->tahun_lahir) {
            return (int) $this->tahun_lahir + $bup;
        }
        return null;
    }
}
