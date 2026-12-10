<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function index()
    {
        return view('user.profil', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        // Teks contoh pada kolom yang masih kosong tidak ikut disimpan
        $contoh = [
            'nim' => 'NIM',
            'prodi' => 'Prodi',
            'angkatan' => 'Angkatan',
            'no_telp' => '08xxxxxxxxxx',
            'ragam_disabilitas' => 'Ragam Disabilitas',
        ];
        foreach ($contoh as $kolom => $teks) {
            if ($request->input($kolom) === $teks) {
                $request->merge([$kolom => null]);
            }
        }

        $user = Auth::user();

        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'nim' => 'nullable|string|max:30',
            'prodi' => 'nullable|string|max:100',
            'angkatan' => 'nullable|string|max:10',
            'no_telp' => 'nullable|string|max:20',
            'ragam_disabilitas' => 'nullable|string|max:100',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.unique' => 'Email sudah dipakai akun lain.',
        ]);

        $user->update($data);

        return redirect()->route('profil')->with('pesan', 'Profil berhasil disimpan.');
    }
}
