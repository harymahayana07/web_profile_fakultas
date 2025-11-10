<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Pkl;
use App\Models\Prodi;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

class PklController extends Controller
{

    public function index()
    {
        if (request()->ajax()) {
            $query = Pkl::with(['prodi'])->latest()->get();

            return Datatables::of($query)
                ->addColumn('action', function ($item) {
                    return '
                        <a class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#updateModal' . $item->id . '">
                            <i class="fas fa-edit"></i> &nbsp; Ubah
                        </a>
                        <form action="' . route('pkl.destroy', $item->id) . '" method="POST" onsubmit="return confirm(' . "'Anda akan menghapus item ini dari situs anda?'" . ')">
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
        $jadwals = Pkl::all();
        $prodis = Prodi::all();

        return view('pages.admin.pkl.index', [
            'pkl' => $jadwals,
            'prodi' => $prodis
        ]);
    }

    public function create()
    {
        $prodis = Prodi::all();

        return view('pages.admin.pkl.create',[
            'prodis' => $prodis
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'prodi_id' => 'required',
            'semester' => 'required',
            'nama_file' => 'required',
            'jadwal_file' => 'required|mimes:pdf|file',
        ]);

        if($request->file('jadwal_file')){
            $validatedData['jadwal_file'] = $request->file('jadwal_file')->store('assets/pkl-file');
        }
       
        Pkl::create($validatedData);

        return redirect()
                    ->route('pkl.index')
                    ->with('success', 'Sukses! 1 Data Berhasil Disimpan');
    }

    public function show($id)
    {
        $item = Pkl::with(['prodi'])->findOrFail($id);

        return view('pages.admin.pkl.show',[
            'item' => $item,
        ]);
    }

    public function edit($id)
    {
        $item = Pkl::findOrFail($id);

        $jadwals = Pkl::all();

        return view('pages.admin.letter.edit',[
            'jadwals' => $jadwals,
            'item' => $item,
        ]);
    }

    public function download_letter($id)
    {
        $item = Pkl::findOrFail($id);

        return Storage::download($item->jadwal_file);
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'prodi_id' => 'required',
            'semester' => 'required',
            'nama_file' => 'required',
            'jadwal_file' => 'mimes:pdf|file',
        ]);

        $item = Pkl::findOrFail($id);

        if($request->file('jadwal_file')){
            $validatedData['jadwal_file'] = $request->file('jadwal_file')->store('assets/pkl-file');
        }

        $item->update($validatedData);

        return redirect()
                    ->route('pkl.index')
                    ->with('success', 'Sukses! 1 Data Berhasil Diubah');
    }

    public function destroy($id)
    {
        $item = Pkl::findorFail($id);
     
        $redirect = 'pkl.index';

        Storage::delete($item->jadwal_file);

        $item->delete();

        return redirect()
                    ->route($redirect)
                    ->with('success', 'Sukses! 1 Data Berhasil Dihapus');
    }

    public function cobaCetak()
    {
        return view('pages.admin.letter.cetak-disposisi');
    }
}
