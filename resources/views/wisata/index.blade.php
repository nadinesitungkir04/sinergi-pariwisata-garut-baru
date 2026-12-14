<!DOCTYPE html>
<html>
<head>
    <title>Destinasi Wisata</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f8f5;
            overflow-x:hidden;
        }

        .custom-navbar{
            background:rgba(0,90,45,.92);
            backdrop-filter:blur(12px);
            box-shadow:0 8px 25px rgba(0,0,0,.15);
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

        .hero-wisata{
            min-height:520px;
            background:
                linear-gradient(90deg, rgba(0,0,0,.72), rgba(0,0,0,.38), rgba(0,0,0,.18)),
                url("{{ asset('image/banner/wisatawan/puncakguha.jpg') }}");
            background-size:cover;
            background-position:center;
            display:flex;
            align-items:center;
            color:white;
            padding-top:100px;
        }

        .hero-wisata h1{
            text-shadow:0 6px 22px rgba(0,0,0,.45);
        }

        .hero-wisata p{
            max-width:760px;
            line-height:1.6;
            text-shadow:0 4px 14px rgba(0,0,0,.4);
        }

        .search-box{
            margin-top:-70px;
            position:relative;
            z-index:3;
            border:none;
            border-radius:30px;
            box-shadow:0 15px 35px rgba(0,0,0,.12);
        }

        .wisata-card{
            border:none;
            border-radius:28px;
            overflow:hidden;
            box-shadow:0 14px 32px rgba(0,0,0,.09);
            transition:.3s;
            height:100%;
            background:white;
        }

        .wisata-card:hover{
            transform:translateY(-8px);
            box-shadow:0 20px 42px rgba(0,0,0,.16);
        }

        .wisata-card img{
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

            .hero-wisata{
                min-height:430px;
                padding-top:130px;
            }

            .hero-wisata h1{
                font-size:42px;
            }

            .search-box{
                margin-top:20px;
            }

            .brand-title{
                font-size:22px;
            }

            .logo-box{
                width:48px;
                height:48px;
                font-size:24px;
            }

        }

    </style>
</head>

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
                    <a class="nav-link nav-custom active"
                       href="/wisata">
                        Wisata
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-custom"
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

<section class="hero-wisata">

    <div class="container">

        <span class="badge bg-light text-success rounded-pill px-4 py-2 mb-3">
            Eksplorasi Destinasi
        </span>

        <h1 class="fw-bold display-3">
            Destinasi Wisata Garut
        </h1>

        <p class="fs-4 mt-3">
            Jelajahi tempat wisata terbaik di Garut, mulai dari wisata alam,
            budaya, hingga destinasi keluarga yang cocok untuk liburanmu.
        </p>

    </div>

</section>

<div class="container">

    <div class="card search-box mb-5">

        <div class="card-body p-4">

            <form method="GET" action="/wisata" class="row g-3">

                <div class="col-md-7">

                    <input type="text"
                           name="search"
                           class="form-control form-control-lg rounded-pill px-4"
                           placeholder="Cari wisata, lokasi, atau deskripsi..."
                           value="{{ request('search') }}">

                </div>

                <div class="col-md-3">

                    <select name="harga"
                            class="form-control form-control-lg rounded-pill px-4">

                        <option value="">Semua Harga</option>

                        <option value="murah"
                            {{ request('harga') == 'murah' ? 'selected' : '' }}>
                            Murah ≤ 25.000
                        </option>

                        <option value="sedang"
                            {{ request('harga') == 'sedang' ? 'selected' : '' }}>
                            Sedang 26.000 - 50.000
                        </option>

                        <option value="mahal"
                            {{ request('harga') == 'mahal' ? 'selected' : '' }}>
                            Mahal > 50.000
                        </option>

                    </select>

                </div>

                <div class="col-md-2 d-grid">

                    <button class="btn btn-success btn-lg rounded-pill">
                        Cari
                    </button>

                </div>

            </form>

        </div>

    </div>

    <div class="row g-4 py-4">

        @forelse($wisatas as $wisata)

        <div class="col-md-4">

            <div class="card wisata-card">

                <img src="{{ $wisata->gambar }}"
                     class="card-img-top">

                <div class="card-body p-4">

                    <h4 class="fw-bold">
                        {{ $wisata->nama_wisata }}
                    </h4>

                    <p class="text-success fw-bold">
                        📍 {{ $wisata->lokasi }}
                    </p>

                    <p class="text-muted">
                        {{ $wisata->deskripsi }}
                    </p>

                    <h5 class="fw-bold mb-3">
                        Rp {{ number_format($wisata->harga_tiket) }}
                    </h5>

                    <div class="d-grid gap-2">

                        <a href="/pemesanan/{{ $wisata->id }}"
                           class="btn btn-success rounded-pill">
                            Pesan Tiket
                        </a>

                        @if(session('user_role') == 'pemilik_wisata' || session('user_role') == 'admin')

                            <a href="/pemilik-wisata/edit/{{ $wisata->id }}"
                               class="btn btn-warning rounded-pill">
                                Edit
                            </a>

                            <a href="/pemilik-wisata/delete/{{ $wisata->id }}"
                               class="btn btn-danger rounded-pill">
                                Hapus
                            </a>

                        @endif

                    </div>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">

            <div class="alert alert-warning text-center rounded-4">
                Data wisata tidak ditemukan.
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
                        <h2 class="fw-bold mb-0">
                            Sinergi Pariwisata Garut
                        </h2>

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

                <h4 class="footer-title">
                    Menu Utama
                </h4>

                <ul class="footer-menu">
                    <li><a href="/wisata">Wisata</a></li>
                    <li><a href="/penginapan">Penginapan</a></li>
                    <li><a href="/tour-guide">Tour Guide</a></li>
                    <li><a href="/riwayat-transaksi">Riwayat</a></li>
                </ul>

            </div>

            <div class="col-lg-2">

                <h4 class="footer-title">
                    Tim Developer
                </h4>

                <ul class="footer-menu">
                    <li>Sabit Mugni</li>
                    <li>Sheva Ditrie</li>
                    <li>Nadine Korintia</li>
                    <li>Nazma Nabilla</li>
                </ul>

            </div>

            <div class="col-lg-4">

                <div class="contact-box">

                    <h4 class="footer-title mb-4">
                        Kontak Kami
                    </h4>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>