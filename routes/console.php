<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// php artisan admin:buat email@contoh.com  (akun harus sudah terdaftar)
Artisan::command('admin:buat {email}', function (string $email) {
    $jumlah = \App\Models\User::where('email', $email)->update(['role' => 'admin']);
    $jumlah ? $this->info('Akun sekarang menjadi admin.') : $this->warn('Tidak ada akun yang diubah.');
})->purpose('Jadikan akun sebagai admin');
