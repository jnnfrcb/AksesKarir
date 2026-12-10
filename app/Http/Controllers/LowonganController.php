<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;

class LowonganController extends Controller
{
    public function index()
    {
        $daftar = Lowongan::orderByDesc('id')->get();

        return view('user.lowongan', [
            'daftar' => $daftar
        ]);
    }

    public function show(Lowongan $lowongan)
    {
        return view('user.detail-lowongan', [
            'lowongan' => $lowongan
        ]);
    }
}
