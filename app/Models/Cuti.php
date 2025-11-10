<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuti extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_mahasiswa',
        'nim_mahasiswa',
        'fakultas',
        'jurusan',
        'semester',
        'prodi_id',
        'tahun_akademik',
        'alamat_sekarang',
        'alasan_cuti',
        'terhitung_mulai_semester',
        'sks_yang_diperoleh_saat_ini'
    ];

    protected $hidden = [

    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id', 'id');
    }
}
