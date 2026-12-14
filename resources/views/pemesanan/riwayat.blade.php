<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">

<nav class="navbar navbar-dark bg-success py-3">
    <div class="container-fluid px-5">
        <a class="navbar-brand fw-bold fs-4">Sinergi Pariwisata Garut</a>
        <a href="/wisatawan" class="btn btn-light rounded-pill px-4">Dashboard</a>
    </div>
</nav>

<div class="container py-5">
    <h1 class="fw-bold mb-4">Riwayat Pesanan Tiket</h1>

    <div class="card border-0 shadow rounded-4">
        <div class="card-body p-4">

            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Tiket</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Bukti Bayar</th>
                        <th>E-Tiket</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pemesanans as $pemesanan)
                    <tr>
                        <td>{{ $pemesanan->tiket->nama_tiket }}</td>
                        <td>{{ $pemesanan->jumlah_tiket }}</td>
                        <td>Rp {{ number_format($pemesanan->total_harga) }}</td>

                        <td>
                            @if($pemesanan->status_pembayaran == 'Lunas')
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    {{ $pemesanan->status_pembayaran }}
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($pemesanan->bukti_pembayaran)
                                <a href="/bukti_pembayaran/{{ $pemesanan->bukti_pembayaran }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill">
                                    Lihat Bukti
                                </a>
                            @else
                                <span class="text-muted">Belum ada</span>
                            @endif
                        </td>

                        <td>
                            @if($pemesanan->status_pembayaran == 'Lunas')
                                <a href="/e-tiket/{{ $pemesanan->id }}" class="btn btn-sm btn-success rounded-pill">
                                    Lihat E-Tiket
                                </a>
                            @else
                                <span class="text-muted">Belum tersedia</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada pesanan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>

</body>
</html>