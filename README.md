# Sistem Pendukung Keputusan Prioritas Penanganan Kemiskinan Menggunakan TOPSIS

Aplikasi Sistem Pendukung Keputusan (SPK) untuk menentukan prioritas penanganan kemiskinan kabupaten/kota di Indonesia menggunakan metode Technique for Order Preference by Similarity to Ideal Solution (TOPSIS).

Project ini dibangun menggunakan Laravel 13 dan MySQL.

## Teknologi yang Digunakan

- PHP 8.3 atau lebih baru
- Laravel 13
- MySQL
- Composer
- Laragon (Windows)

## Dataset

Dataset penelitian terdiri dari:
- 514 alternatif kabupaten/kota di Indonesia.
- 6 kriteria penilaian.
- Metode perhitungan TOPSIS.

File database tersedia pada folder `database` dengan nama `spk_kemiskinan.sql`.

## Cara Instalasi dan Menjalankan Aplikasi

### 1. Persiapan

Pastikan PHP, Composer, MySQL, dan Git sudah terinstal pada komputer.

### 2. Clone Repository

Buka terminal dan jalankan:

```bash
git clone https://github.com/temoeerisyana-maker/spk-kemiskinan.git
```

Masuk ke folder project:

```bash
cd spk-kemiskinan
```

### 3. Install Dependency

Jalankan perintah:

```bash
composer install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Pada Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spk_kemiskinan
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password MySQL dengan konfigurasi komputer masing-masing.

### 5. Membuat Database

Buka HeidiSQL atau phpMyAdmin, kemudian buat database baru dengan nama:

`spk_kemiskinan`

### 6. Import Database

Import file berikut ke database `spk_kemiskinan`:

`database/spk_kemiskinan.sql`

Pastikan proses import berhasil agar seluruh tabel dan data alternatif dapat digunakan.

**Catatan:** Tidak perlu menjalankan `php artisan migrate:fresh --seed` karena struktur tabel dan data sudah tersedia dalam file SQL.

### 7. Generate Application Key

Jalankan:

```bash
php artisan key:generate
```

Kemudian bersihkan konfigurasi:

```bash
php artisan config:clear
```

### 8. Jalankan Aplikasi

Jalankan perintah:

```bash
php artisan serve
```

Buka browser dan akses:

http://127.0.0.1:8000

## Fitur Aplikasi

1. Dashboard sistem pendukung keputusan.
2. Pengelolaan data alternatif kabupaten/kota.
3. Pengelolaan kriteria dan bobot.
4. Proses perhitungan menggunakan metode TOPSIS.
5. Hasil perangkingan prioritas penanganan kemiskinan.

## Catatan

Aplikasi ini belum dilengkapi fitur autentikasi atau login. Penggunaan aplikasi ditujukan untuk kebutuhan praktikum dan penelitian secara lokal.

## Repository GitHub

https://github.com/temoeerisyana-maker/spk-kemiskinan