<!DOCTYPE html>
<html>
<head>
    <title>Pemesanan Tiket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card border-0 shadow rounded-4">

                <div class="card-body p-5">

                    <h2 class="fw-bold mb-4">
                        Form Pemesanan Tiket
                    </h2>

                    <div class="mb-4">

                        <img src="{{ $tiket->gambar }}"
                             class="img-fluid rounded-4 mb-3"
                             style="height:300px; width:100%; object-fit:cover;">

                        <h4 class="fw-bold">
                            {{ $tiket->nama_tiket }}
                        </h4>

                        <p class="text-success fw-bold">
                            Rp {{ number_format($tiket->harga) }}
                        </p>

                    </div>

                    <form method="POST" action="{{ route('pemesanan.store') }}">

                        @csrf

                        <input type="hidden"
                               name="tiket_id"
                               value="{{ $tiket->id }}">

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Pemesan
                            </label>

                            <input type="text"
                                   name="nama_pemesan"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Jumlah Tiket
                            </label>

                            <input type="number"
                                   name="jumlah_tiket"
                                   class="form-control"
                                   min="1"
                                   value="1"
                                   required>

                        </div>

                        <button class="btn btn-success w-100 py-3 rounded-pill">
                            Lanjut Pembayaran
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>