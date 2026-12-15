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

            @if ($errors->any())
                <div class="alert alert-danger">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            @endif
            @if ($penginapan->jumlah_kamar_total === null)
                <div class="alert alert-warning">Pemilik belum mengatur stok kamar. Booking belum bisa dilakukan.</div>
            @else
                <div class="alert alert-info">Kapasitas kamar penginapan: {{ $penginapan->jumlah_kamar_total }} kamar.</div>
            @endif
            <form method="POST" action="{{ route('booking.penginapan.store') }}">
                @csrf

                <input type="hidden" name="penginapan_id" value="{{ $penginapan->id }}">

                <input class="form-control mb-3" type="text" name="nama_pemesan" placeholder="Nama Pemesan" value="{{ old('nama_pemesan', session('user_nama')) }}" required>

                <input class="form-control mb-3" type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>

                <label>Check-in</label>
                <input class="form-control mb-3" type="date" name="tanggal_checkin" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_checkin') }}" required>

                <label>Check-out</label>
                <input class="form-control mb-3" type="date" name="tanggal_checkout" value="{{ old('tanggal_checkout') }}" required>

                <input class="form-control mb-4" type="number" name="jumlah_kamar" min="1" value="{{ old('jumlah_kamar', 1) }}" required>

                <div class="d-flex gap-2 align-items-center mb-3">
                    <button type="button" id="btn-periksa" class="btn btn-outline-success">Periksa Ketersediaan</button>
                    <span id="hasil-periksa" aria-live="polite" class="small"></span>
                </div>
                <button class="btn btn-success w-100 rounded-pill py-3" @disabled($penginapan->jumlah_kamar_total === null)>Booking Penginapan</button>
            </form>

        </div>
    </div>
</div>
<script>
document.getElementById('btn-periksa').addEventListener('click', async () => {
    const form = document.querySelector('form');
    const output = document.getElementById('hasil-periksa');
    const params = new URLSearchParams(new FormData(form));
    output.textContent = 'Memeriksa...';
    try {
        const res = await fetch(@json(route('booking.penginapan.periksa')) + '?' + params.toString(), {
            headers: {'Accept': 'application/json'}
        });
        const data = await res.json();
        if (!res.ok) {
            output.textContent = Object.values(data.errors ?? {}).flat().join(', ') || 'Periksa tanggal dan jumlah kamar.';
            return;
        }
        output.textContent = data.tersedia ? '✅ Kamar tersedia (' + data.sisa_minimum + ' kamar tersisa).' : '❌ ' + data.pesan;
    } catch (_) { output.textContent = 'Gagal memeriksa, periksa koneksi server.'; }
});
</script>
</body>
</html>