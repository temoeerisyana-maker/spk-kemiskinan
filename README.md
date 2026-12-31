# SPK Prioritas Kemiskinan (TOPSIS) - Laravel 13

Butuh PHP 8.3+, Composer, dan MySQL. Di Windows bisa memakai Laragon.
XAMPP hanya cocok bila PHP-nya 8.3 atau lebih baru (cek: php -v).

1. composer create-project laravel/laravel:^13.0 spk
2. Salin folder app, database, resources, routes, public dari paket ini ke folder spk (timpa jika ditanya).
3. Buat database MySQL bernama spk.
4. Ubah file .env:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=spk
   DB_USERNAME=root
   DB_PASSWORD=
5. php artisan migrate:fresh --seed
6. php artisan serve, lalu buka http://127.0.0.1:8000

`migrate:fresh` menghapus seluruh isi database spk; jalankan lagi hanya untuk kembali ke data contoh.
Tidak ada fitur login, jadi gunakan secara lokal saja.
