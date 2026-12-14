<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingPenginapan extends Model
{
    protected $fillable = [
        'wisatawan_id',
        'penginapan_id',
        'nama_pemesan',
        'email',
        'tanggal_checkin',
        'tanggal_checkout',
        'jumlah_kamar',
        'total_harga',
        'status',
    ];

    public function penginapan()
    {
        return $this->belongsTo(Penginapan::class);
    }
}