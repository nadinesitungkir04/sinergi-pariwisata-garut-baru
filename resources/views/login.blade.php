<!DOCTYPE html>
<html>
<head>
    <title>Login Wisatawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="margin:0; background:#f4f8f5;">

<div class="container-fluid min-vh-100 p-0">
    <div class="row g-0 min-vh-100">

        <div class="col-md-7 d-none d-md-block position-relative">
            <img src="{{ asset('image/banner/login/Pantai-Santolo-Garut.jpg') }}"
                 style="width:100%; height:100vh; object-fit:cover; filter:brightness(70%);">

            <div class="position-absolute top-50 start-0 translate-middle-y text-white px-5">
                <h1 class="fw-bold display-4">Sinergi Pariwisata Garut</h1>
                <p class="fs-5 mt-3">Temukan keindahan Garut dan nikmati pengalaman wisata terbaik.</p>
            </div>

            <div class="position-absolute bottom-0 start-0 m-5 bg-dark bg-opacity-75 text-white px-4 py-3 rounded-4">
                <strong>📍 Garut</strong><br>
                <small>Kota Intan yang menawan</small>
            </div>
        </div>

        <div class="col-md-5 bg-white d-flex align-items-center justify-content-center">
            <div style="width:75%; max-width:460px;">

                <div class="text-center mb-4">
                    <div class="fs-1 text-success">⛰️</div>
                    <h2 class="fw-bold">Login Wisatawan</h2>
                    <p class="text-muted">Masuk ke Sinergi Pariwisata Garut</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('login.proses') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control form-control-lg"
                               placeholder="Masukkan email">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg"
                               placeholder="Masukkan password">
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <input type="checkbox"> <small>Ingat saya</small>
                        </div>
                        <a href="#" class="text-success text-decoration-none">Lupa password?</a>
                    </div>

                    <button class="btn btn-success btn-lg w-100">Login</button>
                </form>

                <div class="text-center my-4 text-muted">atau</div>

                <p class="text-center">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-success fw-bold">Register</a>
                </p>

            </div>
        </div>

    </div>
</div>

</body>
</html>