<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran Tiket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card border-0 shadow rounded-4">

                <div class="card-body p-5">

                    <h2 class="fw-bold mb-4">
                        Pembayaran Tiket
                    </h2>

                    <div class="mb-4">

                        <h4 class="fw-bold">
                            {{ $pemesanan->tiket->nama_tiket }}
                        </h4>

                        <p class="mb-1">
                            Nama Pemesan:
                            <strong>{{ $pemesanan->nama_pemesan }}</strong>
                        </p>

                        <p class="mb-1">
                            Jumlah Tiket:
                            <strong>{{ $pemesanan->jumlah_tiket }}</strong>
                        </p>

                        <p class="mb-3">
                            Total Pembayaran:
                            <strong class="text-success">
                                Rp {{ number_format($pemesanan->total_harga) }}
                            </strong>
                        </p>

                    </div>

                    <div class="alert alert-success rounded-4">

                        <h5 class="fw-bold">
                            Transfer Pembayaran
                        </h5>

                        <p class="mb-1">
                            Bank BCA
                        </p>

                        <h4 class="fw-bold">
                            1234567890
                        </h4>

                        <p class="mb-0">
                            a.n Sinergi Pariwisata Garut
                        </p>

                    </div>

                    <form method="POST"
                          action="{{ route('pembayaran.upload', $pemesanan->id) }}"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-4">

                            <label class="form-label fw-bold">
                                Upload Bukti Pembayaran
                            </label>

                            <input type="file"
                                   name="bukti_pembayaran"
                                   class="form-control"
                                   required>

                        </div>

                        <button class="btn btn-success w-100 py-3 rounded-pill">
                            Upload Bukti Pembayaran
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>