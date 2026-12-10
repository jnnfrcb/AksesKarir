<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\TipsController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\ProfilController;
use App\Http\Middleware\PreventBackHistory;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\KontenController;

// Halaman depan
Route::get('/', [BerandaController::class, 'index'])->name('home');

// Tamu: masuk dan daftar
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store'])->name('register.store');
});

// Pengguna yang sudah login
Route::middleware(['auth', PreventBackHistory::class])->group(function () {
    Route::get('/beranda', [BerandaController::class, 'dashboard'])->name('beranda');
    Route::get('/lowongan', [LowonganController::class, 'index'])->name('lowongan');
    Route::get('/lowongan/{lowongan}', [LowonganController::class, 'show'])->name('lowongan.detail');
    Route::get('/lowongan/{lowongan}/daftar', [PendaftaranController::class, 'form'])->name('pendaftaran.form');
    Route::post('/lowongan/{lowongan}/daftar', [PendaftaranController::class, 'simpan'])->name('pendaftaran.simpan');
    Route::get('/lowongan/{lowongan}/sukses', [PendaftaranController::class, 'sukses'])->name('pendaftaran.sukses');
    Route::get('/jejak-alumni', [AlumniController::class, 'index'])->name('alumni');
    Route::get('/jejak-alumni/{alumni}', [AlumniController::class, 'show'])->name('alumni.detail');
    Route::get('/tips', [TipsController::class, 'index'])->name('tips');
    Route::get('/tips/{tip}', [TipsController::class, 'show'])->name('tips.detail');
    Route::get('/cv', [CvController::class, 'index'])->name('cv');
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::post('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Panel admin
Route::prefix('admin')->middleware(['auth', 'admin', PreventBackHistory::class])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/pendaftar', [AdminController::class, 'pendaftar'])->name('admin.pendaftar');
    Route::get('/pengguna', [AdminController::class, 'pengguna'])->name('admin.pengguna');

    Route::controller(KontenController::class)
        ->where(['jenis' => 'lowongan|alumni|tips', 'id' => '[0-9]+'])
        ->group(function () {
            Route::get('/{jenis}', 'index')->name('admin.index');
            Route::get('/{jenis}/tambah', 'form')->name('admin.tambah');
            Route::post('/{jenis}', 'simpan')->name('admin.store');
            Route::get('/{jenis}/{id}', 'form')->name('admin.edit');
            Route::put('/{jenis}/{id}', 'simpan')->name('admin.update');
            Route::delete('/{jenis}/{id}', 'hapus')->name('admin.hapus');
        });
});
