<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\BookingPenginapan;
use App\Models\BookingTourGuide;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index()
    {
        $userId = session('user_id');

        $pemesanans = Pemesanan::with('tiket')
            ->where('wisatawan_id', $userId)
            ->latest()
            ->get();

        $bookingPenginapans = BookingPenginapan::with('penginapan')
            ->where('wisatawan_id', $userId)
            ->latest()
            ->get();

        $bookingTourGuides = BookingTourGuide::with('tourGuide')
            ->where('wisatawan_id', $userId)
            ->latest()
            ->get();

        return view('pemesanan.riwayat', compact(
            'pemesanans',
            'bookingPenginapans',
            'bookingTourGuides'
        ));
    }
}