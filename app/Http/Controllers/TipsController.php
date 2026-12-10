<?php

namespace App\Http\Controllers;

use App\Models\Tip;

class TipsController extends Controller
{
    public function index()
    {
        return view('user.tips', ['daftar' => Tip::orderByDesc('id')->get()]);
    }

    public function show(Tip $tip)
    {
        return view('user.detail-tips', ['tip' => $tip]);
    }
}
