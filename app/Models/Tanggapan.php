<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    use HasFactory;
    protected $fillable = [
        'users_id', 'pengaduan_id','tanggaltanggapan','tanggapan'
    ];
    protected $table = 'tanggapan';
    //nilai balik relasi ke table pengaduan
    public function pengaduan(){
        return $this->belongsto('pengaduan','pengaduan_id','id');
    }
    //nilai balik relasi ke table users
    public function user(){
        return $this->belongsto('users','users_id','id');
    }
}
