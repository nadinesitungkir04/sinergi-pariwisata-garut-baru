<!DOCTYPE html>
<html>
<head>
    <title>Edit Wisata</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card border-0 shadow rounded-4">

                <div class="card-body p-5">

                    <h2 class="fw-bold mb-4">
                        Edit Destinasi Wisata
                    </h2>

                    <form method="POST"
                          action="{{ route('wisata.update', $wisata->id) }}"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Wisata
                            </label>

                            <input type="text"
                                   name="nama_wisata"
                                   class="form-control"
                                   value="{{ $wisata->nama_wisata }}"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Lokasi
                            </label>

                            <input type="text"
                                   name="lokasi"
                                   class="form-control"
                                   value="{{ $wisata->lokasi }}"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Deskripsi
                            </label>

                            <textarea name="deskripsi"
                                      class="form-control"
                                      rows="4"
                                      required>{{ $wisata->deskripsi }}</textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Harga Tiket
                            </label>

                            <input type="number"
                                   name="harga_tiket"
                                   class="form-control"
                                   value="{{ $wisata->harga_tiket }}"
                                   required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Upload Gambar Baru
                            </label>

                            <input type="file"
                                   name="gambar"
                                   class="form-control">

                        </div>

                        <button class="btn btn-success w-100 py-3 rounded-pill">

                            Update Wisata

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>