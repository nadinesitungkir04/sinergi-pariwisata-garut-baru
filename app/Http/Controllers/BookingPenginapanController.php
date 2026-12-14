<?php

namespace App\Http\Controllers;

use App\Models\Penginapan;
use App\Models\BookingPenginapan;
use Illuminate\Http\Request;

class BookingPenginapanController extends Controller
{
    public function create($id)
    {
        $penginapan = Penginapan::findOrFail($id);

        return view('booking-penginapan.create', compact('penginapan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penginapan_id' => 'required',
            'nama_pemesan' => 'required',
            'email' => 'required|email',
            'tanggal_checkin' => 'required',
            'tanggal_checkout' => 'required',
            'jumlah_kamar' => 'required|integer|min:1',
        ]);

        $penginapan = Penginapan::findOrFail($request->penginapan_id);

        $total = $penginapan->harga_per_malam * $request->jumlah_kamar;

        $booking = BookingPenginapan::create([
            'wisatawan_id' => session('user_id'),
            'penginapan_id' => $penginapan->id,
            'nama_pemesan' => $request->nama_pemesan,
            'email' => $request->email,
            'tanggal_checkin' => $request->tanggal_checkin,
            'tanggal_checkout' => $request->tanggal_checkout,
            'jumlah_kamar' => $request->jumlah_kamar,
            'total_harga' => $total,
            'status' => 'Menunggu Pembayaran',
            'status_pembayaran' => 'Belum Dibayar',
        ]);

        return redirect()->route('booking.penginapan.pembayaran', $booking->id);
    }

    public function pembayaran($id)
    {
        $booking = BookingPenginapan::with('penginapan')->findOrFail($id);

        return view('booking-penginapan.pembayaran', compact('booking'));
    }

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => 'required',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $booking = BookingPenginapan::findOrFail($id);

        $file = $request->file('bukti_pembayaran');
        $filename = time() . '_' . $file->getClientOriginalName();

        $file->move(public_path('bukti_penginapan'), $filename);

        $booking->update([
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_pembayaran' => $filename,
            'status_pembayaran' => 'Menunggu Konfirmasi',
            'status' => 'Menunggu Konfirmasi',
        ]);

        return redirect('/wisatawan')->with('success', 'Bukti pembayaran penginapan berhasil dikirim.');
    }

    public function bukti($id)
{
    $booking = BookingPenginapan::with('penginapan')->findOrFail($id);

    return view('booking-penginapan.bukti', compact('booking'));
}
}