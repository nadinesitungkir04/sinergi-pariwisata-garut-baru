<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Wisata;
use App\Models\Tiket;
use App\Models\Penginapan;
use App\Models\TourGuide;
use App\Models\BookingPenginapan;
use App\Models\BookingTourGuide;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalWisata = Wisata::count();
        $totalTiket = Tiket::count();
        $totalPenginapan = Penginapan::count();
        $totalGuide = TourGuide::count();

        $totalTransaksiTiket = Pemesanan::count();
        $totalBookingPenginapan = BookingPenginapan::count();
        $totalBookingGuide = BookingTourGuide::count();

        $transaksiLunas =
            Pemesanan::where('status_pembayaran', 'Lunas')->count()
            + BookingPenginapan::where('status_pembayaran', 'Lunas')->count()
            + BookingTourGuide::where('status_pembayaran', 'Lunas')->count();

        $transaksiPending =
            Pemesanan::where('status_pembayaran', '!=', 'Lunas')->count()
            + BookingPenginapan::where('status_pembayaran', '!=', 'Lunas')->count()
            + BookingTourGuide::where('status_pembayaran', '!=', 'Lunas')->count();

        $pendapatanTiket =
            Pemesanan::where('status_pembayaran', 'Lunas')->sum('total_harga');

        $pendapatanPenginapan =
            BookingPenginapan::where('status_pembayaran', 'Lunas')->sum('total_harga');

        $pendapatanGuide =
            BookingTourGuide::where('status_pembayaran', 'Lunas')->sum('total_harga');

        $totalPendapatan =
            $pendapatanTiket +
            $pendapatanPenginapan +
            $pendapatanGuide;

        $pemesanans = Pemesanan::with('tiket')->latest()->get();

        $bookingPenginapans = BookingPenginapan::with('penginapan')
            ->latest()
            ->get();

        $bookingTourGuides = BookingTourGuide::with('tourGuide')
            ->latest()
            ->get();

        return view('admin.dashboard', compact(
            'totalWisata',
            'totalTiket',
            'totalPenginapan',
            'totalGuide',

            'totalTransaksiTiket',
            'totalBookingPenginapan',
            'totalBookingGuide',

            'transaksiLunas',
            'transaksiPending',

            'totalPendapatan',

            'pemesanans',
            'bookingPenginapans',
            'bookingTourGuides'
        ));
    }

    public function konfirmasi($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        $pemesanan->update([
            'status_pembayaran' => 'Lunas'
        ]);

        return redirect('/admin')
            ->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    public function konfirmasiPenginapan($id)
    {
        $booking = BookingPenginapan::findOrFail($id);

        $booking->update([
            'status_pembayaran' => 'Lunas',
            'status' => 'Lunas',
        ]);

        return redirect('/admin')
            ->with('success', 'Pembayaran penginapan berhasil dikonfirmasi.');
    }

    public function konfirmasiTourGuide($id)
    {
        $booking = BookingTourGuide::findOrFail($id);

        $booking->update([
            'status_pembayaran' => 'Lunas',
            'status' => 'Lunas',
        ]);

        return redirect('/admin')
            ->with('success', 'Pembayaran tour guide berhasil dikonfirmasi.');
    }
}