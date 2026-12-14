<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Tour Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">

<nav class="navbar navbar-dark bg-success py-3">
    <div class="container-fluid px-5">
        <a class="navbar-brand fw-bold fs-4">Dashboard Tour Guide</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-light rounded-pill px-4">Logout</button>
        </form>
    </div>
</nav>

<section class="container-fluid p-0">
    <div class="position-relative">
        <img src="https://images.unsplash.com/photo-1522199710521-72d69614c702"
             style="width:100%; height:330px; object-fit:cover; filter:brightness(55%);">

        <div class="position-absolute top-50 start-0 translate-middle-y text-white px-5">
            <h1 class="fw-bold display-5">Halo, {{ session('user_nama') }}</h1>
            <p class="fs-5">Kelola profil tour guide kamu agar bisa ditemukan wisatawan.</p>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card border-0 shadow rounded-4 h-100">
                <div class="card-body p-4">
                    <h4 class="fw-bold">Tambah Profil Guide</h4>
                    <p class="text-muted">Isi nama, bahasa, kontak, harga, pengalaman, dan foto profil.</p>
                    <a href="/tour-guide-dashboard/tambah" class="btn btn-success rounded-pill px-4">
                        Tambah Profil
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow rounded-4 h-100">
                <div class="card-body p-4">
                    <h4 class="fw-bold">Lihat Tour Guide</h4>
                    <p class="text-muted">Cek profil guide yang tampil di halaman wisatawan.</p>
                    <a href="/tour-guide" class="btn btn-outline-success rounded-pill px-4">
                        Lihat Halaman
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>