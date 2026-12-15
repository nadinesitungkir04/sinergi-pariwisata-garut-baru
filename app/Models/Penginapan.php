<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penginapan extends Model
{
    protected $fillable = [
        'nama_penginapan',
        'lokasi',
        'harga_per_malam',
        'fasilitas',
        'gambar',
        'deskripsi',
        'jumlah_kamar_total',
    ];
}