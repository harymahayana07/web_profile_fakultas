<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori',
        'judul',
        'deskripsi_singkat',
        'deskripsi_lengkap',
        'gambar_utama',
        'gambar_pendukung',
        'deskripsi_lengkap',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'user_id'
    ];

    protected $hidden = [

    ];
}
