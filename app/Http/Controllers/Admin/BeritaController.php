<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;

use App\Models\Prodi;

use Yajra\DataTables\Facades\DataTables;

class BeritaController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $query = Berita::latest()->get();

            return Datatables::of($query)
                ->addColumn('action', function ($item) {
                    return '
                        <a class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#updateModal'.$item->id.'">
                            <i class="fas fa-edit"></i> &nbsp; Ubah
                        </a>
                        <form action="' . route('prodi.destroy', $item->id) . '" method="POST" onsubmit="return confirm('."'Anda akan menghapus item ini dari situs anda?'".')">
                            ' . method_field('delete') . csrf_field() . '
                            <button class="btn btn-danger btn-xs">
                                <i class="far fa-trash-alt"></i> &nbsp; Hapus
                            </button>
                        </form>
                    ';
                })
                ->addIndexColumn()
                ->removeColumn('id')
                ->rawColumns(['action'])
                ->make();
        }
        $beritas = Berita::all();

        return view('pages.admin.berita.index',[
            'beritas' => $beritas
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'akreditas' => 'required',
        ]);

        Prodi::create([
            'name' => $request->name,
            'akreditas' => $request->akreditas
        ]);

        return redirect()
                    ->route('prodi.index')
                    ->with('success', 'Sukses! 1 Data Berhasil Disimpan');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'akreditas' => 'required'
            
        ]);

        Prodi::where('id', $id)
                ->update([
                    'name' => $request->name,
                    'akreditas' => $request->akreditas
                ]);

        return redirect()
                    ->route('prodi.index')
                    ->with('success', 'Sukses! 1 Data telah diperbarui');
    }

    public function destroy($id)
    {
        $item = Prodi::findorFail($id);

        $item->delete();

        return redirect()
                    ->route('prodi.index')
                    ->with('success', 'Sukses! 1 Data Berhasil Dihapus');
    }
}
