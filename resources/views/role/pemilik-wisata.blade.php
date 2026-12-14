<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Pemilik Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">

<nav class="navbar navbar-dark bg-success py-3">
    <div class="container-fluid px-5">
        <a class="navbar-brand fw-bold fs-4">Dashboard Pemilik Wisata</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-light rounded-pill px-4">Logout</button>
        </form>
    </div>
</nav>

<section class="container-fluid p-0">
    <div class="position-relative">
        <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee"
             style="width:100%; height:330px; object-fit:cover; filter:brightness(55%);">

        <div class="position-absolute top-50 start-0 translate-middle-y text-white px-5">
            <h1 class="fw-bold display-5">Halo, {{ session('user_nama') }}</h1>
            <p class="fs-5">Kelola destinasi wisata yang kamu miliki di Sinergi Pariwisata Garut.</p>
        </div>
    </div>
</section>

<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success rounded-4">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow rounded-4 h-100">
                <div class="card-body p-4">
                    <h4 class="fw-bold">Tambah Destinasi</h4>
                    <p class="text-muted">Tambahkan wisata baru lengkap dengan lokasi, harga tiket, dan gambar.</p>
                    <a href="/pemilik-wisata/tambah" class="btn btn-success rounded-pill px-4">
                        Tambah Wisata
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow rounded-4 h-100">
                <div class="card-body p-4">
                    <h4 class="fw-bold">Lihat Halaman Wisata</h4>
                    <p class="text-muted">Cek tampilan destinasi wisata yang sudah muncul untuk wisatawan.</p>
                    <a href="/wisata" class="btn btn-outline-success rounded-pill px-4">
                        Lihat Wisata
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>