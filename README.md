# SI-PERPUS

SI-PERPUS adalah aplikasi sistem informasi perpustakaan sederhana berbasis PHP, MySQL, dan Bootstrap. Aplikasi ini membantu petugas perpustakaan mengelola data anggota, data buku, transaksi peminjaman, pengembalian, denda, serta laporan.

## 1. Ringkasan proyek

Proyek ini cocok untuk pembelajaran pengembangan aplikasi web PHP dasar karena menggabungkan:

- autentikasi sederhana dengan session
- CRUD data master
- transaksi peminjaman dan pengembalian
- perhitungan denda otomatis
- halaman laporan dengan tampilan cetak

## 2. Teknologi yang digunakan

- PHP 7/8+
- MySQL / MariaDB
- MySQLi
- Bootstrap 5
- HTML, CSS, JavaScript

## 3. Struktur folder

- [assets](assets) — file CSS, JS, dan gambar
- [config](config) — konfigurasi aplikasi, termasuk koneksi database
- [includes](includes) — header, navbar, sidebar, footer yang dipakai berulang
- [modules](modules) — modul utama aplikasi
- [db_si_perpus.sql](db_si_perpus.sql) — skrip database

## 4. Prasyarat

Pastikan environment Anda sudah memiliki:

- XAMPP / WAMP / Laragon
- Apache
- MySQL

## 5. Instalasi dan menjalankan

1. Letakkan folder proyek di direktori htdocs Anda.
2. Jalankan Apache dan MySQL.
3. Buat database MySQL dari file [db_si_perpus.sql](db_si_perpus.sql).
4. Sesuaikan nama database di [config/koneksi.php](config/koneksi.php).
5. Buka browser ke:

   - http://localhost/SI-Perpus

## 6. Catatan penting sebelum menjalankan

Pada file [config/koneksi.php](config/koneksi.php), aplikasi saat ini menghubungkan ke database `db_si_perpus2`.

Namun file [db_si_perpus.sql](db_si_perpus.sql) membuat database `db_si_perpus`.

Agar aplikasi dapat berjalan, pastikan nama database yang dipakai konsisten. Contoh:

- ubah database di [config/koneksi.php](config/koneksi.php) menjadi `db_si_perpus`, atau
- ubah skrip SQL agar membuat `db_si_perpus2`

## 7. Alur kerja aplikasi

### A. Login
- Halaman login ada di [index.php](index.php)
- Username dan password dicek dari tabel `petugas`
- Jika berhasil, session dibuat dan user diarahkan ke [dashboard.php](dashboard.php)

### B. Dashboard
- Menampilkan ringkasan jumlah buku, jumlah anggota, peminjaman aktif, dan keterlambatan

### C. Data master
- Anggota dikelola lewat modul [modules/anggota](modules/anggota)
- Buku dikelola lewat modul [modules/buku](modules/buku)

### D. Transaksi
- Peminjaman lewat [modules/peminjaman](modules/peminjaman)
- Pengembalian lewat [modules/pengembalian](modules/pengembalian)

### E. Laporan
- Laporan tersedia di [modules/laporan](modules/laporan)

### F. Pengaturan
- Pengaturan akun petugas ada di [modules/pengaturan](modules/pengaturan)
- Hanya admin yang bisa mengakses halaman ini

## 8. Penjelasan per-file secara detail

### File utama

#### [index.php](index.php)
Halaman login aplikasi. Berfungsi untuk:
- menerima input username dan password
- memvalidasi kredensial petugas
- membuat session jika login berhasil
- mengarahkan user ke dashboard

#### [dashboard.php](dashboard.php)
Halaman utama setelah login. Menampilkan:
- statistik singkat
- daftar peminjaman aktif terbaru
- informasi stok buku yang rendah

#### [cek_login.php](cek_login.php)
File guard untuk melindungi halaman yang membutuhkan login. Jika user belum login, otomatis diarahkan ke halaman login.

#### [logout.php](logout.php)
Menghapus session dan mengakhiri sesi login user.

### Konfigurasi

#### [config/koneksi.php](config/koneksi.php)
File inti untuk koneksi database. Menyediakan:
- koneksi ke MySQL
- helper `escape()` untuk mengamankan input
- helper `hitungDenda()` untuk menghitung denda
- helper `formatRupiah()` untuk format mata uang

### Includes

#### [includes/header.php](includes/header.php)
Menyediakan bagian head HTML, termasuk:
- meta tag
- Bootstrap CSS
- icon library
- stylesheet aplikasi

#### [includes/navbar.php](includes/navbar.php)
Menyediakan navbar atas aplikasi, termasuk:
- tombol toggle sidebar
- brand aplikasi
- jam sistem
- dropdown profil user

#### [includes/sidebar.php](includes/sidebar.php)
Menyediakan navigasi samping. Menu utama mencakup:
- Dashboard
- Anggota
- Buku
- Peminjaman
- Pengembalian
- Laporan
- Pengaturan
- Logout

#### [includes/footer.php](includes/footer.php)
Biasanya digunakan untuk menutup layout halaman dan menyertakan script footer.

## 9. Penjelasan modul per modul

### Modul Anggota

Folder: [modules/anggota](modules/anggota)

#### [modules/anggota/index.php](modules/anggota/index.php)
Menampilkan daftar anggota. Fitur:
- pencarian data anggota
- filter kategori anggota
- tombol tambah, edit, hapus

#### [modules/anggota/tambah.php](modules/anggota/tambah.php)
Form tambah anggota baru. Saat data disimpan, sistem akan:
- menerima input nama, alamat, kategori, telpon, tanggal daftar
- menghasilkan kode anggota otomatis berdasarkan kategori (`ANG` atau `NON`)
- menyimpan data ke tabel `anggota`

#### [modules/anggota/edit.php](modules/anggota/edit.php)
Form edit data anggota. Mengubah data profil anggota yang sudah ada.

#### [modules/anggota/hapus.php](modules/anggota/hapus.php)
Menghapus data anggota. Sebelum dihapus, sistem memeriksa apakah anggota masih memiliki peminjaman aktif. Jika masih ada, penghapusan ditolak.

### Modul Buku

Folder: [modules/buku](modules/buku)

#### [modules/buku/index.php](modules/buku/index.php)
Menampilkan daftar buku dengan fitur:
- pencarian berdasarkan judul, pengarang, atau kode buku
- indikator stok buku
- tombol tambah, edit, hapus

#### [modules/buku/tambah.php](modules/buku/tambah.php)
Form untuk menambah buku baru. Input yang diolah meliputi:
- kode buku
- judul
- pengarang
- penerbit
- tahun terbit
- stok
- deskripsi

#### [modules/buku/edit.php](modules/buku/edit.php)
Mengubah informasi buku yang sudah ada, termasuk stok.

#### [modules/buku/hapus.php](modules/buku/hapus.php)
Menghapus buku dari database. Jika buku sedang dipinjam, penghapusan ditolak.

### Modul Peminjaman

Folder: [modules/peminjaman](modules/peminjaman)

#### [modules/peminjaman/index.php](modules/peminjaman/index.php)
Menampilkan riwayat dan daftar peminjaman. Fitur utama:
- filter status peminjaman
- melihat transaksi yang sedang dipinjam, terlambat, atau sudah dikembalikan

#### [modules/peminjaman/tambah.php](modules/peminjaman/tambah.php)
Form untuk mencatat peminjaman baru. Saat data disimpan, sistem akan:
- memvalidasi data anggota dan buku
- mengecek stok buku
- mengecek apakah anggota sudah meminjam buku yang sama
- menyimpan data peminjaman
- mengurangi stok buku secara otomatis

#### [modules/peminjaman/lihat.php](modules/peminjaman/lihat.php)
Menampilkan detail peminjaman beserta informasi anggota, buku, tanggal pinjam, tanggal kembali, dan denda. Halaman ini juga mendukung pencetakan bukti.

### Modul Pengembalian

Folder: [modules/pengembalian](modules/pengembalian)

#### [modules/pengembalian/index.php](modules/pengembalian/index.php)
Menampilkan riwayat pengembalian buku.

#### [modules/pengembalian/tambah.php](modules/pengembalian/tambah.php)
Halaman proses pengembalian. Saat dikonfirmasi, sistem akan:
- mengubah status peminjaman menjadi `dikembalikan`
- mengisi tanggal kembali aktual
- menghitung denda bila terlambat
- menambah stok buku kembali

#### [modules/pengembalian/lihat.php](modules/pengembalian/lihat.php)
Menampilkan bukti pengembalian dan dapat dicetak.

### Modul Laporan

Folder: [modules/laporan](modules/laporan)

#### [modules/laporan/anggota.php](modules/laporan/anggota.php)
Menampilkan laporan data anggota dengan ringkasan jumlah pelajar dan non-pelajar.

#### [modules/laporan/buku.php](modules/laporan/buku.php)
Menampilkan laporan stok buku, termasuk jumlah stok habis dan stok rendah.

#### [modules/laporan/peminjaman.php](modules/laporan/peminjaman.php)
Menampilkan laporan transaksi peminjaman dengan filter periode tanggal.

#### [modules/laporan/denda.php](modules/laporan/denda.php)
Menampilkan laporan denda keterlambatan pengembalian.

### Modul Pengaturan

Folder: [modules/pengaturan](modules/pengaturan)

#### [modules/pengaturan/index.php](modules/pengaturan/index.php)
Halaman manajemen akun petugas. Hanya admin yang bisa mengakses.

#### [modules/pengaturan/tambah.php](modules/pengaturan/tambah.php)
Form tambah akun petugas baru.

#### [modules/pengaturan/edit.php](modules/pengaturan/edit.php)
Form edit akun petugas. Admin bisa mengedit semua akun; petugas bisa mengedit akun dirinya sendiri.

#### [modules/pengaturan/hapus.php](modules/pengaturan/hapus.php)
Menghapus akun petugas. Sistem mencegah penghapusan diri sendiri dan memastikan setidaknya ada satu admin tersisa.

## 10. Logika bisnis yang diterapkan

Beberapa aturan bisnis yang sudah diterapkan:

- stok buku berkurang saat peminjaman dibuat
- stok buku bertambah saat pengembalian diproses
- buku yang sedang dipinjam tidak bisa dihapus
- anggota yang masih punya peminjaman aktif tidak bisa dihapus
- denda dihitung Rp 1.000 per hari keterlambatan
- transaksi peminjaman hanya bisa dilakukan jika stok tersedia

## 11. Keamanan yang sudah ada

Aplikasi ini sudah menggunakan beberapa langkah keamanan dasar:

- session untuk autentikasi
- prepared statement pada query MySQLi
- fungsi `escape()` untuk mengamankan input sederhana
- password hashing menggunakan `password_hash()` dan `password_verify()`

## 12. Kelebihan dan kekurangan

### Kelebihan
- struktur sederhana dan mudah dipelajari
- cocok untuk project pembelajaran PHP
- sudah mencakup CRUD, transaksi, dan laporan dasar

### Kekurangan
- belum menggunakan framework
- belum ada fitur export PDF/Excel
- validasi form masih sederhana
- belum ada sistem upload foto atau notifikasi lanjutan

## 13. Rekomendasi pengembangan lanjutan

Beberapa fitur yang bisa ditambahkan ke depan:

- export laporan ke PDF/Excel
- fitur reset password
- dashboard interaktif dengan grafik
- pencatatan histori lengkap per anggota
- sistem notifikasi keterlambatan
- migrasi ke Laravel atau CodeIgniter

## 14. Kesimpulan

Project SI-PERPUS adalah aplikasi perpustakaan sederhana yang cukup lengkap untuk kebutuhan operasional dasar. Aplikasi ini sangat cocok sebagai referensi belajar PHP, database, session, dan arsitektur aplikasi web modular.
