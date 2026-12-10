<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $table = 'alumni';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'posisi',
        'perusahaan',
        'prodi',
        'angkatan',
        'kisah',
        'gambar'
    ];
}
