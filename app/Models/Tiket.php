<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    protected $fillable = [
        'nama_tiket',
        'lokasi',
        'harga',
        'stok',
        'gambar',
        'deskripsi',
    ];
}