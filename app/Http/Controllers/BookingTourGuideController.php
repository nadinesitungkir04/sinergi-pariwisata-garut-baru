<?php

namespace App\Http\Controllers;

use App\Models\TourGuide;
use App\Models\BookingTourGuide;
use Illuminate\Http\Request;

class BookingTourGuideController extends Controller
{
    public function create($id)
    {
        $guide = TourGuide::findOrFail($id);

        return view('booking-tour-guide.create', compact('guide'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tour_guide_id' => 'required',
            'nama_pemesan' => 'required',
            'email' => 'required|email',
            'tanggal_booking' => 'required',
            'jumlah_orang' => 'required|integer|min:1',
        ]);

        $guide = TourGuide::findOrFail($request->tour_guide_id);

        $total = $guide->harga * $request->jumlah_orang;

        $booking = BookingTourGuide::create([
            'wisatawan_id' => session('user_id'),
            'tour_guide_id' => $guide->id,
            'nama_pemesan' => $request->nama_pemesan,
            'email' => $request->email,
            'tanggal_booking' => $request->tanggal_booking,
            'jumlah_orang' => $request->jumlah_orang,
            'total_harga' => $total,
            'catatan' => $request->catatan,
            'status' => 'Menunggu Pembayaran',
            'status_pembayaran' => 'Belum Dibayar',
        ]);

        return redirect()->route('booking.tourguide.pembayaran', $booking->id);
    }

    public function pembayaran($id)
    {
        $booking = BookingTourGuide::with('tourGuide')->findOrFail($id);

        return view('booking-tour-guide.pembayaran', compact('booking'));
    }

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => 'required',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $booking = BookingTourGuide::findOrFail($id);

        $file = $request->file('bukti_pembayaran');
        $filename = time() . '_' . $file->getClientOriginalName();

        $file->move(public_path('bukti_tour_guide'), $filename);

        $booking->update([
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_pembayaran' => $filename,
            'status_pembayaran' => 'Menunggu Konfirmasi',
            'status' => 'Menunggu Konfirmasi',
        ]);

        return redirect('/wisatawan')->with('success', 'Bukti pembayaran tour guide berhasil dikirim.');
    }
    public function bukti($id)
{
    $booking = BookingTourGuide::with('tourGuide')->findOrFail($id);

    return view('booking-tour-guide.bukti', compact('booking'));
}
}
