<!DOCTYPE html>
<html>
<head>
    <title>Beli Tiket Wisata</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f8f5;
        }

        .custom-navbar{
            background:rgba(0,90,45,.92);
            backdrop-filter:blur(12px);
            box-shadow:0 8px 25px rgba(0,0,0,.15);
        }

        .hero-tiket{
            min-height:480px;
            background:
                linear-gradient(90deg, rgba(0,0,0,.72), rgba(0,0,0,.38), rgba(0,0,0,.18)),
                url("{{ asset('image/banner/wisatawan/curug.jpg') }}");
            background-size:cover;
            background-position:center;
            display:flex;
            align-items:center;
            color:white;
            padding-top:90px;
        }

        .hero-tiket h1{
            text-shadow:0 6px 22px rgba(0,0,0,.45);
        }

        .hero-tiket p{
            max-width:760px;
            line-height:1.6;
            text-shadow:0 4px 14px rgba(0,0,0,.4);
        }

        .ticket-wrapper{
            margin-top:-65px;
            position:relative;
            z-index:3;
        }

        .section-box{
            background:white;
            border:none;
            border-radius:28px;
            box-shadow:0 15px 35px rgba(0,0,0,.12);
            padding:35px;
            margin-bottom:40px;
        }

        .ticket-card{
            border:none;
            border-radius:28px;
            overflow:hidden;
            box-shadow:0 14px 32px rgba(0,0,0,.09);
            transition:.3s;
            height:100%;
            background:white;
        }

        .ticket-card:hover{
            transform:translateY(-8px);
            box-shadow:0 20px 42px rgba(0,0,0,.16);
        }

        .ticket-card img{
            height:250px;
            object-fit:cover;
        }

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

        @media(max-width:768px){
            .hero-tiket{
                min-height:420px;
                padding-top:120px;
            }

            .hero-tiket h1{
                font-size:42px;
            }

            .ticket-wrapper{
                margin-top:20px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark fixed-top py-3 custom-navbar">
    <div class="container-fluid px-5">
        <a class="navbar-brand fw-bold fs-4" href="/wisatawan">
            🌿 Sinergi Pariwisata Garut
        </a>

        <a href="/wisatawan" class="btn btn-light rounded-pill px-4">
            Dashboard
        </a>
    </div>
</nav>

<section class="hero-tiket">
    <div class="container">
        <span class="badge bg-light text-success rounded-pill px-4 py-2 mb-3">
            Tiket Wisata Online
        </span>

        <h1 class="fw-bold display-3">
            Beli Tiket Wisata
        </h1>

        <p class="fs-4 mt-3">
            Pesan tiket wisata Garut secara online dengan proses mudah,
            cepat, dan bukti pembayaran yang dapat dikonfirmasi admin.
        </p>
    </div>
</section>

<div class="container ticket-wrapper">

    <div class="section-box text-center">
        <h2 class="fw-bold">
            Pilih Tiket Wisata
        </h2>

        <p class="text-muted mb-0">
            Tentukan destinasi favoritmu dan lakukan pemesanan tiket.
        </p>
    </div>

    <div class="row g-4">

        @forelse($tikets as $tiket)

        <div class="col-md-4">
            <div class="card ticket-card">

                <img src="{{ $tiket->gambar }}"
                     class="card-img-top">

                <div class="card-body p-4">

                    <h4 class="fw-bold">
                        {{ $tiket->nama_wisata }}
                    </h4>

                    <p class="text-success fw-bold">
                        📍 {{ $tiket->lokasi }}
                    </p>

                    <p class="text-muted">
                        {{ $tiket->deskripsi }}
                    </p>

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <h5 class="fw-bold text-dark">
                            Rp {{ number_format($tiket->harga_tiket) }}
                        </h5>

                        <span class="badge bg-success rounded-pill px-3 py-2">
                            Tersedia
                        </span>

                    </div>

                    <a href="/pemesanan/{{ $tiket->id }}"
                       class="btn btn-success rounded-pill w-100 py-2">
                        Pesan Tiket
                    </a>

                </div>

            </div>
        </div>

        @empty

        <div class="col-12">
            <div class="alert alert-warning text-center rounded-4">
                Belum ada tiket wisata tersedia.
            </div>
        </div>

        @endforelse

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

</body>
</html>