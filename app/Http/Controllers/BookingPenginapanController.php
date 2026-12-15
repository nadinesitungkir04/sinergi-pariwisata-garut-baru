<?php

namespace App\Http\Controllers;

use App\Models\Penginapan;
use App\Models\BookingPenginapan;
use App\Services\KetersediaanKamarService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingPenginapanController extends Controller
{
    public function create($id)
    {
        $penginapan = Penginapan::findOrFail($id);
        return view('booking-penginapan.create', compact('penginapan'));
    }

    public function periksa(Request $request, KetersediaanKamarService $service)
    {
        $data = $request->validate([
            'penginapan_id' => 'required|integer|exists:penginapans,id',
            'tanggal_checkin' => 'required|date|after_or_equal:today',
            'tanggal_checkout' => 'required|date|after:tanggal_checkin',
            'jumlah_kamar' => 'required|integer|min:1',
        ]);
        return response()->json($service->periksa(
            Penginapan::findOrFail($data['penginapan_id']),
            $data['tanggal_checkin'], $data['tanggal_checkout'], (int) $data['jumlah_kamar']
        ));
    }

    public function store(Request $request, KetersediaanKamarService $service)
    {
        $data = $request->validate([
            'penginapan_id' => 'required|integer|exists:penginapans,id',
            'nama_pemesan' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'tanggal_checkin' => 'required|date|after_or_equal:today',
            'tanggal_checkout' => 'required|date|after:tanggal_checkin',
            'jumlah_kamar' => 'required|integer|min:1',
        ]);

        // Kunci baris penginapan agar dua booking bersamaan tidak mengambil kamar yang sama.
        $booking = DB::transaction(function () use ($data, $service) {
            $penginapan = Penginapan::whereKey($data['penginapan_id'])->lockForUpdate()->firstOrFail();
            $hasil = $service->periksa($penginapan, $data['tanggal_checkin'], $data['tanggal_checkout'], (int) $data['jumlah_kamar']);
            if (!$hasil['tersedia']) {
                throw ValidationException::withMessages(['jumlah_kamar' => $hasil['pesan']]);
            }
            $malam = CarbonImmutable::parse($data['tanggal_checkin'])->diffInDays(CarbonImmutable::parse($data['tanggal_checkout']));
            $total = (int) ($penginapan->harga_per_malam * $data['jumlah_kamar'] * $malam);
            return BookingPenginapan::create([
                'wisatawan_id' => session('user_id'),
                'penginapan_id' => $penginapan->id,
                'nama_pemesan' => $data['nama_pemesan'],
                'email' => $data['email'],
                'tanggal_checkin' => $data['tanggal_checkin'],
                'tanggal_checkout' => $data['tanggal_checkout'],
                'jumlah_kamar' => $data['jumlah_kamar'],
                'total_harga' => $total,
                'status' => 'Menunggu Pembayaran',
                'status_pembayaran' => 'Belum Dibayar',
            ]);
        }, 3);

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
            'metode_pembayaran' => 'required|string|max:100',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $booking = BookingPenginapan::findOrFail($id);
        $file = $request->file('bukti_pembayaran');
        $filename = (string) \Illuminate\Support\Str::uuid() . '.' . $file->extension();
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
