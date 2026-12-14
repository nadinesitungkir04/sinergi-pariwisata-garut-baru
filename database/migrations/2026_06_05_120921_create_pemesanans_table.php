<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wisatawan_id')->nullable();
            $table->unsignedBigInteger('tiket_id');
            $table->string('nama_pemesan');
            $table->string('email');
            $table->integer('jumlah_tiket');
            $table->integer('total_harga');
            $table->string('status_pembayaran')->default('Belum Dibayar');
            $table->string('bukti_pembayaran')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};