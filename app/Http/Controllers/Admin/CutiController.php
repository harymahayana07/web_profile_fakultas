<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cuti;
use Illuminate\Http\Request;

use App\Models\Prodi;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

class CutiController extends Controller
{

    public function index()
    {
        if (request()->ajax()) {
            $query = Cuti::with(['prodi'])->latest()->get();

            return Datatables::of($query)
                ->addColumn('action', function ($item) {
                    return '
                        <form action="' . route('cuti.destroy', $item->id) . '" method="POST" onsubmit="return confirm(' . "'Anda akan menghapus item ini dari situs anda?'" . ')">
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
        $cutis = Cuti::all();
        $prodis = Prodi::all();

        return view('pages.admin.cuti.index', [
            'cuti' => $cutis,
            'prodi' => $prodis
        ]);
    }

    public function create()
    {
        $prodis = Prodi::all();

        return view('pages.admin.cuti.create',[
            'prodis' => $prodis
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_mahasiswa' => 'required',
            'nim_mahasiswa' => 'required',
            'fakultas' => 'required',
            'jurusan' => 'required',
            'semester' => 'required',
            'prodi_id' => 'required',
            'tahun_akademik' => 'required',
            'alamat_sekarang' => 'required',
            'alasan_cuti' => 'required',
            'prodi_id' => 'required',
            'terhitung_mulai_semester' => 'required',
            'sks_yang_diperoleh_saat_ini' => 'required',
        ]);

        Cuti::create($validatedData);

        return redirect()
                    ->route('cuti.index')
                    ->with('success', 'Sukses! 1 Data Berhasil Disimpan');
    }

    public function show($id)
    {
        $item = Cuti::with(['prodi'])->findOrFail($id);

        return view('pages.admin.cuti.show',[
            'item' => $item,
        ]);
    }

    public function edit($id)
    {
        $item = Cuti::findOrFail($id);
        return view('pages.admin.letter.edit',[
            'item' => $item,
        ]);
    }

    public function download_letter($id)
    {
        $item = Cuti::findOrFail($id);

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

        $item = Cuti::findOrFail($id);

        if($request->file('jadwal_file')){
            $validatedData['jadwal_file'] = $request->file('jadwal_file')->store('assets/cuti-file');
        }

        $item->update($validatedData);

        return redirect()
                    ->route('cuti.index')
                    ->with('success', 'Sukses! 1 Data Berhasil Diubah');
    }

    public function destroy($id)
    {
        $item = Cuti::findorFail($id);
     
        $redirect = 'cuti.index';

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
