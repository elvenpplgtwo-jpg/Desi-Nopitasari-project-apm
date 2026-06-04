<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $fillable = [
        'nik',
        'nama',
        'jenis_kelamin',
        'no_telepon',
        'alamat',
        'email',
        'password',
        'jabatan'
    ];
}