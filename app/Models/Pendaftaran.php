<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';
    public $timestamps = false;
    protected $fillable = ['user_id', 'lowongan_id', 'nama', 'email', 'no_telp', 'pesan'];

    public function lowongan()
    {
        return $this->belongsTo(Lowongan::class);
    }
}
