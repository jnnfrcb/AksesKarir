<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    const UPDATED_AT = null;

    protected $fillable = [
        'nama', 'email', 'no_telp', 'password',
        'nim', 'prodi', 'angkatan', 'ragam_disabilitas',
    ];

    protected $hidden = ['password', 'remember_token'];

    // Inisial dua kata pertama untuk avatar profil
    public function inisial(): string
    {
        $kata = array_slice(preg_split('/\s+/', trim($this->nama)), 0, 2);

        return mb_strtoupper(implode('', array_map(fn ($k) => mb_substr($k, 0, 1), $kata)));
    }
}
