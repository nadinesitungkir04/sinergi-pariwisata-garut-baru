<?php

namespace App\Services;

use App\Models\Penginapan;
use App\Models\BookingPenginapan;
use Carbon\CarbonImmutable;

class KetersediaanKamarService
{
    /**
     * Menghitung kamar yang masih tersedia pada setiap malam.
     * Hari checkout tidak dihitung sebagai malam inap.
     * Booking dibatalkan tidak mengurangi stok; pending pembayaran masih memblokir stok.
     */
    public function periksa(Penginapan $penginapan, string $checkin, string $checkout, int $jumlah): array
    {
        $kapasitas = $penginapan->jumlah_kamar_total;
        if ($kapasitas === null || $kapasitas < 1) {
            return ['tersedia' => false, 'sisa_minimum' => 0, 'pesan' => 'Pemilik belum mengatur jumlah kamar.'];
        }
        $awal = CarbonImmutable::parse($checkin);
        $akhir = CarbonImmutable::parse($checkout);
        if ($akhir->lessThanOrEqualTo($awal)) {
            return ['tersedia' => false, 'sisa_minimum' => 0, 'pesan' => 'Check-out harus setelah check-in.'];
        }
        $booking = BookingPenginapan::query()
            ->where('penginapan_id', $penginapan->id)
            ->where('tanggal_checkin', '<', $checkout)
            ->where('tanggal_checkout', '>', $checkin)
            ->whereNotIn('status', ['Dibatalkan', 'Batal', 'Ditolak'])
            ->get(['tanggal_checkin', 'tanggal_checkout', 'jumlah_kamar']);

        $sisaMinimum = (int) $kapasitas;
        for ($tanggal = $awal; $tanggal->lessThan($akhir); $tanggal = $tanggal->addDay()) {
            $dipakai = 0;
            foreach ($booking as $b) {
                if ($tanggal->greaterThanOrEqualTo(CarbonImmutable::parse($b->tanggal_checkin))
                    && $tanggal->lessThan(CarbonImmutable::parse($b->tanggal_checkout))) {
                    $dipakai += (int) $b->jumlah_kamar;
                }
            }
            $sisaMinimum = min($sisaMinimum, (int) $kapasitas - $dipakai);
        }
        return [
            'tersedia' => $sisaMinimum >= $jumlah,
            'sisa_minimum' => max(0, $sisaMinimum),
            'pesan' => $sisaMinimum >= $jumlah ? 'Kamar tersedia.' : 'Kamar tidak mencukupi pada tanggal yang dipilih.',
        ];
    }
}
