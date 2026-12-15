<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriAset extends Model
{
    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function asets(): HasMany
    {
        return $this->hasMany(Aset::class);
    }
}
