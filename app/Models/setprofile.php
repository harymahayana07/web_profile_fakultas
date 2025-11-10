<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class setprofile extends Model
{
    use HasFactory;

    protected $fillable = [
        'deskripsi_1',
        'deskripsi_2',
        'deskripsi_3',
        'deskripsi_pertama',
        'deskripsi_opsional',
        'deskripsi_ringkasan',
        'image_tentangkami',
        'no_telp',
        'email',
        'alamat'
    ];

    protected $hidden = [

    ];
}
