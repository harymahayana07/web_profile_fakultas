<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Dosen;

use Yajra\DataTables\Facades\DataTables;

class DosenController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $query = Dosen::latest()->get();

            return Datatables::of($query)
                ->addColumn('action', function ($item) {
                    return '
                        <a class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#updateModal'.$item->id.'">
                            <i class="fas fa-edit"></i> &nbsp; Ubah
                        </a>
                        <form action="' . route('dosen.destroy', $item->id) . '" method="POST" onsubmit="return confirm('."'Anda akan menghapus item ini dari situs anda?'".')">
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
        $dosen = Dosen::all();

        return view('pages.admin.dosen.index',[
            'dosen' => $dosen
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
        ]);

        Dosen::create($validatedData);

        return redirect()
                    ->route('dosen.index')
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
            'pendidikan_terakhir' => 'required',
            'lokasi_pd' => 'required',
        ]);

        Dosen::where('id', $id)
                ->update($validatedData);

        return redirect()
                    ->route('dosen.index')
                    ->with('success', 'Sukses! 1 Data Berhasil Diperbarui');
    }

    public function destroy($id)
    {
        $item = Dosen::findorFail($id);

        $item->delete();

        return redirect()
                    ->route('dosen.index')
                    ->with('success', 'Sukses! 1 Data Berhasil Dihapus');
    }
}
