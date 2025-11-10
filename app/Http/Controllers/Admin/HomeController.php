<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Prodi;
use App\Models\setprofile;
use App\Models\Thumbnail;

use Illuminate\Support\Facades\File;

class HomeController extends Controller
{

    private function hit($page)
    {
        $path = storage_path("app/visitor_count_{$page}.txt");

        if (!File::exists($path)) {
            File::put($path, 0);
        }

        $count = (int) File::get($path);
        $count++;
        File::put($path, $count);

        return $count;
    }

    public function index()
    {
        $setprofile = setprofile::first();
        $slides = Thumbnail::all();
        $count = $this->hit('home');

        return view('homepage.home', compact('setprofile', 'slides', 'count'));
    }

    public function sejarah()
    {
        return view('homepage.sejarah');
    }

    public function visi_misi()
    {
        return view('homepage.visi-misi');
    }

    public function struktur_organisasi()
    {
        return view('homepage.struktur-organisasi');
    }

    public function data_dosen()
    {
        $dosens = Dosen::all();
        return view('homepage.data-dosen', compact('dosens'));
    }

    public function tenaga_kependidikan()
    {
        return view('homepage.tenaga-kependidikan');
    }

    public function program_studi()
    {
        $prodis = Prodi::all();
        return view('homepage.program-studi', compact('prodis'));
    }

    public function layanan()
    {
        $setprofile = setprofile::first();
        return view('homepage.layanan', compact('setprofile'));
    }

    public function berita()
    {
        $setprofile = setprofile::first();
        return view('homepage.berita', compact('setprofile'));
    }

    public function kontak()
    {
        $setprofile = setprofile::first();
        return view('homepage.kontak', compact('setprofile'));
    }
}
