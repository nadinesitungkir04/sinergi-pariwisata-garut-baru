<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agen_wisatas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_agen');
            $table->string('lokasi');
            $table->string('kontak');
            $table->string('paket_wisata');
            $table->integer('harga_paket');
            $table->string('gambar')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agen_wisatas');
    }
};