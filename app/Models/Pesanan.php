<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanans';

    protected $fillable = [
        'kode_pesanan',
        'pelanggan_id',
        'jenis_pesanan',
        'alamat_pengiriman',
        'latitude',
        'longitude',
        'metode_pembayaran',
        'total_harga',
        'status_pesanan',
        'status_pembayaran',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'total_harga' => 'decimal:2',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(
            Pelanggan::class,
            'pelanggan_id',
            'pelanggan_id'
        );
    }

    public function detailPesanans(): HasMany
    {
        return $this->hasMany(
            DetailPesanan::class,
            'pesanan_id'
        );
    }

    public function testimonial(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Testimonial::class, 'pesanan_id');
    }
}
