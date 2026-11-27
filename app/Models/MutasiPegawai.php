<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiPegawai extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_meninggal' => 'boolean',
        'tanggal_mutasi' => 'date',
    ];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }
}
