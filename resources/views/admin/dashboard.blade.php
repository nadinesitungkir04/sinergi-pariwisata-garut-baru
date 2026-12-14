<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f8f5;
        }

        .card-dashboard{
            border:none;
            border-radius:25px;
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
        }

    </style>

</head>

<body>

<nav class="navbar navbar-dark bg-success py-3">
    <div class="container-fluid px-5">

        <a class="navbar-brand fw-bold fs-4">
            Admin Sinergi Pariwisata Garut
        </a>

        <a href="/" class="btn btn-light rounded-pill px-4">
            Home
        </a>

    </div>
</nav>

<div class="container py-5">

    <h1 class="fw-bold mb-5">
        Dashboard Admin
    </h1>

    @if(session('success'))

        <div class="alert alert-success rounded-4">
            {{ session('success') }}
        </div>

    @endif

    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <div class="card card-dashboard text-center p-4">
                <h2 class="fw-bold">{{ $totalWisata }}</h2>
                <p>Total Wisata</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-dashboard text-center p-4">
                <h2 class="fw-bold">{{ $totalTiket }}</h2>
                <p>Total Tiket</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-dashboard text-center p-4">
                <h2 class="fw-bold">{{ $totalPenginapan }}</h2>
                <p>Total Penginapan</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-dashboard text-center p-4">
                <h2 class="fw-bold">{{ $totalGuide }}</h2>
                <p>Total Guide</p>
            </div>
        </div>

    </div>

    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <div class="card card-dashboard text-center p-4">
                <h3 class="fw-bold">{{ $totalTransaksiTiket }}</h3>
                <p>Tiket Terjual</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-dashboard text-center p-4">
                <h3 class="fw-bold">{{ $totalBookingPenginapan }}</h3>
                <p>Booking Penginapan</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-dashboard text-center p-4">
                <h3 class="fw-bold">{{ $totalBookingGuide }}</h3>
                <p>Booking Guide</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-dashboard bg-success text-white text-center p-4">
                <h3 class="fw-bold">
                    Rp {{ number_format($totalPendapatan) }}
                </h3>

                <p>Total Pendapatan</p>
            </div>
        </div>

    </div>

    <div class="row g-4 mb-5">

        <div class="col-md-6">
            <div class="card card-dashboard text-center p-4">
                <h2 class="fw-bold text-success">
                    {{ $transaksiLunas }}
                </h2>

                <p>Transaksi Lunas</p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-dashboard text-center p-4">
                <h2 class="fw-bold text-warning">
                    {{ $transaksiPending }}
                </h2>

                <p>Menunggu Konfirmasi</p>
            </div>
        </div>

    </div>

    <div class="card card-dashboard mb-5">

        <div class="card-body p-4">

            <h3 class="fw-bold mb-4">
                Data Pemesanan Tiket
            </h3>

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Tiket</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Bukti</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($pemesanans as $pemesanan)

                    <tr>

                        <td>{{ $pemesanan->nama_pemesan }}</td>

                        <td>{{ $pemesanan->tiket->nama_tiket }}</td>

                        <td>
                            Rp {{ number_format($pemesanan->total_harga) }}
                        </td>

                        <td>

                            @if($pemesanan->status_pembayaran == 'Lunas')

                                <span class="badge bg-success">
                                    Lunas
                                </span>

                            @else

                                <span class="badge bg-warning text-dark">
                                    {{ $pemesanan->status_pembayaran }}
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($pemesanan->bukti_pembayaran)

                                <a href="/bukti_pembayaran/{{ $pemesanan->bukti_pembayaran }}"
                                   target="_blank"
                                   class="btn btn-success btn-sm">

                                    Lihat

                                </a>

                            @else

                                <span class="text-muted">
                                    Belum ada
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($pemesanan->status_pembayaran != 'Lunas')

                                <a href="/admin/konfirmasi/{{ $pemesanan->id }}"
                                   class="btn btn-primary btn-sm">

                                    Konfirmasi

                                </a>

                            @else

                                <span class="text-success fw-bold">
                                    Selesai
                                </span>

                            @endif

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    <div class="card card-dashboard mb-5">

        <div class="card-body p-4">

            <h3 class="fw-bold mb-4">
                Booking Penginapan
            </h3>

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Penginapan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Bukti</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($bookingPenginapans as $booking)

                    <tr>

                        <td>{{ $booking->nama_pemesan }}</td>

                        <td>{{ $booking->penginapan->nama_penginapan }}</td>

                        <td>
                            Rp {{ number_format($booking->total_harga) }}
                        </td>

                        <td>

                            @if($booking->status_pembayaran == 'Lunas')

                                <span class="badge bg-success">
                                    Lunas
                                </span>

                            @else

                                <span class="badge bg-warning text-dark">
                                    {{ $booking->status_pembayaran }}
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($booking->bukti_pembayaran)

                                <a href="/bukti_penginapan/{{ $booking->bukti_pembayaran }}"
                                   target="_blank"
                                   class="btn btn-success btn-sm">

                                    Lihat

                                </a>

                            @else

                                <span class="text-muted">
                                    Belum ada
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($booking->status_pembayaran != 'Lunas')

                                <a href="/admin/konfirmasi-penginapan/{{ $booking->id }}"
                                   class="btn btn-primary btn-sm">

                                    Konfirmasi

                                </a>

                            @else

                                <span class="text-success fw-bold">
                                    Selesai
                                </span>

                            @endif

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    <div class="card card-dashboard">

        <div class="card-body p-4">

            <h3 class="fw-bold mb-4">
                Booking Tour Guide
            </h3>

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Guide</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Bukti</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($bookingTourGuides as $booking)

                    <tr>

                        <td>{{ $booking->nama_pemesan }}</td>

                        <td>{{ $booking->tourGuide->nama_guide }}</td>

                        <td>
                            Rp {{ number_format($booking->total_harga) }}
                        </td>

                        <td>

                            @if($booking->status_pembayaran == 'Lunas')

                                <span class="badge bg-success">
                                    Lunas
                                </span>

                            @else

                                <span class="badge bg-warning text-dark">
                                    {{ $booking->status_pembayaran }}
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($booking->bukti_pembayaran)

                                <a href="/bukti_tour_guide/{{ $booking->bukti_pembayaran }}"
                                   target="_blank"
                                   class="btn btn-success btn-sm">

                                    Lihat

                                </a>

                            @else

                                <span class="text-muted">
                                    Belum ada
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($booking->status_pembayaran != 'Lunas')

                                <a href="/admin/konfirmasi-tour-guide/{{ $booking->id }}"
                                   class="btn btn-primary btn-sm">

                                    Konfirmasi

                                </a>

                            @else

                                <span class="text-success fw-bold">
                                    Selesai
                                </span>

                            @endif

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>