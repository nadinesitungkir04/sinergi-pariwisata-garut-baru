<!DOCTYPE html>
<html>
<head>
    <title>Tambah Penginapan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card border-0 shadow rounded-4">

                <div class="card-body p-5">

                    <h2 class="fw-bold mb-4">
                        Tambah Penginapan
                    </h2>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('penginapan.store') }}"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Penginapan
                            </label>

                            <input type="text"
                                   name="nama_penginapan"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Lokasi
                            </label>

                            <input type="text"
                                   name="lokasi"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Harga Per Malam
                            </label>

                            <input type="number"
                                   name="harga_per_malam"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Kamar Tersedia</label>
                            <input type="number" name="jumlah_kamar_total" class="form-control" min="1" value="{{ old('jumlah_kamar_total', 1) }}" required>
                            <div class="form-text">Total kamar yang bisa dipesan pada setiap malam.</div>
                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Fasilitas
                            </label>

                            <textarea name="fasilitas"
                                      class="form-control"
                                      rows="3"
                                      required></textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Deskripsi
                            </label>

                            <textarea name="deskripsi"
                                      class="form-control"
                                      rows="4"
                                      required></textarea>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Upload Gambar
                            </label>

                            <input type="file"
                                   name="gambar" accept="image/jpeg,image/png,image/webp,image/gif"
                                   class="form-control"
                                   required>

                        </div>

                        <button class="btn btn-success w-100 py-3 rounded-pill">

                            Tambah Penginapan

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>