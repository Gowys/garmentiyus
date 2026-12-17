# GarmentIYUS

Aplikasi web pemesanan konveksi Mang Iyus. Pelanggan memilih model pakaian, kain, desain dan jumlah per ukuran. Admin mengelola katalog, memeriksa pembayaran dan memperbarui status hingga pesanan selesai.

**[Panduan bergambar pelanggan dan admin](docs/README.md)** · [Instalasi](#instalasi) · [Teknologi](#teknologi) · [Struktur folder](#struktur-folder) · [Rute](#rute) · [Pengujian](#pengujian)

[![Halaman masuk GarmentIYUS](docs/screenshots/c01-login.jpg)](docs/README.md)

## Fitur

| Pelanggan | Admin |
| --- | --- |
| Daftar, masuk, verifikasi email, pulihkan password | Masuk ke dashboard admin dan daftarkan admin tambahan |
| Lihat galeri dan cari kaos, kemeja atau jaket | Tambah produk, ganti foto dan harga, edit kategori, hapus produk |
| Pilih Japan Drill atau Tropical Drill, bordir atau sablon, lalu unggah desain | Tinjau pesanan, ukuran, kain, pelanggan dan file desain |
| Atur jumlah S, M, L dan XL, edit atau hapus pesanan sebelum konfirmasi | Unggah gambar QRIS toko, periksa bukti, terima atau tolak pembayaran |
| Pilih tunai atau QRIS dan pantau pesanan | Kelola produksi, pengiriman dan penyelesaian |

### Alur pesanan

```mermaid
flowchart LR
    A[Daftar atau masuk] --> B[Beranda dan katalog]
    B --> C[Model, kain, desain dan ukuran]
    C --> D[Keranjang]
    D -->|Edit| C
    D --> E{Pembayaran}
    E -->|Tunai| F[Konfirmasi ke toko]
    E -->|QRIS statis| G[Unggah bukti]
    F --> H[Admin memeriksa transaksi]
    G --> H
    H -->|Ditolak| D
    H -->|Diterima| I[Lunas]
    I --> J[Diproduksi] --> K[Dikirim] --> L[Selesai]
```

Setiap pesanan mencatat satu model dengan beberapa ukuran. Server menghitung **harga satuan × jumlah semua ukuran** dan menyimpan harga saat pesanan disimpan. Contoh di panduan bergambar menggunakan dua kemeja ukuran M dan satu ukuran L seharga Rp75.000 per potong. Totalnya Rp225.000. Pilihan kain, bordir dan sablon dicatat tanpa biaya tambahan.

QRIS memakai gambar statis milik toko. Pelanggan memasukkan nominal di aplikasi pembayaran. Admin mencocokkan transaksi masuk sebelum menandainya lunas. Tidak ada integrasi gateway atau konfirmasi otomatis.

## Teknologi

Versi berikut berasal dari lingkungan pengembangan dan [composer.lock](composer.lock). Gunakan PHP CLI 8.2 untuk mengikuti konfigurasi ini.

| Komponen | Versi | Penggunaan |
| --- | --- | --- |
| PHP CLI | 8.2.4 | Artisan dan aplikasi |
| Laravel Framework | 8.83.27 | Routing, Blade, Eloquent, autentikasi sesi |
| Composer | 2.7.7 | Dependensi PHP |
| MariaDB | 10.4.25 | Database lokal dengan driver MySQL |
| XAMPP | 7.4.30 | Paket lokal untuk layanan database. PHP CLI terpisah memakai 8.2.4 |
| Apache | 2.4.54 | Opsional bila memilih Apache sebagai server |
| HeidiSQL | 12.1.0.6537 | Versi pembuat dump lama, opsional |
| Laravel Sanctum / Tinker | 2.15.1 / 2.9.0 | API dan konsol interaktif |
| PHPUnit / FakerPHP | 9.6.19 / 1.23.1 | Pengujian dan data contoh |
| SQLite via PDO | 3.39.2 | Database pengujian di memori |
| Git | 2.43.0.windows.1 | Kontrol versi |
| Chrome | 159.0.8154.59 | Dokumentasi antarmuka |

Frontend menggunakan Blade, HTML, CSS, JavaScript dan font Viga lokal. Halaman memuat `public/css/garment.css` serta `public/js/garment.js` langsung. Node.js 22.22.0 dan npm 11.11.0 tersedia di lingkungan pengembangan dan bersifat opsional.

[package.json](package.json) mencantumkan rentang versi Laravel Mix `^6.0.6`, Axios `^0.21`, Lodash `^4.17.19` dan PostCSS `^8.1.14`. Tidak ada lockfile npm. Jika mengubah sumber di `resources/js` atau `resources/css`, jalankan `npm install` lalu `npm run dev`. Hasil Mix adalah `app.js` dan `app.css` sesuai [webpack.mix.js](webpack.mix.js).

## Instalasi

### Menjalankan proyek yang sudah disiapkan

Nyalakan MySQL di XAMPP. Buka PowerShell di folder yang memiliki file `artisan`.

```powershell
php artisan serve
```

Buka [halaman login](http://127.0.0.1:8000/loginpage) atau [beranda publik](http://127.0.0.1:8000/homepage). Jika Artisan memilih port lain, gunakan alamat yang dicetak terminal. Hentikan server dengan Ctrl+C.

### Instalasi baru dari GitHub

Siapkan PHP 8.2 dengan ekstensi PDO MySQL, mbstring, OpenSSL, fileinfo, tokenizer, XML, DOM dan cURL. Aktifkan PDO SQLite dan GD untuk pengujian. Gunakan Composer 2 dan server MySQL atau MariaDB. Contoh berikut menggunakan PowerShell. Ganti `USERNAME` dengan pemilik repositori.

```powershell
git clone https://github.com/USERNAME/garmentiyus.git
Set-Location garmentiyus
php -v
php -m
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Buat database kosong di HeidiSQL atau klien SQL lain.

```sql
CREATE DATABASE garmentiyus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan konfigurasi lokal di `.env`. Gunakan nama pengguna dan password database milik instalasi sendiri.

```dotenv
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=garmentiyus
DB_USERNAME=root
DB_PASSWORD=
MAIL_MAILER=log
SHOP_EMAIL=shop@example.test
```

```powershell
php artisan config:clear
php artisan migrate
php artisan migrate:status
php artisan serve
```

Migrasi menyiapkan sembilan produk awal. Instalasi baru tidak memerlukan dump pelanggan atau seeder. Akun admin tidak dibuat otomatis. Jika menggunakan database lama, buat cadangan lebih dulu lalu jalankan `php artisan migrate` untuk menambahkan kolom checkout. Hindari `migrate:fresh` pada database yang berisi data.

### Menyiapkan admin pertama

1. Daftar di [halaman registrasi](http://127.0.0.1:8000/registerpage) menggunakan akun milik pengelola.
2. Di database lokal yang benar, ganti alamat contoh pada perintah berikut dengan email yang baru terdaftar. Pastikan hanya satu baris yang cocok.

```sql
SELECT id, name, email, role FROM users WHERE email = 'admin@example.test';
UPDATE users SET role = 'admin' WHERE email = 'admin@example.test' AND role = 'user';
```

3. Keluar lalu masuk kembali. Buka **Dashboard Admin**. Gunakan menu **Daftar akun admin** untuk menambah pengelola berikutnya.
4. Unggah QRIS toko di bagian **QRIS toko** untuk mengaktifkan Non-Cash. Sebelum QRIS tersedia, pelanggan dapat membayar tunai.

### Email dan pemulihan akun

- Pendaftaran biasa menghasilkan peran `user` dan sesi login. Tautan verifikasi dibuat otomatis. Menu akun juga menyediakan kirim ulang. Verifikasi tidak menghalangi penggunaan dashboard.
- Dengan `MAIL_MAILER=log`, cari tautan terbaru yang memuat `/email/verify/` atau `/reset-password/` di `storage/logs/laravel.log`. Untuk verifikasi, gunakan sesi akun yang sama. Untuk reset, buka **Forgot password?** saat keluar lalu salin tautan lengkap beserta parameter email. Tautan reset berlaku 60 menit dan hanya dapat dipakai sekali.
- Untuk pengiriman lewat email sungguhan, atur `MAIL_MAILER=smtp`, host, port, kredensial, enkripsi dan pengirim di `.env`. Jalankan `php artisan config:clear` dan mulai ulang server. `SHOP_EMAIL` ditampilkan sebagai alamat kontak publik di footer.

## Struktur folder

```text
garmentiyus/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php    # Login, registrasi, verifikasi, reset
│   │   │   ├── ShopController.php    # Katalog, pesanan, file, checkout
│   │   │   └── AdminController.php   # Produk, pembayaran, akun admin
│   │   └── Middleware/               # Akses tamu, sesi, CSRF
│   ├── Models/                       # User, Product, Order
│   └── Providers/                    # Gate admin, event, routing
├── bootstrap/                        # Inisialisasi framework
├── config/                           # Database, email, disk, kontak toko
├── database/
│   ├── factories/                    # Data uji
│   ├── migrations/                   # Skema dan katalog awal
│   └── seeders/                      # Seeder bawaan
├── docs/
│   ├── README.md                     # Tur aplikasi per halaman
│   └── screenshots/                  # Gambar demo pelanggan dan admin
├── public/                           # Document root server web
│   ├── assets/images/                # Logo, kain, pakaian dan latar
│   ├── css/                          # garment.css dan Viga
│   ├── img/                          # Ikon layanan SVG
│   └── js/                           # garment.js
├── resources/
│   ├── css/ dan js/                  # Sumber Laravel Mix
│   ├── lang/                         # Terjemahan framework
│   └── views/content/                # Halaman dan komponen Blade
├── routes/                           # web.php, api.php, console.php, channels.php
├── storage/                          # File lokal, sesi, log dan cache
├── tests/                            # Feature dan Unit
├── .env.example                      # Template konfigurasi
├── artisan                           # CLI Laravel
├── composer.json dan composer.lock    # Dependensi PHP
└── package.json dan webpack.mix.js   # Alat build opsional
```

## Rute

Definisi dan middleware selengkapnya ada di [routes/web.php](routes/web.php). Gunakan `php artisan route:list` untuk melihat daftar aktif.

| Akses | Metode dan alamat | Kegunaan |
| --- | --- | --- |
| Publik | `GET /` | Arahkan ke login atau dashboard sesuai sesi |
| Publik | `GET /homepage`, `GET /pesanan?q=jaket` | Beranda, katalog dan pencarian |
| Tamu | `GET/POST /loginpage`, `GET/POST /registerpage` | Masuk dan daftar |
| Tamu | `GET/POST /forgotpasswordpage`, `GET /reset-password/{token}`, `POST /reset-password` | Pulihkan password |
| Akun | `GET /dashboard`, `POST /logout` | Dashboard sesuai peran dan keluar |
| Akun | `GET /email/verify/{id}/{hash}`, `POST /email/verification-notification` | Verifikasi dan kirim ulang |
| Akun | `GET /pesanan-kaos`, `/pesanan-kemeja`, `/pesanan-jaket` | Rancang pakaian |
| Akun | `POST /orders`, `GET /keranjang` | Buat dan lihat daftar pesanan |
| Pemilik atau admin | `GET /keranjang/{order}`, `GET /orders/{order}/edit`, `PATCH/DELETE /orders/{order}` | Detail, edit dan arsip |
| Pemilik atau admin | `GET /orders/{order}/file/{kind}` | Lihat desain atau bukti |
| Pemilik | `POST /orders/{order}/bayar` | Ajukan pembayaran |
| Admin | `POST /products`, `PATCH/DELETE /products/{product}` | Kelola produk |
| Admin | `PATCH /admin/orders/{order}`, `POST /admin/qris`, `POST /admin/accounts` | Proses pesanan, ubah QRIS dan daftarkan admin |

## Data dan penyimpanan

| Tabel | Isi |
| --- | --- |
| `users` | Akun, hash password, waktu verifikasi dan `role` |
| `produk` | Nama, foto, kategori dan harga satuan |
| `pesanan` | Relasi `id_user` dan `id_produk`, kain, desain, tambahan, ukuran, snapshot harga, nominal, metode dan status |
| `password_resets` | Token pemulihan yang disimpan sebagai hash |

Satu pelanggan dan satu produk masing-masing dapat memiliki banyak pesanan. Menghapus pesanan mengisi `deleted_at`. Produk yang masih memiliki riwayat pesanan, termasuk arsip, tidak dapat dihapus. Pelanggan hanya bisa mengubah atau menghapus pesanannya sendiri saat belum dibayar.

| Nilai status | Tampilan dan tindakan |
| --- | --- |
| `pending` / `not paid` | Belum dibayar. Tinjau dan simpan ulang pesanan lama yang belum memiliki harga satuan. |
| `review` | Menunggu konfirmasi. Admin menerima atau mengembalikan ke `not paid`. |
| `paid` | Lunas. Admin memulai produksi. |
| `processing` | Diproduksi. Admin mencatat pengiriman. |
| `deliver` | Dikirim. Admin menyelesaikan pesanan. |
| `finish` | Selesai. |

Unggahan menerima JPG atau PNG hingga 2 MB. Desain, bukti dan QRIS tersimpan di `storage/app/designs`, `storage/app/proofs` dan `storage/app/qris`. Foto katalog ada di `storage/app/public/products`. File disajikan melalui controller. Tautan simbolik `storage:link` tidak diperlukan untuk halaman ini.

## Pengujian

```powershell
php vendor/phpunit/phpunit/phpunit --do-not-cache-result
```

[GarmentTest.php](tests/Feature/GarmentTest.php) menggunakan SQLite di memori dan penyimpanan tiruan. Cakupan meliputi pendaftaran, verifikasi, reset password, batas akses, katalog, perubahan pesanan, harga lama, konfirmasi tunai dan QRIS. Pengujian tidak melakukan transaksi bank.

## Pemecahan masalah

| Gejala | Langkah |
| --- | --- |
| PHP yang aktif berbeda dari XAMPP | Cek `Get-Command php`, `php -v` dan `php --ini`. |
| Database tidak terhubung | Pastikan MySQL aktif, database ada, lalu periksa port dan kredensial di `.env`. |
| Kolom pesanan belum tersedia | Cek `php artisan migrate:status` dan jalankan `php artisan migrate`. |
| Perubahan konfigurasi belum terlihat | Jalankan `php artisan config:clear`, `php artisan view:clear` lalu mulai ulang server. |
| Gambar unggahan gagal disimpan | Periksa izin tulis `storage`, `bootstrap/cache` dan batas unggahan PHP. |
| Non-Cash belum aktif | Unggah QRIS lewat dashboard admin. |

## Privasi

Simpan konfigurasi, dump SQL, log, sesi, bukti pembayaran dan file pelanggan di luar Git. Bagikan [template konfigurasi](.env.example) saja. Gunakan data fiktif untuk screenshot. Sebelum membuat commit periksa `git status --short` dan `git diff --cached --name-only`.

Font Viga disertakan dengan [SIL Open Font License](public/css/OFL.txt).
