<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Thumbnail extends Model
{
    use HasFactory;

    protected $fillable = [
        'jenis_thumbnail',
        'nama_thumbnail',
        'desc_ringkas',
        'thumbnail_image',
    ];

    protected $hidden = [

    ];
}
