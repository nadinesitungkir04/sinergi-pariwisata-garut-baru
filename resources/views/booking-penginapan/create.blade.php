<!DOCTYPE html>
<html>
<head>
    <title>Booking Penginapan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">
<div class="container py-5">
    <div class="card border-0 shadow rounded-4">
        <div class="card-body p-5">

            <h2 class="fw-bold mb-4">Booking Penginapan</h2>

            <h4>{{ $penginapan->nama_penginapan }}</h4>
            <p class="text-success fw-bold">Rp {{ number_format($penginapan->harga_per_malam) }} / malam</p>

            <form method="POST" action="{{ route('booking.penginapan.store') }}">
                @csrf

                <input type="hidden" name="penginapan_id" value="{{ $penginapan->id }}">

                <input class="form-control mb-3" type="text" name="nama_pemesan" placeholder="Nama Pemesan" value="{{ session('user_nama') }}" required>

                <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>

                <label>Check-in</label>
                <input class="form-control mb-3" type="date" name="tanggal_checkin" required>

                <label>Check-out</label>
                <input class="form-control mb-3" type="date" name="tanggal_checkout" required>

                <input class="form-control mb-4" type="number" name="jumlah_kamar" min="1" value="1" required>

                <button class="btn btn-success w-100 rounded-pill py-3">Booking Penginapan</button>
            </form>

        </div>
    </div>
</div>
</body>
</html>