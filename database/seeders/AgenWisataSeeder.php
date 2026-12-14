<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AgenWisata;

class AgenWisataSeeder extends Seeder
{
    public function run(): void
    {
        AgenWisata::create([
            'nama_agen' => 'Garut Explore Travel',
            'lokasi' => 'Garut Kota',
            'kontak' => '081299991111',
            'paket_wisata' => 'Paket Papandayan + Cipanas',
            'harga_paket' => 500000,
            'gambar' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee',
            'deskripsi' => 'Agen wisata dengan paket alam dan relaksasi di Garut.'
        ]);

        AgenWisata::create([
            'nama_agen' => 'Santolo Trip Organizer',
            'lokasi' => 'Pameungpeuk',
            'kontak' => '082299992222',
            'paket_wisata' => 'Paket Pantai Santolo',
            'harga_paket' => 350000,
            'gambar' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e',
            'deskripsi' => 'Agen wisata khusus perjalanan pantai selatan Garut.'
        ]);

        AgenWisata::create([
            'nama_agen' => 'Bagendit Tour Service',
            'lokasi' => 'Banyuresmi',
            'kontak' => '083399993333',
            'paket_wisata' => 'Paket Situ Bagendit + Cangkuang',
            'harga_paket' => 400000,
            'gambar' => 'https://images.unsplash.com/photo-1517840901100-8179e982acb7',
            'deskripsi' => 'Agen wisata keluarga untuk area danau dan budaya Garut.'
        ]);
    }
}