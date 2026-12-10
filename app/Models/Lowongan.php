<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    protected $table = 'lowongan';

    public $timestamps = false;

    protected $fillable = [
        'posisi',
        'perusahaan',
        'kota',
        'jenis',
        'tags',
        'kualifikasi',
        'gambar'
    ];
}
