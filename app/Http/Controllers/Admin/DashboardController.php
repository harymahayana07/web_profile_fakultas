<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aktif;
use App\Models\Dosen;
use App\Models\Jadwal;
use Illuminate\Http\Request;

use App\Models\Mahasiswa;
use App\Models\Pkl;
use App\Models\Prodi;

class DashboardController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::get()->count();
        $dosen = Dosen::get()->count();
        $mahasiswa = Mahasiswa::get()->count();
        $aktif = Aktif::get()->count();
        $pkl = Pkl::get()->count();
        $prodi = Prodi::get()->count();

        return view('pages.admin.dashboard',[
            'jadwal' => $jadwal,
            'dosen' => $dosen,
            'mahasiswa' => $mahasiswa,
            'aktif' => $aktif,
            'pkl' => $pkl,
            'prodi' => $prodi
        ]);
    }
}
