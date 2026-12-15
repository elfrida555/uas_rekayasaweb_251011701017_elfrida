<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lokasi extends Model
{
    protected $fillable = [
        'nama_lokasi',
        'keterangan',
    ];

    public function asets(): HasMany
    {
        return $this->hasMany(Aset::class);
    }
}
