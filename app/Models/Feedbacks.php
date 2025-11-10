<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedbacks extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'email',
        'q1_kemudahan_informasi',
        'q2_tampilan_layout',
        'q3_akses_perangkat',
        'q4_kecepatan_akses',
        'q5_navigasi',
        'q6_kelangkapan_informasi',
        'q7_keakuratan_informasi',
        'q8_pengumuman_berita',
        'ulasan_lain'
    ];

    protected $hidden = [

    ];

}
