<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penginapan;

class PenginapanSeeder extends Seeder
{
    public function run(): void
    {
        Penginapan::create([
            'nama_penginapan' => 'Hotel Cipanas Garut',
            'lokasi' => 'Tarogong Kaler, Garut',
            'harga_per_malam' => 375000,
            'fasilitas' => 'Kolam air panas, WiFi, parkir, restoran',
            'gambar' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945',
            'deskripsi' => 'Penginapan nyaman dekat kawasan wisata Cipanas Garut.'
        ]);

        Penginapan::create([
            'nama_penginapan' => 'Villa Darajat Pass',
            'lokasi' => 'Samarang, Garut',
            'harga_per_malam' => 500000,
            'fasilitas' => 'Villa keluarga, pemandangan alam, kolam renang',
            'gambar' => 'https://images.unsplash.com/photo-1518780664697-55e3ad937233',
            'deskripsi' => 'Villa dengan suasana pegunungan dan udara sejuk.'
        ]);

        Penginapan::create([
            'nama_penginapan' => 'Santolo Beach Inn',
            'lokasi' => 'Pameungpeuk, Garut',
            'harga_per_malam' => 300000,
            'fasilitas' => 'Dekat pantai, kamar AC, parkir',
            'gambar' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85',
            'deskripsi' => 'Penginapan dekat Pantai Santolo untuk liburan keluarga.'
        ]);
    }
}