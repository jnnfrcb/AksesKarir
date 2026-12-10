<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class BerandaController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function dashboard()
    {
        return view('user.beranda', [
            'user' => Auth::user(),
            'daftar' => \App\Models\Lowongan::orderByDesc('id')->take(2)->get(),
            'jumlahKerja' => \App\Models\Lowongan::where('jenis', 'pekerjaan')->count(),
            'jumlahMagang' => \App\Models\Lowongan::where('jenis', 'magang')->count(),
        ]);
    }
}
