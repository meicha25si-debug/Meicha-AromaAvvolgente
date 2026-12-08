<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProdukKueImage extends Model
{
    protected $fillable = [
        'produk_kue_id',
        'path',
    ];

    public function produkKue(): BelongsTo
    {
        return $this->belongsTo(ProdukKue::class);
    }
}
