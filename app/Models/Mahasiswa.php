<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'address',
        'phone',
        'email',
        'semester',
        'prodi_id',
        'nim',
        'jenis_kelamin',
        'status',
        'ipk'
    ];
}
