<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Alumni, Lowongan, Pendaftaran, Tip, User};

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', ['jumlah' => [
            'Lowongan' => [Lowongan::count(), route('admin.index', 'lowongan')],
            'Jejak Alumni' => [Alumni::count(), route('admin.index', 'alumni')],
            'Tips Karir' => [Tip::count(), route('admin.index', 'tips')],
            'Pendaftar' => [Pendaftaran::count(), route('admin.pendaftar')],
            'Pengguna' => [User::where('role', 'user')->count(), route('admin.pengguna')],
        ]]);
    }

    public function pendaftar()
    {
        return view('admin.pendaftar', ['daftar' => Pendaftaran::with('lowongan')->orderByDesc('id')->get()]);
    }

    public function pengguna()
    {
        return view('admin.pengguna', ['daftar' => User::where('role', 'user')->orderBy('nama')->get()]);
    }
}
