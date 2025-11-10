<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use Yajra\DataTables\Facades\DataTables;

class MahasiswaController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $query = Mahasiswa::latest()->get();

            return Datatables::of($query)
                ->addColumn('action', function ($item) {
                    return '
                        <a class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#updateModal'.$item->id.'">
                            <i class="fas fa-edit"></i> &nbsp; Ubah
                        </a>
                        <form action="' . route('mahasiswa.destroy', $item->id) . '" method="POST" onsubmit="return confirm('."'Anda akan menghapus item ini dari situs anda?'".')">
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
        $mahasiswa = Mahasiswa::all();
        $prodi = Prodi::all();

        return view('pages.admin.mahasiswa.index',[
            'mahasiswa' => $mahasiswa,
            'prodis' => $prodi
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'semester' => 'required',
            'prodi_id' => 'required',
            'nim' => 'required',
            'jenis_kelamin' => 'required',
            'status' => 'required',
            'ipk' => 'required'
        ]);

        Mahasiswa::create($validatedData);

        return redirect()
                    ->route('mahasiswa.index')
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
        $validatedData = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'semester' => 'required',
            'prodi' => 'required',
            'nim' => 'required',
            'jenis_kelamin' => 'required',
            'status' => 'required',
            'ipk' => 'required'
        ]);

        Mahasiswa::where('id', $id)
                ->update($validatedData);

        return redirect()
                    ->route('mahasiswa.index')
                    ->with('success', 'Sukses! 1 Data Berhasil Diperbarui');
    }

    public function destroy($id)
    {
        $item = Mahasiswa::findorFail($id);

        $item->delete();

        return redirect()
                    ->route('mahasiswa.index')
                    ->with('success', 'Sukses! 1 Data Berhasil Dihapus');
    }
}
