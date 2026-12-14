<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $fillable = [
        'wisatawan_id',
        'tiket_id',
        'nama_pemesan',
        'email',
        'jumlah_tiket',
        'total_harga',
        'status_pembayaran',
        'bukti_pembayaran',
    ];

    public function tiket()
    {
        return $this->belongsTo(Tiket::class);
    }
}