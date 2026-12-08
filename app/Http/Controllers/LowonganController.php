<?php

namespace App\Http\Controllers;

class LowonganController extends Controller
{
    public function index()
    {
        return view('user.lowongan');
    }

    public function show()
    {
        return view('user.detail-lowongan');
    }
}
