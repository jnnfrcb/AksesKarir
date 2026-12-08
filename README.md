# AksesKarir (Laravel)

Butuh PHP 8.4.1+, Composer, dan MySQL/MariaDB.

1. `composer install`
2. Salin `.env.example` menjadi `.env`, lalu `php artisan key:generate`
3. Impor `akseskarir.sql` lewat phpMyAdmin
4. `php artisan serve`, buka http://localhost:8000 dan daftar akun

npm tidak diperlukan (CSS/JS ada di `public/`).
