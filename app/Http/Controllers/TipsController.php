<?php

namespace App\Http\Controllers;

class TipsController extends Controller
{
    public function index()
    {
        return view('user.tips');
    }

    public function show()
    {
        return view('user.detail-tips');
    }
}
