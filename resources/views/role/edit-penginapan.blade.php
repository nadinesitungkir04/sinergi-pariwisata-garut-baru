<!DOCTYPE html>
<html>
<head>
    <title>Edit Penginapan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card border-0 shadow rounded-4">
                <div class="card-body p-5">

                    <h2 class="fw-bold mb-4">Edit Penginapan</h2>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('penginapan.update', $penginapan->id) }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Penginapan</label>
                            <input type="text" name="nama_penginapan" class="form-control" value="{{ $penginapan->nama_penginapan }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" value="{{ $penginapan->lokasi }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga Per Malam</label>
                            <input type="number" name="harga_per_malam" class="form-control" value="{{ $penginapan->harga_per_malam }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Kamar Tersedia</label>
                            <input type="number" name="jumlah_kamar_total" class="form-control" min="1" value="{{ old('jumlah_kamar_total', $penginapan->jumlah_kamar_total) }}" required>
                            <div class="form-text">Isi kapasitas kamar sebelum menerima booking baru.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Fasilitas</label>
                            <textarea name="fasilitas" class="form-control" rows="3" required>{{ $penginapan->fasilitas }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4" required>{{ $penginapan->deskripsi }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Ganti Gambar</label>
                            <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
                        </div>

                        <button class="btn btn-success w-100 py-3 rounded-pill">
                            Update Penginapan
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>