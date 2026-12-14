<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function create($id)
    {
        $tiket = Tiket::findOrFail($id);

        return view('pemesanan.create', compact('tiket'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tiket_id' => 'required',
            'nama_pemesan' => 'required',
            'email' => 'required|email',
            'jumlah_tiket' => 'required|integer|min:1',
        ]);

        $tiket = Tiket::findOrFail($request->tiket_id);

        $total = $tiket->harga * $request->jumlah_tiket;

        $pemesanan = Pemesanan::create([
            'wisatawan_id' => session('wisatawan_id'),
            'tiket_id' => $tiket->id,
            'nama_pemesan' => $request->nama_pemesan,
            'email' => $request->email,
            'jumlah_tiket' => $request->jumlah_tiket,
            'total_harga' => $total,
            'status_pembayaran' => 'Belum Dibayar',
        ]);

        return redirect()->route('pembayaran.show', $pemesanan->id);
    }

    public function pembayaran($id)
    {
        $pemesanan = Pemesanan::with('tiket')->findOrFail($id);

        return view('pemesanan.pembayaran', compact('pemesanan'));
    }

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pemesanan = Pemesanan::findOrFail($id);

        $file = $request->file('bukti_pembayaran');
        $filename = time() . '_' . $file->getClientOriginalName();

        $file->move(public_path('bukti_pembayaran'), $filename);

        $pemesanan->update([
            'bukti_pembayaran' => $filename,
            'status_pembayaran' => 'Menunggu Konfirmasi',
        ]);

        return redirect('/wisatawan')->with('success', 'Bukti pembayaran berhasil dikirim.');
    }

    public function riwayat()
    {
        $pemesanans = Pemesanan::with('tiket')
            ->where('wisatawan_id', session('wisatawan_id'))
            ->latest()
            ->get();

        return view('pemesanan.riwayat', compact('pemesanans'));
    }

    public function etiket($id)
{
    $pemesanan = Pemesanan::with('tiket')->findOrFail($id);

    return view('etiket.show', compact('pemesanan'));
}
}