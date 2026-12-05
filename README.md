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
- **Database:** MySQL, Ver 8.0.30 for Win64 on x86_64 (MySQL Community Server - GPL)
- **Tools:** Composer, Git, GitHub

## cara menjalankan aplikasi:
1. installasi depedensi (cukup satu kali saja):
    1. `composer install` untuk menginstall depedensi php yang dibutuhkan. (fitur autentikasi)
    2. `npm install` untuk menginstall library yang dibutuhkan aplikasi. (fitur antarmuka)
2. Aktifkan layanan basis data mysql (mysql server) melalui xampp/laragon
2. `npm run dev` hanya dilakukan untuk menguji / testing saja. atau `npm run build` jika proyek sudah jadi. untuk menjalankan layanan antarmuka (frontend server)
3. `php artisan serve` untuk menjalankan aplikasi utama.
