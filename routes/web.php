<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthWisatawanController;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PenginapanController;
use App\Http\Controllers\TourGuideController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingPenginapanController;
use App\Http\Controllers\BookingTourGuideController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\RekomendasiPenginapanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthWisatawanController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthWisatawanController::class, 'login'])->name('login.proses');

Route::get('/register', [AuthWisatawanController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthWisatawanController::class, 'register'])->name('register.proses');

Route::post('/logout', [AuthWisatawanController::class, 'logout'])->name('logout');

Route::get('/wisatawan', function () {
    return view('wisatawan');
})->name('wisatawan');

Route::get('/wisata', [WisataController::class, 'index'])->name('wisata.index');
Route::get('/tiket', [TiketController::class, 'index'])->name('tiket.index');
Route::get('/penginapan', [PenginapanController::class, 'index'])->name('penginapan.index');
Route::get('/rekomendasi-penginapan', [RekomendasiPenginapanController::class, 'index'])->name('penginapan.rekomendasi');
Route::get('/penginapan/{id}/gambar', [PenginapanController::class, 'image'])->whereNumber('id')->name('penginapan.gambar');
Route::get('/tour-guide', [TourGuideController::class, 'index'])->name('tour-guide.index');

Route::get('/pemesanan/{id}', [PemesananController::class, 'create'])->name('pemesanan.create');
Route::post('/pemesanan', [PemesananController::class, 'store'])->name('pemesanan.store');
Route::get('/pembayaran/{id}', [PemesananController::class, 'pembayaran'])->name('pembayaran.show');
Route::post('/pembayaran/{id}', [PemesananController::class, 'uploadBukti'])->name('pembayaran.upload');
Route::get('/riwayat-pesanan', [PemesananController::class, 'riwayat'])->name('pemesanan.riwayat');

Route::get('/booking-penginapan/pembayaran/{id}', [BookingPenginapanController::class, 'pembayaran'])->name('booking.penginapan.pembayaran');
Route::post('/booking-penginapan/pembayaran/{id}', [BookingPenginapanController::class, 'uploadBukti'])->name('booking.penginapan.upload');
Route::get('/booking-penginapan/periksa-ketersediaan', [BookingPenginapanController::class, 'periksa'])->name('booking.penginapan.periksa');
Route::get('/booking-penginapan/{id}', [BookingPenginapanController::class, 'create'])->name('booking.penginapan.create');
Route::post('/booking-penginapan', [BookingPenginapanController::class, 'store'])->name('booking.penginapan.store');

Route::get('/booking-tour-guide/pembayaran/{id}', [BookingTourGuideController::class, 'pembayaran'])->name('booking.tourguide.pembayaran');
Route::post('/booking-tour-guide/pembayaran/{id}', [BookingTourGuideController::class, 'uploadBukti'])->name('booking.tourguide.upload');
Route::get('/booking-tour-guide/{id}', [BookingTourGuideController::class, 'create'])->name('booking.tourguide.create');
Route::post('/booking-tour-guide', [BookingTourGuideController::class, 'store'])->name('booking.tourguide.store');

Route::get('/riwayat-transaksi', function () {
    return view('pemesanan.riwayat');
});

Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/konfirmasi/{id}', [AdminController::class, 'konfirmasi'])->name('admin.konfirmasi');
    Route::get('/admin/konfirmasi-penginapan/{id}', [AdminController::class, 'konfirmasiPenginapan']);
    Route::get('/admin/konfirmasi-tour-guide/{id}', [AdminController::class, 'konfirmasiTourGuide']);
});

Route::middleware(['role:pemilik_wisata'])->group(function () {
    Route::get('/pemilik-wisata', function () {
        return view('role.pemilik-wisata');
    });

    Route::get('/pemilik-wisata/tambah', function () {
        return view('role.tambah-wisata');
    });

    Route::post('/pemilik-wisata/store', [WisataController::class, 'store'])->name('wisata.store');

    Route::get('/pemilik-wisata/edit/{id}', [WisataController::class, 'edit']);
    Route::post('/pemilik-wisata/update/{id}', [WisataController::class, 'update'])->name('wisata.update');
    Route::get('/pemilik-wisata/delete/{id}', [WisataController::class, 'delete'])->name('wisata.delete');
});

Route::middleware(['role:pemilik_penginapan'])->group(function () {
    Route::get('/pemilik-penginapan', function () {
        return view('role.pemilik-penginapan');
    });

    Route::get('/pemilik-penginapan/tambah', function () {
        return view('role.tambah-penginapan');
    });

    Route::post('/pemilik-penginapan/store', [PenginapanController::class, 'store'])->name('penginapan.store');

    Route::get('/pemilik-penginapan/edit/{id}', [PenginapanController::class, 'edit']);
    Route::post('/pemilik-penginapan/update/{id}', [PenginapanController::class, 'update'])->name('penginapan.update');
    Route::get('/pemilik-penginapan/delete/{id}', [PenginapanController::class, 'delete'])->name('penginapan.delete');
});

Route::middleware(['role:tour_guide'])->group(function () {
    Route::get('/tour-guide-dashboard', function () {
        return view('role.tour-guide-dashboard');
    });

    Route::get('/tour-guide-dashboard/tambah', function () {
        return view('role.tambah-tour-guide');
    });

    Route::post('/tour-guide-dashboard/store', [TourGuideController::class, 'store'])->name('tour-guide.store');

    Route::get('/tour-guide-dashboard/edit/{id}', [TourGuideController::class, 'edit']);
    Route::post('/tour-guide-dashboard/update/{id}', [TourGuideController::class, 'update'])->name('tourguide.update');
    Route::get('/tour-guide-dashboard/delete/{id}', [TourGuideController::class, 'delete'])->name('tourguide.delete');

    Route::get('/e-tiket/{id}',
        [PemesananController::class, 'etiket']
    )->name('etiket');

    Route::get('/bukti-booking-penginapan/{id}',
        [BookingPenginapanController::class, 'bukti']
    )->name('booking.penginapan.bukti');

    Route::get('/bukti-booking-guide/{id}',
        [BookingTourGuideController::class, 'bukti']
    )->name('booking.guide.bukti');

    

Route::get('/riwayat-transaksi',
    [RiwayatController::class, 'index']
)->name('riwayat.transaksi');

});