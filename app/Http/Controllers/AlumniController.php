<?php

namespace App\Http\Controllers;

use App\Models\Alumni;

class AlumniController extends Controller
{
    public function index()
    {
        return view('user.jejak-alumni', [
            'daftar' => Alumni::orderByDesc('id')->get()
        ]);
    }

    public function show(Alumni $alumni)
    {
        return view('user.detail-alumni', [
            'alumni' => $alumni
        ]);
    }
}
