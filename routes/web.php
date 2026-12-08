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
    Route::get('/lowongan/detail', [LowonganController::class, 'show'])->name('lowongan.detail');
    Route::get('/jejak-alumni', [AlumniController::class, 'index'])->name('alumni');
    Route::get('/jejak-alumni/detail', [AlumniController::class, 'show'])->name('alumni.detail');
    Route::get('/tips', [TipsController::class, 'index'])->name('tips');
    Route::get('/tips/detail', [TipsController::class, 'show'])->name('tips.detail');
    Route::get('/cv', [CvController::class, 'index'])->name('cv');
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::post('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
