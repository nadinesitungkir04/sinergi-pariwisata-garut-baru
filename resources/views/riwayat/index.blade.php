<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">

<nav class="navbar navbar-dark bg-success py-3">
    <div class="container-fluid px-5">
        <a class="navbar-brand fw-bold fs-4">Riwayat Transaksi</a>
        <a href="/wisatawan" class="btn btn-light rounded-pill px-4">Dashboard</a>
    </div>
</nav>

<div class="container py-5">

    <h2 class="fw-bold mb-4">Riwayat Tiket</h2>
    <div class="card border-0 shadow rounded-4 mb-5">
        <div class="card-body p-4">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Tiket</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>E-Tiket</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pemesanans as $pemesanan)
                    <tr>
                        <td>{{ $pemesanan->tiket->nama_tiket }}</td>
                        <td>{{ $pemesanan->jumlah_tiket }}</td>
                        <td>Rp {{ number_format($pemesanan->total_harga) }}</td>
                        <td>{{ $pemesanan->status_pembayaran }}</td>
                        <td>
                            @if($pemesanan->status_pembayaran == 'Lunas')
                                <a href="/e-tiket/{{ $pemesanan->id }}" class="btn btn-success btn-sm rounded-pill">Lihat</a>
                            @else
                                <span class="text-muted">Belum tersedia</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada transaksi tiket.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <h2 class="fw-bold mb-4">Riwayat Penginapan</h2>
    <div class="card border-0 shadow rounded-4 mb-5">
        <div class="card-body p-4">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Penginapan</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Bukti Booking</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookingPenginapans as $booking)
                    <tr>
                        <td>{{ $booking->penginapan->nama_penginapan }}</td>
                        <td>{{ $booking->tanggal_checkin }}</td>
                        <td>{{ $booking->tanggal_checkout }}</td>
                        <td>Rp {{ number_format($booking->total_harga) }}</td>
                        <td>{{ $booking->status_pembayaran }}</td>
                        <td>
                            @if($booking->status_pembayaran == 'Lunas')
                                <a href="/bukti-booking-penginapan/{{ $booking->id }}" class="btn btn-success btn-sm rounded-pill">Lihat</a>
                            @else
                                <span class="text-muted">Belum tersedia</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada booking penginapan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <h2 class="fw-bold mb-4">Riwayat Tour Guide</h2>
    <div class="card border-0 shadow rounded-4">
        <div class="card-body p-4">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Tour Guide</th>
                        <th>Tanggal</th>
                        <th>Jumlah Orang</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Bukti Booking</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookingTourGuides as $booking)
                    <tr>
                        <td>{{ $booking->tourGuide->nama_guide }}</td>
                        <td>{{ $booking->tanggal_booking }}</td>
                        <td>{{ $booking->jumlah_orang }}</td>
                        <td>Rp {{ number_format($booking->total_harga) }}</td>
                        <td>{{ $booking->status_pembayaran }}</td>
                        <td>
                            @if($booking->status_pembayaran == 'Lunas')
                                <a href="/bukti-booking-guide/{{ $booking->id }}" class="btn btn-success btn-sm rounded-pill">Lihat</a>
                            @else
                                <span class="text-muted">Belum tersedia</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada booking tour guide.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<footer class="footer-premium text-white mt-5">
    <div class="container-fluid px-5 py-5">
        <div class="row gy-5 align-items-start">

            <div class="col-lg-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="footer-logo me-3">🌄</div>
                    <div>
                        <h2 class="fw-bold mb-0">Sinergi Pariwisata Garut</h2>
                        <small class="text-warning">Jelajahi, Nikmati, dan Lestarikan Garut</small>
                    </div>
                </div>

                <p class="footer-desc mt-4">
                    Platform digital wisata modern untuk mempermudah pemesanan tiket wisata,
                    penginapan, dan tour guide di Kabupaten Garut.
                </p>

                <div class="d-flex gap-3 mt-4">
                    <div class="social-icon">📸</div>
                    <div class="social-icon">📘</div>
                    <div class="social-icon">▶️</div>
                    <div class="social-icon">💬</div>
                </div>
            </div>

            <div class="col-lg-2">
                <h4 class="footer-title">Menu Utama</h4>
                <ul class="footer-menu">
                    <li><a href="/wisata">Wisata</a></li>
                    <li><a href="/penginapan">Penginapan</a></li>
                    <li><a href="/tour-guide">Tour Guide</a></li>
                    <li><a href="/riwayat-transaksi">Riwayat</a></li>
                </ul>
            </div>

            <div class="col-lg-2">
                <h4 class="footer-title">Tim Developer</h4>
                <ul class="footer-menu">
                    <li>Sabit Mugni</li>
                    <li>Sheva Ditrie</li>
                    <li>Nadine Korintia</li>
                    <li>Nazma Nabilla</li>
                </ul>
            </div>

            <div class="col-lg-4">
                <div class="contact-box">
                    <h4 class="footer-title mb-4">Kontak Kami</h4>
                    <p>📍 Garut, Jawa Barat</p>
                    <p>📞 +62 812-3456-7890</p>
                    <p>✉️ info@sinergigarut.com</p>
                    <p>🕒 Senin - Minggu | 06.00 - 00.00 WIB</p>
                </div>
            </div>

        </div>

        <hr class="footer-line">

        <div class="text-center pt-3">
            <p class="mb-0 footer-copy">
                © 2025 Sinergi Pariwisata Garut — Smart Tourism Platform
            </p>
        </div>
    </div>
</footer>

<style>
.footer-premium{
    width:100%;
    background:
    linear-gradient(rgba(0,90,40,.92), rgba(0,70,30,.95)),
    url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?q=80&w=1400&auto=format&fit=crop');
    background-size:cover;
    background-position:center;
    border-radius:40px 40px 0 0;
    overflow:hidden;
}
.footer-logo{
    width:70px;
    height:70px;
    background:rgba(255,255,255,.15);
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:35px;
}
.footer-desc{
    color:#e8f5e9;
    line-height:1.8;
    font-size:17px;
}
.footer-title{
    font-weight:700;
    margin-bottom:25px;
    position:relative;
}
.footer-title::after{
    content:'';
    width:50px;
    height:4px;
    background:#8bc34a;
    position:absolute;
    left:0;
    bottom:-10px;
    border-radius:10px;
}
.footer-menu{
    list-style:none;
    padding:0;
}
.footer-menu li{
    margin-bottom:16px;
    color:white;
}
.footer-menu a{
    text-decoration:none;
    color:white;
}
.social-icon{
    width:55px;
    height:55px;
    background:rgba(255,255,255,.15);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
}
.contact-box{
    background:rgba(255,255,255,.12);
    padding:35px;
    border-radius:25px;
}
.footer-line{
    border-color:rgba(255,255,255,.2);
    margin-top:50px;
}
.footer-copy{
    color:#dcedc8;
}
</style>

</body>
</html>