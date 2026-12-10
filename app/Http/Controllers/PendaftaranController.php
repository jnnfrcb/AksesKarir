<?php

namespace App\Http\Controllers;

use App\Models\{Lowongan, Pendaftaran};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    private function sudahDaftar(Lowongan $lowongan): bool
    {
        return Pendaftaran::where('user_id', Auth::id())->where('lowongan_id', $lowongan->id)->exists();
    }

    public function form(Lowongan $lowongan)
    {
        if ($this->sudahDaftar($lowongan)) {
            return redirect()->route('pendaftaran.sukses', $lowongan);
        }

        return view('user.daftar-lowongan', ['lowongan' => $lowongan, 'user' => Auth::user()]);
    }

    public function simpan(Request $request, Lowongan $lowongan)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'no_telp' => 'required|string|max:20',
            'pesan' => 'nullable|string|max:2000',
        ]);

        // Satu akun hanya tercatat sekali per lowongan
        Pendaftaran::firstOrCreate(
            ['user_id' => Auth::id(), 'lowongan_id' => $lowongan->id],
            $data
        );

        return redirect()->route('pendaftaran.sukses', $lowongan);
    }

    public function sukses(Lowongan $lowongan)
    {
        if (!$this->sudahDaftar($lowongan)) {
            return redirect()->route('pendaftaran.form', $lowongan);
        }

        return view('user.daftar-sukses', ['lowongan' => $lowongan]);
    }
}
