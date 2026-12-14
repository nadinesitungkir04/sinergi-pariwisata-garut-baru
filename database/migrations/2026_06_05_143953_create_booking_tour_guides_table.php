<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_tour_guides', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wisatawan_id')->nullable();
            $table->unsignedBigInteger('tour_guide_id');
            $table->string('nama_pemesan');
            $table->string('email');
            $table->date('tanggal_booking');
            $table->integer('jumlah_orang');
            $table->integer('total_harga');
            $table->text('catatan')->nullable();
            $table->string('status')->default('Menunggu Konfirmasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_tour_guides');
    }
};