<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesanMasuk extends Model
{
    protected $table = 'pesan_masuks';

    protected $fillable = [
        'nama',
        'phone',
        'email',
        'kategori',
        'subjek',
        'pesan',
        'status',
    ];
}