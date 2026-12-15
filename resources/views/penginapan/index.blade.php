<!DOCTYPE html>
<html>
<head>
    <title>Penginapan Garut</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f8f5;
        }   

        .logo-box{
    width:55px;
    height:55px;
    background:rgba(255,255,255,.15);
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

.brand-title{
    font-size:28px;
    font-weight:700;
    line-height:1.1;
}

.nav-subtitle{
    font-size:12px;
    color:#dcedc8;
    letter-spacing:1.5px;
    text-transform:uppercase;
}

.nav-custom{
    color:white !important;
    font-weight:600;
    position:relative;
    transition:.3s;
}

.nav-custom::after{
    content:'';
    width:0%;
    height:3px;
    background:#fff;
    position:absolute;
    left:0;
    bottom:-5px;
    border-radius:10px;
    transition:.3s;
}

.nav-custom:hover{
    color:#dcedc8 !important;
}

.nav-custom:hover::after,
.nav-custom.active::after{
    width:100%;
}

        .custom-navbar{
            background:rgba(0,90,45,.92);
            backdrop-filter:blur(12px);
            box-shadow:0 8px 25px rgba(0,0,0,.15);
        }

        .hero-penginapan{
            min-height:480px;
            background:
                linear-gradient(90deg, rgba(0,0,0,.72), rgba(0,0,0,.38), rgba(0,0,0,.18)),
                url("{{ asset('image/banner/wisatawan/penginapan.jpg') }}");
            background-size:cover;
            background-position:center;
            display:flex;
            align-items:center;
            color:white;
            padding-top:90px;
        }

        .hero-penginapan h1{
            text-shadow:0 6px 22px rgba(0,0,0,.45);
        }

        .hero-penginapan p{
            max-width:760px;
            line-height:1.6;
            text-shadow:0 4px 14px rgba(0,0,0,.4);
        }

        .penginapan-wrapper{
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

        .penginapan-card{
            border:none;
            border-radius:28px;
            overflow:hidden;
            box-shadow:0 14px 32px rgba(0,0,0,.09);
            transition:.3s;
            height:100%;
            background:white;
        }

        .penginapan-card:hover{
            transform:translateY(-8px);
            box-shadow:0 20px 42px rgba(0,0,0,.16);
        }

        .penginapan-card img{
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
            .hero-penginapan{
                min-height:420px;
                padding-top:120px;
            }

            .hero-penginapan h1{
                font-size:42px;
            }

            .penginapan-wrapper{
                margin-top:20px;
            }
        }
    </style>
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar py-3">

    <div class="container-fluid px-5">

        <a class="navbar-brand fw-bold fs-3 d-flex align-items-center gap-3"
           href="/wisatawan">

            <div class="logo-box">
                🌿
            </div>

            <div>

                <div class="brand-title">
                    Sinergi Pariwisata Garut
                </div>

                <small class="nav-subtitle">
                    Smart Tourism Platform
                </small>

            </div>

        </a>

        <button class="navbar-toggler border-0 shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse justify-content-end"
             id="navbarNav">

            <ul class="navbar-nav align-items-lg-center gap-lg-3 mt-3 mt-lg-0">

                <li class="nav-item">
                    <a class="nav-link nav-custom"
                       href="/wisata">
                        Wisata
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-custom active"
                       href="/penginapan">
                        Penginapan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-custom"
                       href="/tour-guide">
                        Tour Guide
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/riwayat-transaksi"
                       class="btn btn-outline-light rounded-pill px-4">
                        Riwayat
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/wisatawan"
                       class="btn btn-light rounded-pill px-4 fw-semibold">
                        Dashboard
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<section class="hero-penginapan">
    <div class="container">

        <span class="badge bg-light text-success rounded-pill px-4 py-2 mb-3">
            Penginapan Wisata
        </span>

        <h1 class="fw-bold display-3">
            Penginapan Garut
        </h1>

        <p class="fs-4 mt-3">
            Temukan penginapan nyaman, modern, dan strategis
            di sekitar destinasi wisata terbaik Kabupaten Garut.
        </p>

    </div>
</section>

<div class="container penginapan-wrapper">

    <div class="section-box text-center">

        <h2 class="fw-bold">
            Pilih Penginapan Terbaik
        </h2>

        <p class="text-muted mb-0">
            Booking penginapan dengan mudah dan cepat langsung dari website.
        </p>
        <a class="btn btn-success rounded-pill px-4 mt-3" href="{{ route('penginapan.rekomendasi') }}">Rekomendasi Penginapan dengan K-Means</a>

    </div>

    <div class="row g-4">

        @foreach($penginapans as $penginapan)

        <div class="col-md-4">

            <div class="card penginapan-card">

                <img src="{{ str_starts_with(ltrim((string) $penginapan->gambar, '/'), 'gambar_penginapan/') ? route('penginapan.gambar', $penginapan->id, false) : $penginapan->gambar }}"
                     class="card-img-top">

                <div class="card-body p-4">

                    <h4 class="fw-bold">
                        {{ $penginapan->nama_penginapan }}
                    </h4>

                    <p class="text-success fw-bold">
                        📍 {{ $penginapan->lokasi }}
                    </p>

                    <p class="text-muted">
                        {{ $penginapan->deskripsi }}
                    </p>

                    <p>
                        <strong>Fasilitas:</strong><br>
                        {{ $penginapan->fasilitas }}
                    </p>

                    <h5 class="fw-bold mb-3">
                        Rp {{ number_format($penginapan->harga_per_malam) }} / malam
                    </h5>

                    <a href="/booking-penginapan/{{ $penginapan->id }}"
                       class="btn btn-success rounded-pill w-100 py-2">
                        Pesan Penginapan
                    </a>

                    @if(session('user_role') == 'pemilik_penginapan' || session('user_role') == 'admin')

                    <div class="d-grid gap-2 mt-2">

                        <a href="/pemilik-penginapan/edit/{{ $penginapan->id }}"
                           class="btn btn-warning rounded-pill">
                            Edit
                        </a>

                        <a href="/pemilik-penginapan/delete/{{ $penginapan->id }}"
                           class="btn btn-danger rounded-pill">
                            Hapus
                        </a>

                    </div>

                    @endif

                </div>

            </div>

        </div>

        @endforeach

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
                        <small class="text-warning">
                            Jelajahi, Nikmati, dan Lestarikan Garut
                        </small>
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