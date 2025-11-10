<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $fillable = [
        'prodi_id',
        'semester',
        'nama_file',
        'jadwal_file'
    ];

    protected $hidden = [

    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id','id');
    }

}
