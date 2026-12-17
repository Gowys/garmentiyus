<a id="atas"></a>

# GarmentIYUS · Panduan bergambar

[← README utama](../README.md) · [Pelanggan](#akun-pelanggan) · [Admin](#dashboard-admin)

43 tangkapan layar penuh dari Chrome. Semua akun dan transaksi di sini adalah contoh dari database sementara. Gambar QRIS dan bukti pembayaran menggunakan tanda DEMO. Klik gambar untuk membuka ukuran asli.

| Peran | Langkah |
| --- | --- |
| Pelanggan | [Akun](#akun-pelanggan) → [Katalog](#katalog-pelanggan) → [Tunai](#pembayaran-tunai) atau [QRIS](#pembayaran-qris) → [Status pesanan](#c23) |
| Admin | [Produk dan QRIS](#dashboard-admin) → [Pembayaran dan produksi](#pembayaran-dan-produksi) → [Edit dan arsip](#perubahan-pesanan-oleh-admin) |

Ikuti pesanan **1** untuk alur tunai dan pesanan **2** untuk alur QRIS. Contoh edit dan hapus di akhir menggunakan sesi terpisah.

## Akun pelanggan

<a id="c01"></a>

### C01 · Masuk

Gunakan email dan password akun pelanggan. Pilih **Daftar disini** jika belum memiliki akun.

[![Masuk](screenshots/c01-login.jpg)](screenshots/c01-login.jpg)

<a id="c02"></a>

### C02 · Daftar akun

Isi nama, email dan password minimal delapan karakter. Pendaftaran umum membuat akun pelanggan.

[![Daftar akun](screenshots/c02-register.jpg)](screenshots/c02-register.jpg)

<a id="c03"></a>

### C03 · Dashboard pelanggan

Setelah masuk, pelanggan melihat HomePage. Tombol **Pesan Sekarang** membuka katalog.

[![Dashboard pelanggan](screenshots/c03-home.jpg)](screenshots/c03-home.jpg)

<a id="c04"></a>

### C04 · Menu akun

Klik ikon akun untuk membuka dashboard, melihat pesanan, mengirim ulang verifikasi atau keluar.

[![Menu akun](screenshots/c04-akun.jpg)](screenshots/c04-akun.jpg)

<a id="c05"></a>

### C05 · Email terverifikasi

Setelah tautan dibuka dalam sesi akun yang sama, pesan verifikasi muncul di bawah foto beranda.

[![Email terverifikasi](screenshots/c05-verifikasi.jpg)](screenshots/c05-verifikasi.jpg)

<a id="c06"></a>

### C06 · Lupa password

Pilih **Forgot password?** lalu masukkan alamat email akun.

[![Lupa password](screenshots/c06-lupa.jpg)](screenshots/c06-lupa.jpg)

<a id="c07"></a>

### C07 · Permintaan reset diterima

Aplikasi menampilkan pesan umum. Gunakan tautan terbaru dari email atau log lokal.

[![Permintaan reset diterima](screenshots/c07-tautan.jpg)](screenshots/c07-tautan.jpg)

<a id="c08"></a>

### C08 · Password baru

Isi password baru dan konfirmasinya. Token pemulihan tidak ditampilkan di gambar.

[![Password baru](screenshots/c08-reset.jpg)](screenshots/c08-reset.jpg)

<a id="c09"></a>

### C09 · Masuk kembali

Gunakan password baru setelah pesan berhasil muncul.

[![Masuk kembali](screenshots/c09-reset-sukses.jpg)](screenshots/c09-reset-sukses.jpg)

## Katalog pelanggan

<a id="c10"></a>

### C10 · Keranjang kosong

Pelanggan baru dapat memulai dari tombol **Pesan Sekarang**.

[![Keranjang kosong](screenshots/c10-kosong.jpg)](screenshots/c10-kosong.jpg)

<a id="c11"></a>

### C11 · Kategori produk

Pilih Kaos, Kemeja atau Jaket. Kartu kategori menampilkan harga terendah produk yang tersedia.

[![Kategori produk](screenshots/c11-katalog.jpg)](screenshots/c11-katalog.jpg)

<a id="c12"></a>

### C12 · Hasil pencarian

Contoh pencarian kata **jaket** dari kolom pencarian di bagian atas.

[![Hasil pencarian](screenshots/c12-cari.jpg)](screenshots/c12-cari.jpg)

<a id="c13"></a>

### C13 · Konfigurasi kaos

Pilih jenis kain, model lengan atau polo, opsi sablon dan jumlah per ukuran. Contoh ini hanya memperlihatkan pilihan.

[![Konfigurasi kaos](screenshots/c13-kaos.jpg)](screenshots/c13-kaos.jpg)

## Pembayaran tunai

<a id="c14"></a>

### C14 · Pesanan 1 · Jaket

Satu Jaket Hoodie ukuran S dengan Japan Drill. Total di bagian bawah berubah menjadi Rp100.000.

[![Pesanan 1 · Jaket](screenshots/c14-jaket.jpg)](screenshots/c14-jaket.jpg)

<a id="c15"></a>

### C15 · Bayar dengan Cash

Pilih **Cash**, periksa nomor pesanan dan total lalu tekan **Konfirmasi Pesanan**.

[![Bayar dengan Cash](screenshots/c15-tunai.jpg)](screenshots/c15-tunai.jpg)

<a id="c16"></a>

### C16 · Konfirmasi tunai

Tunjukkan nomor pesanan kepada toko. Status menunggu sampai admin memeriksa penerimaan uang.

[![Konfirmasi tunai](screenshots/c16-tunai-menunggu.jpg)](screenshots/c16-tunai-menunggu.jpg)

## Pembayaran QRIS

<a id="c17"></a>

### C17 · Pesanan 2 · Kemeja

Pilih lengan panjang, bordir dan unggah desain. Contoh awal berisi satu M dan satu L dengan total Rp150.000.

[![Pesanan 2 · Kemeja](screenshots/c17-kemeja.jpg)](screenshots/c17-kemeja.jpg)

<a id="c18"></a>

### C18 · Daftar pesanan

Buka ikon keranjang. Pesanan jaket sedang menunggu konfirmasi, sementara kemeja masih dapat diedit.

[![Daftar pesanan](screenshots/c18-daftar.jpg)](screenshots/c18-daftar.jpg)

<a id="c19"></a>

### C19 · Edit jumlah

Ubah M menjadi dua potong dan pertahankan satu L. Simpan perubahan untuk memperbarui total menjadi Rp225.000.

[![Edit jumlah](screenshots/c19-edit.jpg)](screenshots/c19-edit.jpg)

<a id="c20"></a>

### C20 · Non-Cash dan bukti pembayaran

Setelah QRIS tersedia, pelanggan memindai kode toko, memasukkan nominal dan melampirkan bukti. Kotak demo pada gambar tidak dapat dipakai membayar.

[![Non-Cash dan bukti pembayaran](screenshots/c20-qris.jpg)](screenshots/c20-qris.jpg)

<a id="c21"></a>

### C21 · Bukti sudah diajukan

Perubahan pesanan dikunci selama admin memeriksa transaksi. Lihat [pemeriksaan oleh admin](#pembayaran-dan-produksi).

[![Bukti sudah diajukan](screenshots/c21-menunggu.jpg)](screenshots/c21-menunggu.jpg)

<a id="c22"></a>

### C22 · Pembayaran dikembalikan

Jika admin menolak, periksa transaksi yang sudah dilakukan sebelum mengirim ulang bukti yang benar.

[![Pembayaran dikembalikan](screenshots/c22-ditolak.jpg)](screenshots/c22-ditolak.jpg)

<a id="c23"></a>

### C23 · Lacak status

Daftar pesanan menampilkan status terbaru setiap pesanan milik pelanggan.

[![Lacak status](screenshots/c23-lacak.jpg)](screenshots/c23-lacak.jpg)

<a id="c24"></a>

### C24 · Detail pesanan selesai

Setelah admin menyelesaikan pesanan, pelanggan masih dapat melihat rincian ukuran dan harga.

[![Detail pesanan selesai](screenshots/c24-selesai.jpg)](screenshots/c24-selesai.jpg)

<a id="c25"></a>

### C25 · Hapus pesanan sebelum pembayaran

Contoh terpisah. Buka detail pesanan yang belum dibayar, pilih **Hapus pesanan** lalu konfirmasikan. Daftar kembali kosong.

[![Hapus pesanan sebelum pembayaran](screenshots/c25-hapus.jpg)](screenshots/c25-hapus.jpg)

## Dashboard admin

<a id="a01"></a>

### A01 · Masuk sebagai admin

Gunakan form yang sama dengan pelanggan. Peran akun menentukan dashboard setelah login.

[![Masuk sebagai admin](screenshots/a01-login.jpg)](screenshots/a01-login.jpg)

<a id="a02"></a>

### A02 · Panel pengelola

Admin dapat masuk ke manajemen pesanan, katalog, pengaturan QRIS dan pendaftaran admin tambahan.

[![Panel pengelola](screenshots/a02-dashboard.jpg)](screenshots/a02-dashboard.jpg)

<a id="a03"></a>

### A03 · Tambah produk

Buka **Tambah produk**. Masukkan nama, kategori, harga satuan dan foto. Contoh produk baru bernama Kaos Basic.

[![Tambah produk](screenshots/a03-tambah-produk.jpg)](screenshots/a03-tambah-produk.jpg)

<a id="a04"></a>

### A04 · Edit produk

Buka baris produk. Contoh ini mengubah harga Kaos Basic dari Rp55.000 menjadi Rp60.000.

[![Edit produk](screenshots/a04-edit-produk.jpg)](screenshots/a04-edit-produk.jpg)

<a id="a05"></a>

### A05 · Hapus produk

Konfirmasikan penghapusan. Produk tanpa riwayat pesanan dapat dihapus. Produk dengan riwayat tetap dipertahankan.

[![Hapus produk](screenshots/a05-hapus-produk.jpg)](screenshots/a05-hapus-produk.jpg)

<a id="a06"></a>

### A06 · Daftarkan admin tambahan

Admin aktif mengisi identitas pengelola baru beserta password dan konfirmasinya.

[![Daftarkan admin tambahan](screenshots/a06-akun-admin.jpg)](screenshots/a06-akun-admin.jpg)

<a id="a07"></a>

### A07 · Unggah QRIS toko

Pilih JPG atau PNG maksimal 2 MB lalu simpan. Gambar demo di bawah menggantikan QRIS asli selama dokumentasi.

[![Unggah QRIS toko](screenshots/a07-qris.jpg)](screenshots/a07-qris.jpg)

## Pembayaran dan produksi

<a id="a08"></a>

### A08 · Semua pesanan

Pilih **Manajemen Pesanan** untuk melihat pelanggan, model, jumlah, nominal dan status.

[![Semua pesanan](screenshots/a08-daftar.jpg)](screenshots/a08-daftar.jpg)

<a id="a09"></a>

### A09 · Periksa penerimaan tunai

Cocokkan nomor pesanan jaket dan uang Rp100.000 yang diterima sebelum menekan **Konfirmasi lunas**.

[![Periksa penerimaan tunai](screenshots/a09-tunai.jpg)](screenshots/a09-tunai.jpg)

<a id="a10"></a>

### A10 · Periksa bukti QRIS

Pada pesanan kemeja, buka **Lihat bukti pembayaran** dan cocokkan nominal Rp225.000 dengan transaksi masuk. Desain juga tersedia di sini.

[![Periksa bukti QRIS](screenshots/a10-bukti.jpg)](screenshots/a10-bukti.jpg)

<a id="a11"></a>

### A11 · Tolak pembayaran

Jika transaksi belum cocok, pilih **Tolak pembayaran**. Pelanggan melihat [opsi kirim ulang](#c22).

[![Tolak pembayaran](screenshots/a11-tolak.jpg)](screenshots/a11-tolak.jpg)

<a id="a12"></a>

### A12 · Konfirmasi lunas

Setelah bukti pengganti sesuai dan dana diterima, pilih **Konfirmasi lunas**. Tindakan berikutnya adalah **Mulai produksi**.

[![Konfirmasi lunas](screenshots/a12-lunas.jpg)](screenshots/a12-lunas.jpg)

<a id="a13"></a>

### A13 · Diproduksi

Admin dapat membuka desain dan mengecek jumlah tiap ukuran sebelum mengirim pesanan.

[![Diproduksi](screenshots/a13-produksi.jpg)](screenshots/a13-produksi.jpg)

<a id="a14"></a>

### A14 · Dikirim

Setelah memilih **Kirim pesanan**, admin dapat menyelesaikan pesanan.

[![Dikirim](screenshots/a14-kirim.jpg)](screenshots/a14-kirim.jpg)

<a id="a15"></a>

### A15 · Selesai

Status terakhir juga muncul di [detail pelanggan](#c24).

[![Selesai](screenshots/a15-selesai.jpg)](screenshots/a15-selesai.jpg)

## Perubahan pesanan oleh admin

<a id="a16"></a>

### A16 · Detail sebelum bayar

Dalam contoh terpisah, admin membuka pesanan kaos yang belum dibayar dan memilih **Edit pesanan**.

[![Detail sebelum bayar](screenshots/a16-edit.jpg)](screenshots/a16-edit.jpg)

<a id="a17"></a>

### A17 · Ubah pesanan

Sesuaikan pesanan berdasarkan permintaan pelanggan. Contoh ini menambahkan satu ukuran L.

[![Ubah pesanan](screenshots/a17-form.jpg)](screenshots/a17-form.jpg)

<a id="a18"></a>

### A18 · Arsipkan pesanan

Setelah penghapusan dikonfirmasi, pesanan tidak muncul lagi di daftar aktif. Rekamannya masih ada di database.

[![Arsipkan pesanan](screenshots/a18-arsip.jpg)](screenshots/a18-arsip.jpg)

[Kembali ke atas](#atas) · [README utama](../README.md)
