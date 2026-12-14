<!DOCTYPE html>
<html>
<head>
    <title>Register Wisatawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="margin:0; background:#f4f8f5;">

<div class="container-fluid min-vh-100 p-0">
    <div class="row g-0 min-vh-100">

        <div class="col-md-7 d-none d-md-block position-relative">
            <img src="{{ asset('image/banner/register/papandayan.jpg') }}"
                 style="width:100%; height:100vh; object-fit:cover; filter:brightness(70%);">

            <div class="position-absolute top-50 start-0 translate-middle-y text-white px-5">
                <h1 class="fw-bold display-4">Mulai Jelajahi Garut</h1>
                <p class="fs-5 mt-3">Daftar akun dan nikmati layanan tiket, destinasi, dan penginapan.</p>
            </div>

            <div class="position-absolute bottom-0 start-0 m-5 bg-dark bg-opacity-75 text-white px-4 py-3 rounded-4">
                <strong>🌿 Wisata Garut</strong><br>
                <small>Alam, budaya, dan pengalaman terbaik</small>
            </div>
        </div>

        <div class="col-md-5 bg-white d-flex align-items-center justify-content-center">
            <div style="width:75%; max-width:460px;">

                <div class="text-center mb-4">
                    <div class="fs-1 text-success">🧳</div>
                    <h2 class="fw-bold">Register Wisatawan</h2>
                    <p class="text-muted">Buat akun baru untuk mulai memesan wisata</p>
                </div>

                <form method="POST" action="{{ route('register.proses') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                               placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               placeholder="Masukkan email">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Minimal 6 karakter">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" class="form-control"
                               placeholder="Masukkan nomor HP">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2"
                                  placeholder="Masukkan alamat"></textarea>
                    </div>
                    <div class="mb-3">

                    <label class="form-label">
                        Daftar Sebagai
                    </label>

                    <select name="role" class="form-select" required>

                        <option value="">-- Pilih Role --</option>

                        <option value="wisatawan">
                            Wisatawan
                        </option>

                        <option value="pemilik_wisata">
                            Pemilik Wisata
                        </option>

                        <option value="pemilik_penginapan">
                            Pemilik Penginapan
                        </option>

                        <option value="tour_guide">
                            Tour Guide
                        </option>

                        <option value="admin">
                            Admin
                        </option>

                    </select>

                </div>
                    
                    <button class="btn btn-success w-100 py-2">Register</button>
                </form>

                <p class="mt-4 text-center">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-success fw-bold">Login</a>
                </p>

            </div>
        </div>

    </div>
</div>

</body>
</html> 