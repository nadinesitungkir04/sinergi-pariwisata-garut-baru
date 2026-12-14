<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran Penginapan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card border-0 shadow rounded-4">

                <div class="card-body p-5">

                    <h2 class="fw-bold mb-4">
                        Pembayaran Penginapan
                    </h2>

                    <div class="mb-4">

                        <h4>
                            {{ $booking->penginapan->nama_penginapan }}
                        </h4>

                        <p class="text-muted mb-1">
                            Nama Pemesan :
                            {{ $booking->nama_pemesan }}
                        </p>

                        <p class="text-muted mb-1">
                            Jumlah Kamar :
                            {{ $booking->jumlah_kamar }}
                        </p>

                        <h3 class="fw-bold text-success mt-3">
                            Rp {{ number_format($booking->total_harga) }}
                        </h3>

                    </div>

                    <div class="alert alert-success rounded-4">

                        Transfer ke:
                        <br><br>

                        <strong>
                            BCA - 1234567890
                        </strong>

                        <br>

                        a/n Sinergi Pariwisata Garut

                    </div>

                    <form method="POST"
                          action="{{ route('booking.penginapan.upload', $booking->id) }}"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Metode Pembayaran
                            </label>

                            <select name="metode_pembayaran"
                                    class="form-control"
                                    required>

                                <option value="">
                                    Pilih Metode
                                </option>

                                <option value="Transfer Bank">
                                    Transfer Bank
                                </option>

                                <option value="E-Wallet">
                                    E-Wallet
                                </option>

                            </select>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Upload Bukti Pembayaran
                            </label>

                            <input type="file"
                                   name="bukti_pembayaran"
                                   class="form-control"
                                   required>

                        </div>

                        <button class="btn btn-success w-100 py-3 rounded-pill">

                            Kirim Bukti Pembayaran

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>