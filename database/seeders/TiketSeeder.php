<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tiket;

class TiketSeeder extends Seeder
{
    public function run(): void
    {
        Tiket::create([
            'nama_tiket' => 'Tiket Gunung Papandayan',
            'lokasi' => 'Cisurupan, Garut',
            'harga' => 35000,
            'stok' => 100,
            'gambar' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee',
            'deskripsi' => 'Tiket masuk wisata Gunung Papandayan.'
        ]);

        Tiket::create([
            'nama_tiket' => 'Tiket Pantai Santolo',
            'lokasi' => 'Pameungpeuk, Garut',
            'harga' => 20000,
            'stok' => 100,
            'gambar' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e',
            'deskripsi' => 'Tiket masuk wisata Pantai Santolo.'
        ]);

        Tiket::create([
            'nama_tiket' => 'Tiket Situ Bagendit',
            'lokasi' => 'Banyuresmi, Garut',
            'harga' => 15000,
            'stok' => 100,
            'gambar' => 'https://images.unsplash.com/photo-1517840901100-8179e982acb7',
            'deskripsi' => 'Tiket masuk wisata Situ Bagendit.'
        ]);
    }
}