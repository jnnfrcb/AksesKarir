# AksesKarir (Laravel)

Butuh PHP 8.4.1+, Composer, dan MySQL/MariaDB.

1. `composer install`
2. Salin `.env.example` menjadi `.env`, lalu `php artisan key:generate`
3. Impor `akseskarir.sql` lewat phpMyAdmin
4. `php artisan serve`, buka http://localhost:8000 dan daftar akun

## Admin

Daftar akun, lalu jalankan `php artisan admin:buat email@kamu.com`. Masuk kembali untuk membuka `/admin`.

Sudah pernah mengimpor versi lama? Impor `update-admin.sql` saja.

Database lama: setelah `update-admin.sql` (bila belum), impor juga `update-pendaftaran.sql`.

npm tidak diperlukan (CSS/JS ada di `public/`).
