<!DOCTYPE html>
<html>
<head>
    <title>E-Tiket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#eef7f0;">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card border-0 shadow rounded-4">

                <div class="card-body p-5">

                    <div class="text-center mb-4">

                        <h1 class="fw-bold text-success">
                            E-TIKET
                        </h1>

                        <p class="text-muted">
                            Sinergi Pariwisata Garut
                        </p>

                    </div>

                    <hr>

                    <div class="mb-3">
                        <strong>Kode Tiket :</strong>
                        #ETK-{{ $pemesanan->id }}
                    </div>

                    <div class="mb-3">
                        <strong>Nama :</strong>
                        {{ $pemesanan->nama_pemesan }}
                    </div>

                    <div class="mb-3">
                        <strong>Tiket :</strong>
                        {{ $pemesanan->tiket->nama_tiket }}
                    </div>

                    <div class="mb-3">
                        <strong>Jumlah :</strong>
                        {{ $pemesanan->jumlah }}
                    </div>

                    <div class="mb-3">
                        <strong>Total :</strong>
                        Rp {{ number_format($pemesanan->total_harga) }}
                    </div>

                    <div class="mb-4">
                        <strong>Status :</strong>

                        <span class="badge bg-success">
                            LUNAS
                        </span>
                    </div>

                    <button onclick="window.print()"
                            class="btn btn-success w-100 rounded-pill py-3">

                        Cetak E-Tiket

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>