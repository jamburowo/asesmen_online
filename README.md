# Online Assessment System

Sistem penilaian online berbasis CodeIgniter 4 untuk mengelola ujian dan penilaian peserta.

## Fitur Utama

- **Manajemen Pengguna**: Sistem login untuk Admin dan Peserta
- **Manajemen Soal**: CRUD soal ujian dengan multiple choice
- **Manajemen Jenis Ujian**: Pengaturan jenis ujian dengan durasi dan passing score
- **Manajemen Waktu Ujian**: Pengaturan jadwal waktu mulai dan akhir ujian
- **Pelaksanaan Ujian**: Interface untuk peserta mengerjakan ujian
- **Monitoring**: Sistem pelacakan pelanggaran selama ujian
- **Laporan**: Laporan hasil ujian dan statistik

## Fitur Manajemen Waktu

Admin dapat mengatur waktu ujian dengan fitur berikut:

### 1. Jadwal Ujian
- **Waktu Mulai**: Tentukan kapan ujian dapat dimulai
- **Waktu Akhir**: Tentukan kapan ujian berakhir
- **Durasi**: Lama waktu pengerjaan ujian (dalam menit)

### 2. Kontrol Akses
- Peserta hanya dapat memulai ujian pada waktu yang dijadwalkan
- Sistem otomatis menolak akses di luar jadwal
- Notifikasi waktu mulai dan akhir pada dashboard peserta

### 3. Interface Admin
- Form pengaturan jadwal dengan datetime picker
- Validasi waktu mulai harus sebelum waktu akhir
- Opsi untuk menggunakan jadwal atau tidak

## Instalasi

1. Clone repository ini
2. Jalankan `composer install`
3. Copy `.env.example` ke `.env` dan konfigurasi database
4. Jalankan `php spark migrate` untuk setup database
5. Jalankan `php spark serve` untuk development server

## Penggunaan

### Untuk Admin:
1. Login sebagai admin
2. Akses menu "Jenis Ujian" untuk mengatur jadwal ujian
3. Centang "Gunakan jadwal waktu tertentu" dan isi waktu mulai/akhir
4. Peserta akan melihat status ujian berdasarkan jadwal

### Untuk Peserta:
1. Login sebagai peserta
2. Lihat daftar ujian dengan informasi jadwal
3. Klik "Mulai Ujian" hanya saat waktu sudah tiba
4. Sistem akan menolak jika belum waktunya atau sudah lewat

## Teknologi

- **Framework**: CodeIgniter 4
- **Database**: MySQL
- **Frontend**: Bootstrap 5, Font Awesome
- **JavaScript**: jQuery, AJAX

## Lisensi

MIT License

## Server Requirements

PHP version 8.2 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - The end of life date for PHP 8.1 was December 31, 2025.
> - If you are still using below PHP 8.2, you should upgrade immediately.
> - The end of life date for PHP 8.2 will be December 31, 2026.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library
