<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aktif extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_mahasiswa',
        'nim_mahasiswa',
        'tempat_lahir',
        'tanggal_lahir',
        'jurusan',
        'prodi_id',
        'semester',
        'alamat',
        'no_telp',
        'alasan'
    ];

    protected $hidden = [

    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id', 'id');
    }
    
}
