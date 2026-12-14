<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingTourGuide extends Model
{
    protected $fillable = [
        'wisatawan_id',
        'tour_guide_id',
        'nama_pemesan',
        'email',
        'tanggal_booking',
        'jumlah_orang',
        'total_harga',
        'catatan',
        'status',
    ];

    public function tourGuide()
    {
        return $this->belongsTo(TourGuide::class);
    }
}