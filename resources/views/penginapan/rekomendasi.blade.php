<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Rekomendasi Penginapan | Sinergi Pariwisata Garut</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f4f8f5} .nav-hijau{background:#076338}
        .card{border:0;border-radius:20px;overflow:hidden;box-shadow:0 8px 25px #0001;height:100%}
        .foto{height:210px;object-fit:cover} .btn-hijau{background:#198754;color:white}
    </style>
</head>
<body>
<nav class="navbar navbar-dark nav-hijau py-3"><div class="container">
    <a href="{{ route('penginapan.index') }}" class="navbar-brand fw-bold">🌿 Sinergi Pariwisata Garut</a>
    <a href="{{ route('penginapan.index') }}" class="btn btn-outline-light btn-sm">Kembali ke Penginapan</a>
</div></nav>
<main class="container py-5">
    <h1 class="fw-bold mb-2">Rekomendasi Penginapan</h1>
    <p class="text-muted">Pilih harga per malam dan fasilitas, lalu cari penginapan yang sesuai.</p>
    <div class="card p-4 mb-4">
        <form method="GET" action="{{ route('penginapan.rekomendasi') }}" class="row g-3 align-items-end">
            <div class="col-md-5"><label class="form-label">Anggaran maksimal per malam (Rp)</label>
                <input class="form-control" type="number" name="anggaran" min="1" value="{{ $anggaran }}" required></div>
            <div class="col-md-5"><label class="form-label">Fasilitas wajib</label>
                <select name="fasilitas" class="form-select">
                    @foreach(['wifi'=>'Wi-Fi','ac'=>'AC','kolam_renang'=>'Kolam Renang','parkir'=>'Parkir','restoran'=>'Restoran'] as $key=>$label)
                        <option value="{{ $key }}" @selected($fasilitas===$key)>{{ $label }}</option>
                    @endforeach
                </select></div>
            <div class="col-md-2"><button class="btn btn-success w-100">Cari</button></div>
        </form>
    </div>
    @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="alert {{ $modelAktif ? 'alert-success' : 'alert-warning' }}">{{ $pesanModel }}</div>
    <h2 class="fs-4 mb-3">Hasil Penginapan ({{ $penginapans->count() }})</h2>
    <div class="row g-4">
        @forelse ($penginapans as $penginapan)
            <div class="col-md-4"><div class="card">
                <img class="foto w-100" alt="Foto penginapan" src="{{ str_starts_with(ltrim((string)$penginapan->gambar, '/'), 'gambar_penginapan/') ? route('penginapan.gambar', $penginapan->id) : $penginapan->gambar }}">
                <div class="card-body p-4">
                    <h5 class="fw-bold">{{ $penginapan->nama_penginapan }}</h5>
                    <p class="text-success">📍 {{ $penginapan->lokasi }}</p>
                    <p class="text-muted">{{ $penginapan->deskripsi }}</p>
                    <p><strong>Fasilitas:</strong> {{ $penginapan->fasilitas }}</p>
                    <h5>Rp {{ number_format($penginapan->harga_per_malam,0,',','.') }} / malam</h5>
                    @if ($modelAktif) <p class="small text-muted">Cluster K-Means: {{ $penginapan->cluster_kmeans }}</p> @endif
                    <a class="btn btn-success w-100 rounded-pill" href="{{ route('booking.penginapan.create', $penginapan->id) }}">Pesan Penginapan</a>
                </div>
            </div></div>
        @empty
            <div class="col"><div class="alert alert-info">Belum ada penginapan yang memenuhi anggaran dan fasilitas pilihan.</div></div>
        @endforelse
    </div>
</main>
</body>
</html>
