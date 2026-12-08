<?php

namespace App\Http\Controllers;

class AlumniController extends Controller
{
    public function index()
    {
        return view('user.jejak-alumni');
    }

    public function show()
    {
        return view('user.detail-alumni');
    }
}
