# Nama Aplikasi: **StokKu**

## Permasalahan:
Pencatatan stok secara manual sering menyebabkan selisih data barang, keterlambatan mengetahui produk yang hampir habis, serta kesulitan melacak arus barang masuk dan keluar secara akurat.

## Tema & Tujuan:
Mengusung tema Manajemen Inventaris Ritel Digital, aplikasi ini bertujuan untuk mengotomatisasi pencatatan keluar-masuk barang, memantau ketersediaan stok secara real-time, dan meminimalkan risiko kehabisan maupun penumpukan barang di toko.

# Anggota Kelompok
- **Ergi Galang Ananda** - 10124146
- **Redho Aljabar** - 10124141

# Teknologi yang Digunakan
- **Backend:** PHP 8.1.10, Laravel 10.50.5
- **Frontend:** Bootstrap, NodeJS v22.21.0
- **Database:** MySQL Ver 8.0.30 for Win64 on x86_64 (MySQL Community Server - GPL)
- **Tools:** Composer, Git, GitHub

## cara menjalankan aplikasi:
### installasi aplikasi (cukup jalankan satu kali):
1. jika anda menggunakan **Local Web Server Stack/Local Development Environment**. lokasikan folder ini ke tempat folder ...laragon/www (laragon) atau ...xampp/htdocs (xampp).
2. jalankan basis data (mysql server). jalankan perintah `mysqld` pada cmd. atau jika menggunakan local web server stack: aktifkan MySQL server. 
3. installasi depedensi (cukup satu kali saja):
    1. `composer install` untuk menginstall depedensi php yang dibutuhkan. (fitur autentikasi)
    2. `npm install` untuk menginstall library yang dibutuhkan aplikasi. (fitur antarmuka)
4. copy & paste file **.env.example** menjadi **.env**
5. `php artisan key:generate` untuk mengisi kunci enkripsi aplikasi (APP_KEY) secara otomatis di dalam file .env.
6. `php artisan migrate` untuk membuat database dan struktur tabel pada database mysql.
7. `php artisan db:seed` generate data statis untuk keperluan testing saja.

### menjalankan aplikasi:
1. pastikan basis data mysql (mysql server) aktif.
2. `npm run dev` hanya dilakukan untuk menguji / testing saja. atau `npm run build` jika proyek sudah jadi. untuk menjalankan layanan antarmuka (frontend server)
3. `php artisan serve` untuk menjalankan aplikasi utama.