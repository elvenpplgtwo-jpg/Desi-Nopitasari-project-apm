<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;
    protected $fillable = [
        'masyarakat_id', 'kategori_id','tanggalpengaduan','isipengaduan','foto','status'
    ];
    protected $table = 'pengaduan';
    //nilai balik relasi ke table pengaduan
    public function kategoripengaduan(){
        return $this->belongsto('kategoripengaduan','kategori_id','id');
    }
    //relasi ke tanggapan
    public function tanggapan(){
        return $this->hasMany('tanggapan','pengaduan_id','id');
    }
    //nilai balik relasi ke table user
    public function user(){
        return $this->belongsto('users','masyarakat_id','id');
    }
}
