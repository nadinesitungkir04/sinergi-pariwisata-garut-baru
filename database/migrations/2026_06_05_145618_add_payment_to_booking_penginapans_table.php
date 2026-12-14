<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_penginapans', function (Blueprint $table) {

            $table->string('metode_pembayaran')->nullable();

            $table->string('bukti_pembayaran')->nullable();

            $table->string('status_pembayaran')
                  ->default('Belum Dibayar');

        });
    }

    public function down(): void
    {
        Schema::table('booking_penginapans', function (Blueprint $table) {

            $table->dropColumn([
                'metode_pembayaran',
                'bukti_pembayaran',
                'status_pembayaran'
            ]);

        });
    }
};