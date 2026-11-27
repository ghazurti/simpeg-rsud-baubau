<?php

namespace App\Models;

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
    ];

    public function mutasis(): HasMany
    {
        return $this->hasMany(MutasiPegawai::class);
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
