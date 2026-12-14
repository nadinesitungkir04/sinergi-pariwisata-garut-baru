<!DOCTYPE html>
<html>
<head>
    <title>Booking Tour Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">
<div class="container py-5">
    <div class="card border-0 shadow rounded-4">
        <div class="card-body p-5">

            <h2 class="fw-bold mb-4">Booking Tour Guide</h2>

            <h4>{{ $guide->nama_guide }}</h4>
            <p class="text-success fw-bold">Rp {{ number_format($guide->harga) }} / orang</p>

            <form method="POST" action="{{ route('booking.tourguide.store') }}">
                @csrf

                <input type="hidden" name="tour_guide_id" value="{{ $guide->id }}">

                <input class="form-control mb-3" type="text" name="nama_pemesan" placeholder="Nama Pemesan" value="{{ session('user_nama') }}" required>

                <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>

                <label>Tanggal Booking</label>
                <input class="form-control mb-3" type="date" name="tanggal_booking" required>

                <input class="form-control mb-3" type="number" name="jumlah_orang" min="1" value="1" required>

                <textarea class="form-control mb-4" name="catatan" rows="3" placeholder="Catatan tambahan"></textarea>

                <button class="btn btn-success w-100 rounded-pill py-3">Booking Tour Guide</button>
            </form>

        </div>
    </div>
</div>
</body>
</html>