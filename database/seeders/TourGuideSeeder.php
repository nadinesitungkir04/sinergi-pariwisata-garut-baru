<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TourGuide;

class TourGuideSeeder extends Seeder
{
    public function run(): void
    {
        TourGuide::create([
            'nama_guide' => 'Rina Mulyani',
            'bahasa' => 'Indonesia, Sunda',
            'kontak' => '081234567890',
            'harga' => 150000,
            'pengalaman' => '3 Tahun',
            'gambar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330',
            'deskripsi' => 'Tour guide ramah untuk wisata alam dan budaya Garut.'
        ]);

        TourGuide::create([
            'nama_guide' => 'Dedi Suryana',
            'bahasa' => 'Indonesia, Sunda',
            'kontak' => '082112345678',
            'harga' => 175000,
            'pengalaman' => '5 Tahun',
            'gambar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e',
            'deskripsi' => 'Berpengalaman mendampingi wisatawan ke Papandayan dan Darajat.'
        ]);

        TourGuide::create([
            'nama_guide' => 'Tika Lestari',
            'bahasa' => 'Indonesia, Inggris',
            'kontak' => '083812345678',
            'harga' => 200000,
            'pengalaman' => '4 Tahun',
            'gambar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80',
            'deskripsi' => 'Cocok untuk wisatawan lokal maupun mancanegara.'
        ]);
    }
}