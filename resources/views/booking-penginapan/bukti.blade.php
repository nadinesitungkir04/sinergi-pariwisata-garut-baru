<!DOCTYPE html>
<html>
<head>
    <title>Bukti Booking Penginapan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#eef7f0;">

<div class="container py-5">

    <div class="card border-0 shadow rounded-4">

        <div class="card-body p-5">

            <h1 class="fw-bold text-success mb-4">
                Bukti Booking Penginapan
            </h1>

            <p><strong>Kode Booking:</strong> #PGN-{{ $booking->id }}</p>
            <p><strong>Nama:</strong> {{ $booking->nama_pemesan }}</p>
            <p><strong>Penginapan:</strong> {{ $booking->penginapan->nama_penginapan }}</p>
            <p><strong>Check In:</strong> {{ $booking->tanggal_checkin }}</p>
            <p><strong>Check Out:</strong> {{ $booking->tanggal_checkout }}</p>
            <p><strong>Total:</strong> Rp {{ number_format($booking->total_harga) }}</p>

            <p>
                <strong>Status:</strong>

                <span class="badge bg-success">
                    LUNAS
                </span>
            </p>

            <button onclick="window.print()"
                    class="btn btn-success w-100 rounded-pill py-3 mt-4">

                Cetak Bukti Booking

            </button>

        </div>

    </div>

</div>

</body>
</html>