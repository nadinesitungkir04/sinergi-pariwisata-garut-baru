<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wisata;

class WisataSeeder extends Seeder
{
    public function run(): void
    {
        Wisata::create([
            'nama_wisata' => 'Gunung Papandayan',
            'lokasi' => 'Garut',
            'deskripsi' => 'Wisata gunung populer dengan pemandangan indah.',
            'harga_tiket' => 35000,
            'gambar' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee'
        ]);

        Wisata::create([
            'nama_wisata' => 'Pantai Santolo',
            'lokasi' => 'Pameungpeuk',
            'deskripsi' => 'Pantai indah dengan pasir putih.',
            'harga_tiket' => 20000,
            'gambar' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e'
        ]);

        Wisata::create([
            'nama_wisata' => 'Situ Bagendit',
            'lokasi' => 'Banyuresmi',
            'deskripsi' => 'Danau wisata terkenal di Garut.',
            'harga_tiket' => 15000,
            'gambar' => 'https://images.unsplash.com/photo-1517840901100-8179e982acb7'
        ]);
    }
}