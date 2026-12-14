
# KONTEKS PROJECT SINERGI PARIWISATA GARUT

## 1. Informasi Umum Project

- Nama Project: Sinergi Pariwisata Garut
- Jenis Aplikasi: Sistem Informasi Pariwisata Berbasis Website
- Wilayah: Kabupaten Garut
- Repository: https://github.com/nadinesitungkir04/sinergi-pariwisata-garut-baru
- Branch utama: main
- Arsitektur: Model View Controller (MVC)

Website ini menyediakan layanan informasi destinasi wisata,
pemesanan tiket, booking penginapan, dan booking tour guide
dalam satu sistem. Sistem juga menyediakan pengelolaan data
pariwisata dan konfirmasi pembayaran oleh admin.

## 2. Teknologi yang Digunakan

- Backend: Laravel 12
- Bahasa pemrograman: PHP 8.2+
- Frontend: Blade Template, HTML, CSS, JavaScript
- Dependensi CSS: Tailwind CSS 4
- Build Tool: Vite 7
- HTTP Client Dependency: Axios
- ORM: Laravel Eloquent
- Dependency Manager: Composer dan NPM
- Autentikasi: Session-based Authentication
- Otorisasi: Role Middleware
- Version Control: Git dan GitHub
- Database default .env.example: SQLite
- Database aktual mengikuti konfigurasi .env lokal

## 3. Aktor dan Hak Akses

### 3.1 Wisatawan

- Melakukan registrasi akun.
- Melakukan login dan logout.
- Melihat informasi destinasi wisata.
- Mencari dan memfilter destinasi wisata.
- Melihat daftar tiket wisata.
- Melakukan pemesanan tiket.
- Melihat daftar penginapan.
- Melakukan booking penginapan.
- Melihat daftar tour guide.
- Melakukan booking tour guide.
- Mengunggah bukti pembayaran.
- Melihat riwayat transaksi.
- Melihat e-tiket dan bukti booking
  (akses route masih perlu diperbaiki).

### 3.2 Pemilik Wisata

- Mengakses dashboard pemilik wisata.
- Menambahkan data destinasi wisata.
- Melihat data destinasi wisata.
- Mengubah data destinasi wisata.
- Menghapus data destinasi wisata.
- Mengatur harga tiket destinasi.
- Mengunggah gambar destinasi wisata.

### 3.3 Pemilik Penginapan

- Mengakses dashboard pemilik penginapan.
- Menambahkan data penginapan.
- Melihat data penginapan.
- Mengubah data penginapan.
- Menghapus data penginapan.
- Mengatur harga penginapan per malam.
- Mengelola informasi fasilitas dan deskripsi.
- Mengunggah gambar penginapan.

### 3.4 Tour Guide

- Mengakses dashboard tour guide.
- Menambahkan profil tour guide.
- Melihat informasi tour guide.
- Mengubah profil tour guide.
- Menghapus profil tour guide.
- Mengelola bahasa, kontak, harga, pengalaman,
  deskripsi, dan gambar profil.

### 3.5 Admin

- Mengakses dashboard admin.
- Melihat jumlah destinasi wisata.
- Melihat jumlah tiket.
- Melihat jumlah penginapan.
- Melihat jumlah tour guide.
- Melihat jumlah transaksi.
- Melihat transaksi lunas dan pending.
- Melihat total pendapatan.
- Mengonfirmasi pembayaran tiket.
- Mengonfirmasi pembayaran penginapan.
- Mengonfirmasi pembayaran tour guide.

## 4. Struktur Folder Project

sinergi-pariwisata-garut-baru/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   ├── web.php
│   └── console.php
├── storage/
├── tests/
├── .env
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── vite.config.js
├── README.md
└── konteks.md

Keterangan:

- Controllers: Mengatur request, validasi, dan logika bisnis.
- Models: Mengelola data melalui Eloquent ORM.
- Middleware: Mengatur hak akses berdasarkan role.
- Views: Menyimpan halaman website berbasis Blade.
- Migrations: Mendefinisikan struktur database.
- Seeders: Menyediakan mekanisme pengisian data awal.
- Public: Menyimpan aset yang dapat diakses browser.
- Storage: Menyimpan file aplikasi dan log.
- web.php: Mendefinisikan routing website.
- .env: Menyimpan konfigurasi lokal aplikasi.
- konteks.md: Dokumentasi konteks pengembangan project.

## 5. Daftar Controller

Lokasi: app/Http/Controllers/

| Controller | Tanggung Jawab |
|---|---|
| AuthWisatawanController.php | Registrasi, login, logout, dan redirect berdasarkan role |
| WisataController.php | Daftar, pencarian, filter, dan CRUD destinasi wisata |
| TiketController.php | Menampilkan daftar tiket berdasarkan data wisata |
| PemesananController.php | Pemesanan tiket, pembayaran, riwayat, dan e-tiket |
| PenginapanController.php | Daftar, CRUD penginapan, dan pengelolaan gambar |
| BookingPenginapanController.php | Booking, pembayaran, dan bukti booking penginapan |
| TourGuideController.php | Daftar dan CRUD profil tour guide |
| BookingTourGuideController.php | Booking, pembayaran, dan bukti booking tour guide |
| RiwayatController.php | Menampilkan riwayat tiga jenis transaksi pengguna |
| AdminController.php | Statistik dashboard dan konfirmasi pembayaran |

## 6. Daftar Model Utama

Lokasi: app/Models/

Model yang digunakan oleh controller:

| Model | Fungsi |
|---|---|
| Wisatawan | Menyimpan data akun pengguna dan role |
| Wisata | Menyimpan data destinasi wisata |
| Tiket | Menyimpan data tiket wisata |
| Pemesanan | Menyimpan transaksi pemesanan tiket |
| Penginapan | Menyimpan data penginapan |
| BookingPenginapan | Menyimpan transaksi booking penginapan |
| TourGuide | Menyimpan data profil tour guide |
| BookingTourGuide | Menyimpan transaksi booking tour guide |

## 7. Atribut Data Utama

Atribut berikut berdasarkan field yang digunakan pada
model dan controller, bukan daftar lengkap skema migration.

### 7.1 Wisatawan

- nama
- email
- password
- no_hp
- alamat
- role

### 7.2 Wisata

- nama_wisata
- lokasi
- deskripsi
- harga_tiket
- gambar

### 7.3 Tiket

- nama_tiket
- lokasi
- harga
- stok
- gambar
- deskripsi

### 7.4 Pemesanan

- wisatawan_id
- tiket_id
- nama_pemesan
- email
- jumlah_tiket
- total_harga
- status_pembayaran
- bukti_pembayaran

### 7.5 Penginapan

- nama_penginapan
- lokasi
- harga_per_malam
- fasilitas
- deskripsi
- gambar

### 7.6 BookingPenginapan

- wisatawan_id
- penginapan_id
- nama_pemesan
- email
- tanggal_checkin
- tanggal_checkout
- jumlah_kamar
- total_harga
- metode_pembayaran
- bukti_pembayaran
- status_pembayaran
- status

### 7.7 TourGuide

- nama_guide
- bahasa
- kontak
- harga
- pengalaman
- deskripsi
- gambar

### 7.8 BookingTourGuide

- wisatawan_id
- tour_guide_id
- nama_pemesan
- email
- tanggal_booking
- jumlah_orang
- total_harga
- catatan
- metode_pembayaran
- bukti_pembayaran
- status_pembayaran
- status

## 8. Hubungan Data Utama

Hubungan logis berdasarkan foreign key dan pemanggilan
relasi pada controller:

- Wisatawan 1:N Pemesanan
- Wisatawan 1:N BookingPenginapan
- Wisatawan 1:N BookingTourGuide
- Tiket 1:N Pemesanan
- Penginapan 1:N BookingPenginapan
- TourGuide 1:N BookingTourGuide

Nama relasi Eloquent yang digunakan:

- Pemesanan: tiket
- BookingPenginapan: penginapan
- BookingTourGuide: tourGuide

Constraint dan kardinalitas fisik database perlu
dikonfirmasi kembali melalui file migration.

## 9. Sistem Autentikasi dan Otorisasi

Autentikasi dikelola oleh AuthWisatawanController.

### Registrasi

- Pengguna mengisi data akun.
- Email wajib menggunakan format email yang valid.
- Email tidak boleh duplikat pada tabel wisatawans.
- Password minimal 6 karakter.
- Password disimpan menggunakan Hash::make().
- Pengguna diarahkan ke halaman login setelah registrasi.

### Login

- Sistem mencari akun berdasarkan email.
- Password diperiksa menggunakan Hash::check().
- Jika valid, sistem menyimpan informasi pengguna ke session.
- Pengguna diarahkan ke dashboard sesuai role.
- Jika gagal, sistem menampilkan pesan kesalahan.

### Session yang Digunakan

- user_id
- user_nama
- user_role
- wisatawan_id
- wisatawan_nama

### Redirect Berdasarkan Role

| Role | Halaman Tujuan |
|---|---|
| wisatawan (default) | /wisatawan |
| admin | /admin |
| pemilik_wisata | /pemilik-wisata |
| pemilik_penginapan | /pemilik-penginapan |
| tour_guide | /tour-guide-dashboard |

### Middleware

- Alias middleware: role
- Class: App\Http\Middleware\RoleMiddleware
- Alias didaftarkan pada bootstrap/app.php.
- Route dashboard pengelola dan admin menggunakan
  middleware sesuai role.

### Logout

- Menghapus seluruh data session.
- Mengarahkan pengguna kembali ke halaman login.

## 10. Alur Bisnis Utama

### 10.1 Pengelolaan Destinasi Wisata

- Pemilik wisata melakukan login.
- Sistem membuka dashboard pemilik wisata.
- Pemilik wisata mengisi formulir destinasi.
- Sistem melakukan validasi input.
- Gambar dan informasi destinasi disimpan.
- Destinasi dapat ditampilkan kepada wisatawan.
- Pemilik wisata dapat mengubah dan menghapus data.

### 10.2 Pencarian Destinasi

Pencarian dilakukan berdasarkan:

- Nama wisata.
- Lokasi.
- Deskripsi.

Filter harga pada implementasi saat ini:

- Murah: maksimal Rp25.000.
- Sedang: Rp26.000 sampai Rp50.000.
- Mahal: lebih dari Rp50.000.

### 10.3 Pemesanan Tiket

- Wisatawan memilih tiket.
- Sistem menampilkan formulir pemesanan.
- Wisatawan mengisi informasi pemesan dan jumlah tiket.
- Sistem menghitung total harga.
- Data pemesanan disimpan.
- Sistem membuka halaman pembayaran.
- Wisatawan mengunggah bukti pembayaran.
- Admin melakukan konfirmasi pembayaran.
- Status pembayaran berubah menjadi Lunas.
- Terdapat halaman e-tiket untuk data pemesanan.

Rumus:

total_harga = harga_tiket x jumlah_tiket

Jumlah tiket minimal 1.

### 10.4 Pengelolaan Penginapan

- Pemilik penginapan melakukan login.
- Pemilik penginapan mengisi data penginapan.
- Sistem memvalidasi data dan gambar.
- Data penginapan disimpan.
- Wisatawan dapat melihat daftar penginapan.
- Pemilik penginapan dapat mengubah dan menghapus data.
- Gambar baru tidak wajib ketika melakukan update.

### 10.5 Booking Penginapan

- Wisatawan memilih penginapan.
- Wisatawan mengisi nama, email, tanggal check-in,
  tanggal check-out, dan jumlah kamar.
- Sistem menghitung total harga.
- Sistem menyimpan data booking.
- Wisatawan memilih metode pembayaran.
- Wisatawan mengunggah bukti pembayaran.
- Admin mengonfirmasi pembayaran.
- Terdapat halaman bukti booking penginapan.

Rumus pada source code saat ini:

total_harga = harga_per_malam x jumlah_kamar

Catatan:
Perhitungan saat ini belum memasukkan jumlah malam
berdasarkan selisih tanggal check-in dan check-out.

### 10.6 Pengelolaan Tour Guide

- Tour guide melakukan login.
- Tour guide mengisi informasi profil.
- Sistem memvalidasi data dan gambar.
- Profil disimpan dan ditampilkan kepada wisatawan.
- Profil dapat diubah dan dihapus.

### 10.7 Booking Tour Guide

- Wisatawan memilih tour guide.
- Wisatawan mengisi informasi pemesan.
- Wisatawan menentukan tanggal booking dan jumlah orang.
- Wisatawan dapat menambahkan catatan.
- Sistem menghitung total harga dan menyimpan booking.
- Wisatawan memilih metode pembayaran.
- Wisatawan mengunggah bukti pembayaran.
- Admin melakukan konfirmasi pembayaran.
- Terdapat halaman bukti booking tour guide.

Rumus:

total_harga = harga_guide x jumlah_orang

Jumlah orang minimal 1.

### 10.8 Riwayat Transaksi

RiwayatController mengambil tiga jenis transaksi:

- Pemesanan tiket wisata.
- Booking penginapan.
- Booking tour guide.

Data difilter berdasarkan user_id dari session dan
diurutkan dari transaksi terbaru.

### 10.9 Konfirmasi Pembayaran

- Admin membuka dashboard.
- Admin melihat daftar transaksi.
- Admin melakukan konfirmasi pembayaran.
- Sistem mengubah status pembayaran menjadi Lunas.
- Statistik dashboard dihitung kembali berdasarkan data.

Pembayaran menggunakan mekanisme upload bukti pembayaran
dan konfirmasi manual oleh admin, bukan payment gateway.

## 11. Status Transaksi

### Status Pembayaran

1. Belum Dibayar
2. Menunggu Konfirmasi
3. Lunas

### Status Booking

1. Menunggu Pembayaran
2. Menunggu Konfirmasi
3. Lunas

Gunakan penamaan status tersebut secara konsisten karena
digunakan dalam controller dan perhitungan dashboard.

## 12. Dashboard Admin

Dashboard menampilkan:

- Total destinasi wisata.
- Total tiket.
- Total penginapan.
- Total tour guide.
- Total pemesanan tiket.
- Total booking penginapan.
- Total booking tour guide.
- Jumlah transaksi lunas.
- Jumlah transaksi pending.
- Total pendapatan.
- Daftar transaksi terbaru.

Total pendapatan merupakan penjumlahan total_harga dari
ketiga jenis transaksi dengan status pembayaran Lunas.

Transaksi pending dihitung dari transaksi yang status
pembayarannya bukan Lunas.

## 13. Routing Utama

Lokasi: routes/web.php

### Autentikasi dan Halaman Utama

| Method | Route |
|---|---|
| GET | / |
| GET, POST | /login |
| GET, POST | /register |
| POST | /logout |
| GET | /wisatawan |

### Informasi Pariwisata

| Method | Route |
|---|---|
| GET | /wisata |
| GET | /tiket |
| GET | /penginapan |
| GET | /penginapan/{id}/gambar |
| GET | /tour-guide |

### Pemesanan Tiket

| Method | Route |
|---|---|
| GET | /pemesanan/{id} |
| POST | /pemesanan |
| GET, POST | /pembayaran/{id} |
| GET | /riwayat-pesanan |
| GET | /e-tiket/{id} |

### Booking Penginapan

| Method | Route |
|---|---|
| GET | /booking-penginapan/{id} |
| POST | /booking-penginapan |
| GET, POST | /booking-penginapan/pembayaran/{id} |
| GET | /bukti-booking-penginapan/{id} |

### Booking Tour Guide

| Method | Route |
|---|---|
| GET | /booking-tour-guide/{id} |
| POST | /booking-tour-guide |
| GET, POST | /booking-tour-guide/pembayaran/{id} |
| GET | /bukti-booking-guide/{id} |

### Pemilik Wisata

| Method | Route |
|---|---|
| GET | /pemilik-wisata |
| GET | /pemilik-wisata/tambah |
| POST | /pemilik-wisata/store |
| GET | /pemilik-wisata/edit/{id} |
| POST | /pemilik-wisata/update/{id} |
| GET | /pemilik-wisata/delete/{id} |

### Pemilik Penginapan

| Method | Route |
|---|---|
| GET | /pemilik-penginapan |
| GET | /pemilik-penginapan/tambah |
| POST | /pemilik-penginapan/store |
| GET | /pemilik-penginapan/edit/{id} |
| POST | /pemilik-penginapan/update/{id} |
| GET | /pemilik-penginapan/delete/{id} |

### Tour Guide

| Method | Route |
|---|---|
| GET | /tour-guide-dashboard |
| GET | /tour-guide-dashboard/tambah |
| POST | /tour-guide-dashboard/store |
| GET | /tour-guide-dashboard/edit/{id} |
| POST | /tour-guide-dashboard/update/{id} |
| GET | /tour-guide-dashboard/delete/{id} |

### Admin

| Method | Route |
|---|---|
| GET | /admin |
| GET | /admin/konfirmasi/{id} |
| GET | /admin/konfirmasi-penginapan/{id} |
| GET | /admin/konfirmasi-tour-guide/{id} |

### Riwayat

| Method | Route |
|---|---|
| GET | /riwayat-transaksi |

Catatan:
Terdapat route riwayat-transaksi yang didefinisikan dua kali.
Route riwayat lengkap, e-tiket, dan bukti booking saat ini
berada dalam grup middleware tour_guide.

## 14. Struktur View Utama

Lokasi: resources/views/

- welcome.blade.php
- login.blade.php
- register.blade.php
- wisatawan.blade.php
- wisata/index.blade.php
- tiket/index.blade.php
- penginapan/index.blade.php
- tour-guide/index.blade.php
- pemesanan/create.blade.php
- pemesanan/pembayaran.blade.php
- pemesanan/riwayat.blade.php
- booking-penginapan/create.blade.php
- booking-penginapan/pembayaran.blade.php
- booking-penginapan/bukti.blade.php
- booking-tour-guide/create.blade.php
- booking-tour-guide/pembayaran.blade.php
- booking-tour-guide/bukti.blade.php
- etiket/show.blade.php
- admin/dashboard.blade.php
- role/pemilik-wisata.blade.php
- role/tambah-wisata.blade.php
- role/edit-wisata.blade.php
- role/pemilik-penginapan.blade.php
- role/tambah-penginapan.blade.php
- role/edit-penginapan.blade.php
- role/tour-guide-dashboard.blade.php
- role/tambah-tour-guide.blade.php
- role/edit-tour-guide.blade.php

Daftar tersebut berdasarkan nama view yang dipanggil
pada controller dan route.

## 15. Pengelolaan File dan Gambar

### Lokasi Penyimpanan

| File | Lokasi |
|---|---|
| Gambar wisata | public/gambar_wisata/ |
| Gambar penginapan baru | storage/app/penginapan/ |
| Gambar penginapan lama | public/gambar_penginapan/ |
| Gambar tour guide | public/gambar_guide/ |
| Bukti pembayaran tiket | public/bukti_pembayaran/ |
| Bukti pembayaran penginapan | public/bukti_penginapan/ |
| Bukti pembayaran tour guide | public/bukti_tour_guide/ |

### Gambar Penginapan

- Format: JPG, JPEG, PNG, WEBP, GIF.
- Ukuran maksimal: 2 MB.
- Nama file menggunakan UUID.
- Gambar disimpan melalui method saveImage().
- Database menyimpan referensi /gambar_penginapan/nama_file.
- Gambar ditampilkan melalui route /penginapan/{id}/gambar.
- Sistem memeriksa keberadaan file dan MIME type.
- Gambar lama tetap dapat dibaca dari folder public.

### Bukti Pembayaran

- Format: JPG, JPEG, PNG.
- Ukuran maksimal: 2 MB.
- Nama file menggunakan timestamp dan nama asli file.

## 16. Cara Menjalankan Project

### Persiapan

- PHP 8.2 atau lebih baru.
- Composer.
- Node.js dan NPM.
- Git.
- Database sesuai konfigurasi lokal.
- XAMPP jika menggunakan MySQL melalui XAMPP.

### Instalasi

1. Clone repository:

   git clone https://github.com/nadinesitungkir04/sinergi-pariwisata-garut-baru.git

2. Masuk ke folder project:

   cd sinergi-pariwisata-garut-baru

3. Install dependensi PHP:

   composer install

4. Install dependensi frontend:

   npm install

5. Salin konfigurasi environment pada PowerShell:

   Copy-Item .env.example .env

   Jalankan hanya jika file .env belum tersedia.

6. Generate application key:

   php artisan key:generate

7. Sesuaikan konfigurasi database pada .env.

8. Jalankan migration:

   php artisan migrate

9. Jalankan server Laravel:

   php artisan serve

10. Jalankan Vite pada terminal terpisah:

    npm run dev

11. Buka:

    http://127.0.0.1:8000

Catatan:

- Jangan menjalankan migrate:fresh pada database yang
  sudah berisi data penting.
- Jika menggunakan database kelompok yang sudah tersedia,
  sesuaikan langkah migration dengan kondisi database.
- Data dari database lokal tidak otomatis ikut GitHub.
- Folder upload yang diabaikan Git perlu disalin terpisah.
- Seeder dan kebutuhan data awal perlu diperiksa kembali.

## 17. Kondisi Implementasi Saat Ini

Fitur yang sudah memiliki implementasi pada source code:

- Registrasi dan login multi-role.
- Logout.
- Dashboard berdasarkan role.
- Daftar dan CRUD destinasi wisata.
- Pencarian dan filter destinasi wisata.
- Daftar tiket wisata.
- Pemesanan tiket.
- Daftar dan CRUD penginapan.
- Booking penginapan.
- Pengelolaan gambar penginapan.
- Daftar dan CRUD tour guide.
- Booking tour guide.
- Upload bukti pembayaran.
- Konfirmasi pembayaran oleh admin.
- Statistik dashboard admin.
- Controller riwayat transaksi.
- Controller e-tiket dan bukti booking.

Keberadaan implementasi source code tidak berarti seluruh
fitur sudah lulus pengujian fungsional.

## 18. Catatan Teknis dan Pengembangan Lanjutan

### 18.1 Perhitungan Harga Penginapan

Total booking penginapan belum memasukkan durasi menginap.

Perlu dipertimbangkan rumus:

total_harga = harga_per_malam x jumlah_kamar x jumlah_malam

Validasi tanggal check-out juga perlu diperiksa.

### 18.2 Konsistensi Data Tiket

TiketController mengambil daftar dari model Wisata.

Namun, PemesananController mengambil tiket berdasarkan
model Tiket dan menghitung harga dari atribut harga.

Perlu memastikan hubungan data Wisata dan Tiket konsisten
agar ID dan harga yang digunakan tidak berbeda.

### 18.3 Routing Riwayat dan Bukti Booking

Route riwayat-transaksi didefinisikan lebih dari satu kali.

Route riwayat lengkap, e-tiket, dan bukti booking berada
dalam grup middleware tour_guide.

Perlu diperbaiki agar wisatawan dapat mengakses transaksi
miliknya sesuai hak akses yang benar.

### 18.4 Keamanan CRUD

Route penghapusan data saat ini menggunakan method GET.

Sebaiknya menggunakan method DELETE dengan perlindungan
CSRF dan pemeriksaan otorisasi.

Route konfirmasi pembayaran sebaiknya tidak menggunakan
method GET karena mengubah data transaksi.

### 18.5 Kepemilikan Data

Controller CRUD yang diperiksa mencari data berdasarkan ID
tanpa filter pemilik akun.

Perlu memastikan pemilik wisata, pemilik penginapan, dan
tour guide hanya dapat mengelola data miliknya sendiri.

Akses halaman transaksi juga perlu memeriksa kepemilikan
data berdasarkan pengguna yang sedang login.

### 18.6 Keamanan Registrasi

Validasi role pada registrasi saat ini hanya required.

Perlu membatasi role yang dapat dipilih melalui registrasi
publik dan mencegah pembuatan akun admin tanpa otorisasi.

### 18.7 Validasi dan Kapasitas

Hal yang perlu diperiksa:

- Validasi harga harus berupa angka yang valid.
- Konsistensi validasi ketika tambah dan edit data.
- Ketersediaan tiket dan pengurangan stok.
- Ketersediaan kamar penginapan.
- Ketersediaan jadwal tour guide.
- Rentang tanggal booking.
- Validasi bukti pembayaran sebelum konfirmasi admin.
- Celah filter harga antara Rp25.001 sampai Rp25.999.

### 18.8 Keamanan File

- Bukti pembayaran dapat berisi informasi pribadi.
- Pertimbangkan penyimpanan file bukti di private storage.
- Batasi akses file berdasarkan pengguna dan role.
- Gunakan nama file yang unik dan aman.
- Jangan memasukkan password database atau APP_KEY asli
  ke dalam konteks.md maupun repository.

## 19. Aturan Pengembangan untuk Tim dan AI

Aturan berikut merupakan pedoman pengembangan yang
disarankan untuk menjaga konsistensi project.

- Pelajari source code yang sudah tersedia sebelum
  menambahkan atau mengubah fitur.
- Pertahankan arsitektur MVC.
- Gunakan Laravel 12.
- Gunakan Blade untuk halaman website.
- Pertahankan penamaan controller, model, route,
  dan atribut yang sudah digunakan.
- Jangan mengubah struktur database tanpa alasan jelas.
- Jika diperlukan perubahan database, gunakan migration.
- Jangan menghapus fitur yang sudah berjalan.
- Jangan mengubah hak akses pengguna sembarangan.
- Pertahankan konsistensi tampilan antarmuka.
- Gunakan validasi request pada proses pengelolaan data.
- Gunakan session dan middleware secara konsisten.
- Periksa kepemilikan data sebelum melakukan perubahan.
- Jangan membuat file atau fitur duplikat.
- Jangan membuat ulang seluruh project dari awal.
- Fokus pada file yang berkaitan dengan fitur yang
  sedang dikerjakan.
- Jelaskan file yang ditambahkan atau diubah.
- Berikan kode lengkap untuk file yang perlu diperbarui.
- Sertakan langkah pengujian setelah perubahan.
- Jangan menganggap fitur selesai sebelum diuji.

## 20. Pengelolaan GitHub

Repository:

https://github.com/nadinesitungkir04/sinergi-pariwisata-garut-baru

Branch utama:

main

Mengambil perubahan terbaru:

git pull origin main

Menyimpan perubahan:

git add .
git commit -m "Deskripsi perubahan"
git push origin main

Untuk pengembangan bersama, disarankan setiap anggota
menggunakan branch masing-masing sebelum menggabungkan
perubahan ke branch main.

## 21. Tujuan Dokumentasi Konteks

File konteks.md digunakan sebagai:

- Panduan memahami source code project.
- Dokumentasi teknis untuk anggota kelompok.
- Referensi pengembangan fitur lanjutan.
- Referensi saat memperbaiki bug dan error.
- Panduan menjaga konsistensi struktur codingan.
- Konteks awal ketika menggunakan AI untuk membantu
  pengembangan project.

Dokumentasi harus diperbarui setiap terdapat perubahan
fitur, routing, struktur database, dan aturan bisnis.
