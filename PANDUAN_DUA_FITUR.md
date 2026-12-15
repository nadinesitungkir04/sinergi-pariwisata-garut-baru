# Penambahan UC-04 K-Means dan UC-06 Ketersediaan Kamar

Paket ini berisi **source code asli dari ZIP pengguna yang sudah ditambahkan dua fitur**. Belum diuji terhadap database `sipgar-baru` pengguna karena database tidak ikut diunggah.

## 1. Penting sebelum menjalankan
- **Backup folder Laravel lama dan ekspor database `sipgar-baru`** di phpMyAdmin.
- ZIP ini **tidak berisi** folder `vendor`, `.env`, maupun database MySQL.
- Sesuaikan `.env` di PC sendiri: `DB_CONNECTION=mysql`, `DB_DATABASE=sipgar-baru` dan kredensial lokal. Jangan bagikan `.env`.
- Periksa data penginapan **Kampung Sumber Alam Garut**: pada screenshot `harga_per_malam = 585`; bila maksud Rp585.000, koreksi secara manual menjadi `585000`. Kode **tidak** mengubah data harga.

## 2. Instalasi
Dari terminal VS Code pada direktori proyek hasil ekstrak:

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Jika sudah punya `.env` dari proyek lama, pakai konfigurasi database lokal tersebut, **jangan ganti APP_KEY di aplikasi lama yang sedang digunakan**.
Sebelum `php artisan migrate`, backup database dan pastikan perintah menggunakan database yang benar.

## 3. Atur jumlah kamar
- Masuk sebagai **Pemilik Penginapan**.
- Buka **Edit Penginapan** untuk empat penginapan yang sudah ada; isi **Jumlah Kamar Tersedia**.
- Untuk penginapan baru, formulir Tambah Penginapan sudah menyediakan kolom tersebut.
- Saat stok masih NULL, booking penginapan akan ditolak (aman dari overselling).

## 4. Booking dan periksa kamar
- Buka katalog `/penginapan` lalu klik **Pesan Penginapan**.
- Pilih tanggal check-in dan check-out, serta jumlah kamar.
- Klik **Periksa Ketersediaan** (cek awal dengan GET).
- Saat tombol **Booking Penginapan** ditekan, server **memeriksa ulang di dalam transaksi dengan lock** sebelum menyimpan.
- Hanya malam dari check-in sampai **sebelum** check-out dihitung.
- Harga total = `harga_per_malam × jumlah_malam × jumlah_kamar`.
- Booking berstatus selain `Dibatalkan`, `Batal`, dan `Ditolak` akan memakai stok (termasuk yang masih menunggu pembayaran). Untuk produksi, tambahkan aturan waktu kedaluwarsa booking pending.

## 5. Latih Machine Learning K-Means
Pastikan Python tersedia:

```powershell
py -m pip install -r ml/requirements.txt
php artisan penginapan:export-ml
py ml/train_kmeans.py
```

- Perintah ekspor membuat `storage/app/ml/penginapan.csv` dari tabel `penginapans`.
- Python menghasilkan `storage/app/ml/model_kmeans.json` dengan pusat cluster dan label tiap penginapan.
- Buka `/rekomendasi-penginapan?anggaran=500000&fasilitas=wifi`.
- Hasil wajib memiliki Wi-Fi dan harga ≤ Rp500.000. K-Means dipakai untuk menentukan cluster dan memprioritaskan urutan rekomendasi.
- Jalankan ekspor + training ulang ketika data penginapan berubah. Sebelum dilatih, halaman tetap menampilkan filter biasa dengan **peringatan jelas bahwa ML belum aktif**.
- Dataset empat penginapan sangat kecil. Silhouette Score hanya bersifat indikatif. Untuk laporan penelitian, tambah data dan evaluasi Elbow serta Silhouette secara benar.

## 6. File yang diubah/ditambah
- `database/migrations/2026_12_15_000001_add_jumlah_kamar_total_to_penginapans.php`
- `app/Models/Penginapan.php`, `app/Models/BookingPenginapan.php`
- `app/Http/Controllers/PenginapanController.php`, `BookingPenginapanController.php`, `RekomendasiPenginapanController.php`
- `app/Services/KetersediaanKamarService.php`, `RekomendasiKMeansService.php`
- `app/Console/Commands/ExportPenginapanML.php`
- `ml/train_kmeans.py`, `ml/requirements.txt`
- `routes/web.php`
- `resources/views/role/tambah-penginapan.blade.php`, `edit-penginapan.blade.php`
- `resources/views/booking-penginapan/create.blade.php`
- `resources/views/penginapan/index.blade.php`, `rekomendasi.blade.php`

**Catatan**: Fitur pembayaran asli dipertahankan; hasil lokal harus diuji manual dengan MySQL aplikasi. Kode cek kamar bukan Machine Learning.
