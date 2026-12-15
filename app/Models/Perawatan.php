<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Perawatan extends Model
{
    protected $fillable = [
        'aset_id',
        'user_id',
        'tanggal_perawatan',
        'deskripsi',
        'kondisi_sebelum',
        'kondisi_sesudah',
        'biaya',
        'catatan',
    ];

    protected $casts = [
        'tanggal_perawatan' => 'date',
        'biaya' => 'decimal:2',
    ];

    public function aset(): BelongsTo
    {
        return $this->belongsTo(Aset::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
