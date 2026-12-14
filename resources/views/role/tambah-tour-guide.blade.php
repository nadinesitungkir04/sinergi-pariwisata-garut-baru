<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tour Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card border-0 shadow rounded-4">
                <div class="card-body p-5">

                    <h2 class="fw-bold mb-4">Tambah Profil Tour Guide</h2>

                    <form method="POST" action="{{ route('tour-guide.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Guide</label>
                            <input type="text" name="nama_guide" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Bahasa</label>
                            <input type="text" name="bahasa" class="form-control" placeholder="Indonesia, Sunda, Inggris" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kontak</label>
                            <input type="text" name="kontak" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga Jasa</label>
                            <input type="number" name="harga" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pengalaman</label>
                            <input type="text" name="pengalaman" class="form-control" placeholder="Contoh: 3 Tahun" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Upload Foto</label>
                            <input type="file" name="gambar" class="form-control" required>
                        </div>

                        <button class="btn btn-success w-100 py-3 rounded-pill">
                            Tambah Tour Guide
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>