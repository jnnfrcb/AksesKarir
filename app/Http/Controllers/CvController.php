<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class CvController extends Controller
{
    public function index()
    {
        return view('user.cv', ['user' => Auth::user()]);
    }
}
