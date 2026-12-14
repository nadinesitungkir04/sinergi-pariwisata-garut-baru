<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Wisatawan</title>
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

        .hero-dashboard{
            min-height:620px;
            background:
                linear-gradient(90deg, rgba(0,0,0,.75), rgba(0,0,0,.42), rgba(0,0,0,.18)),
                url("{{ asset('image/banner/wisatawan/cikuray.jpg') }}");
            background-size:cover;
            background-position:center;
            display:flex;
            align-items:center;
            color:white;
            padding-top:90px;
        }

        .hero-content{
            max-width:950px;
        }

        .hero-content h1{
            text-shadow:0 6px 22px rgba(0,0,0,.45);
        }

        .hero-content p{
            max-width:850px;
            line-height:1.6;
            text-shadow:0 4px 14px rgba(0,0,0,.4);
        }

        .service-section{
            margin-top:-80px;
            position:relative;
            z-index:3;
        }

        .feature-card{
            border:none;
            border-radius:28px;
            overflow:hidden;
            box-shadow:0 15px 35px rgba(0,0,0,.12);
            transition:.3s;
            height:100%;
            background:white;
        }

        .feature-card:hover{
            transform:translateY(-8px);
            box-shadow:0 20px 45px rgba(0,0,0,.18);
        }

        .feature-card img{
            width:100%;
            height:220px;
            object-fit:cover;
        }

        .feature-card .card-body{
            min-height:210px;
        }

        .section-title{
            font-weight:800;
            color:#123524;
        }

        .quick-box{
            background:white;
            border-radius:28px;
            box-shadow:0 15px 35px rgba(0,0,0,.1);
            padding:35px;
            margin-bottom:40px;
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
            .hero-dashboard{
                min-height:560px;
                padding-top:120px;
            }

            .hero-content h1{
                font-size:40px;
            }

            .hero-content p{
                font-size:18px !important;
            }

            .service-section{
                margin-top:0;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top py-3 custom-navbar">
    <div class="container-fluid px-5">
        <a class="navbar-brand fw-bold fs-4" href="/wisatawan">
            🌿 Sinergi Pariwisata Garut
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-light rounded-pill px-4">
                Logout
            </button>
        </form>
    </div>
</nav>

<section class="hero-dashboard">
    <div class="container hero-content">

        <span class="badge bg-light text-success rounded-pill px-4 py-2 mb-3">
            Smart Tourism Platform Garut
        </span>

        <h1 class="fw-bold display-3">
            Selamat Datang, {{ session('wisatawan_nama') }}
        </h1>

        <p class="fs-4 mt-3 mb-4">
            Jelajahi destinasi wisata, pesan tiket, booking penginapan,
            dan temukan tour guide terbaik untuk perjalananmu di Garut.
        </p>

        <div class="d-flex gap-3 flex-wrap">
            <a href="/wisata" class="btn btn-success btn-lg rounded-pill px-5">
                Jelajahi Wisata
            </a>

        <a href="/riwayat-transaksi"
        class="btn btn-outline-success rounded-pill px-5 py-3">
            Lihat Riwayat Transaksi
        </a>
        </div>

    </div>
</section>

<div class="container py-5 service-section">

    <div class="quick-box text-center">
        <h2 class="section-title">
            Layanan Wisata Garut
        </h2>

        <p class="text-muted mb-0">
            Pilih layanan sesuai kebutuhan perjalanan wisata kamu.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card feature-card">
                <img src="{{ asset('image/banner/wisatawan/balong.jpg') }}">

                <div class="card-body p-4">
                    <h5 class="fw-bold">Destinasi Wisata</h5>

                    <p class="text-muted">
                        Lihat daftar tempat wisata populer di Garut.
                    </p>

                    <a href="/wisata" class="btn btn-success rounded-pill px-4">
                        Lihat
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card feature-card">
                <img src="{{ asset('image/banner/wisatawan/curug.jpg') }}">

                <div class="card-body p-4">
                    <h5 class="fw-bold">Beli Tiket</h5>

                    <p class="text-muted">
                        Pesan tiket wisata secara online dengan mudah.
                    </p>

                    <a href="/tiket" class="btn btn-success rounded-pill px-4">
                        Pesan
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card feature-card">
                <img src="{{ asset('image/banner/wisatawan/penginapan.jpg') }}">

                <div class="card-body p-4">
                    <h5 class="fw-bold">Penginapan</h5>

                    <p class="text-muted">
                        Cari penginapan nyaman di sekitar destinasi.
                    </p>

                    <a href="/penginapan" class="btn btn-success rounded-pill px-4">
                        Cari
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card feature-card">
                <img src="{{ asset('image/banner/wisatawan/tourguide.jpg') }}">

                <div class="card-body p-4">
                    <h5 class="fw-bold">Tour Guide</h5>

                    <p class="text-muted">
                        Temukan pemandu wisata terbaik di Garut.
                    </p>

                    <a href="/tour-guide" class="btn btn-success rounded-pill px-4">
                        Lihat
                    </a>
                </div>
            </div>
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

</body>
</html>