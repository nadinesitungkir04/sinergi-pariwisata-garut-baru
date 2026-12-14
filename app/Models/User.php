<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourGuide extends Model
{
    protected $fillable = [
        'nama_guide',
        'bahasa',
        'kontak',
        'harga',
        'pengalaman',
        'gambar',
        'deskripsi',
    ];
}