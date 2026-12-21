<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProdukKue extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kue',
        'kategori',
        'harga',
        'stok',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(ProdukKueImage::class);
    }
}