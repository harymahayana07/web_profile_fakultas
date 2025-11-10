<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pkl extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_mahasiswa',
        'nim_mahasiswa',
        'prodi_id',
        'fakultas',
        'no_telp',
        'lokasi_pkl',
        'alamat'
    ];

    protected $hidden = [

    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id', 'id');
    }
}
