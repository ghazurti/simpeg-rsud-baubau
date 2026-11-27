<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekapJenisTenaga extends Model
{
    protected $guarded = [];

    protected $casts = [
        'no_urut' => 'integer',
        'jml_asn' => 'integer',
        'jml_pppk' => 'integer',
        'jml_paruh_waktu' => 'integer',
        'jml_kontrak' => 'integer',
    ];

    public function getTotalAttribute(): int
    {
        return $this->jml_asn + $this->jml_pppk + $this->jml_paruh_waktu + $this->jml_kontrak;
    }
}
