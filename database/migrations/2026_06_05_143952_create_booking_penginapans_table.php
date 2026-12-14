<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_penginapans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wisatawan_id')->nullable();
            $table->unsignedBigInteger('penginapan_id');
            $table->string('nama_pemesan');
            $table->string('email');
            $table->date('tanggal_checkin');
            $table->date('tanggal_checkout');
            $table->integer('jumlah_kamar');
            $table->integer('total_harga');
            $table->string('status')->default('Menunggu Konfirmasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_penginapans');
    }
};