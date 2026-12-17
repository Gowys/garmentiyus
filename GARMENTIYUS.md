# GarmentIYUS

## Menjalankan di XAMPP

Nyalakan MySQL. Dari folder yang berisi `artisan`, jalankan perintah berikut di PowerShell.

```powershell
php artisan serve
```

Buka [Login](http://127.0.0.1:8000/loginpage) atau [HomePage](http://127.0.0.1:8000/homepage).
CSS, JavaScript, font Viga, dan gambar tersedia secara lokal di `public`.

Jika memasang ulang dari SQL tahun 2024, impor dump ke database kosong terlebih dahulu.
Sesuaikan koneksi MySQL di `.env` dan jalankan `php artisan migrate` sekali.
Database lokal yang sudah dimigrasikan tidak perlu diimpor ulang.

## Akun

Pendaftaran umum membuat akun pelanggan. Setelah masuk, pelanggan melihat HomePage di `/dashboard`.
Admin melihat manajemen produk, pesanan, QRIS dan pendaftaran admin baru.

Untuk memulihkan akun, pilih **Forgot password?** dan masukkan email yang terdaftar.
Pada konfigurasi lokal `MAIL_MAILER=log`, cari tautan terbaru yang memuat `/reset-password/` di
`storage/logs/laravel.log`. Buka tautan lengkap beserta parameter email. Tautan berlaku 60 menit dan hanya bisa digunakan sekali.
Tautan verifikasi akun baru memuat `/email/verify/`. Buka saat masuk dengan akun yang sama.
Pengiriman ke kotak masuk membutuhkan SMTP yang dikonfigurasi.

## Pemesanan dan pembayaran

1. Tekan **Pesan Sekarang** dan pilih Kaos, Kemeja atau Jaket.
2. Pilih kain dan model. Tambahkan bordir, sablon atau gambar desain jika diperlukan. Isi jumlah S, M, L dan XL.
3. Periksa total di keranjang. Harga dihitung dari harga satuan produk dikali jumlah potong. Kain, bordir dan sablon belum memiliki tarif tambahan di data sumber.
4. Pilih **Cash** atau **Non - Cash**. Untuk QRIS statis, admin perlu mengunggah gambar asli lewat **Dashboard Admin → QRIS**. Pelanggan memasukkan nominal yang tertera, membayar, lalu mengunggah bukti.
5. Admin mencocokkan bukti dengan transaksi masuk atau menerima uang tunai sebelum memilih **Konfirmasi lunas**. Bukti yang ditolak dapat dikirim ulang. Setelah lunas, lanjutkan tahap produksi, pengiriman dan penyelesaian.

Pesanan dapat diubah atau dihapus sebelum dikonfirmasi untuk pembayaran. Pesanan lama yang belum memiliki harga satuan perlu ditinjau dan disimpan ulang agar jumlah potong tidak terbaca sebagai nominal rupiah.
Produk yang memiliki riwayat pesanan dilindungi dari penghapusan berantai.

Harga produk lama mengikuti database. Harga awal Kaos Polo Rp30.000 dan empat model jaket Rp100.000 mengikuti contoh desain dan dapat diganti admin.
