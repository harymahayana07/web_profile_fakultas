<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Jadwal;
use App\Models\Prodi;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

class JadwalController extends Controller
{

    public function index()
    {
        if (request()->ajax()) {
            $query = Jadwal::with(['prodi'])->latest()->get();

            return Datatables::of($query)
                ->addColumn('action', function ($item) {
                    return '
                        <a class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#updateModal' . $item->id . '">
                            <i class="fas fa-edit"></i> &nbsp; Ubah
                        </a>
                        <form action="' . route('jadwal.destroy', $item->id) . '" method="POST" onsubmit="return confirm(' . "'Anda akan menghapus item ini dari situs anda?'" . ')">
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
        $jadwals = Jadwal::all();
        $prodis = Prodi::all();

        return view('pages.admin.jadwal.index', [
            'jadwal' => $jadwals,
            'prodi' => $prodis
        ]);
    }

    public function create()
    {
        $prodis = Prodi::all();

        return view('pages.admin.jadwal.create',[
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
            $validatedData['jadwal_file'] = $request->file('jadwal_file')->store('assets/jadwal-file');
        }
       
        Jadwal::create($validatedData);

        return redirect()
                    ->route('jadwal.index')
                    ->with('success', 'Sukses! 1 Data Berhasil Disimpan');
    }

    // public function incoming_mail()
    // {
    //     if (request()->ajax()) {
    //         $query = Letter::with(['department','sender'])->where('letter_type', 'Surat Masuk')->latest()->get();

    //         return Datatables::of($query)
    //             ->addColumn('action', function ($item) {
    //                 return '
    //                     <a class="btn btn-success btn-xs" href="' . route('detail-surat', $item->id) . '">
    //                         <i class="fa fa-search-plus"></i> &nbsp; Detail
    //                     </a>
    //                     <a class="btn btn-primary btn-xs" href="' . route('letter.edit', $item->id) . '">
    //                         <i class="fas fa-edit"></i> &nbsp; Ubah
    //                     </a>
    //                     <form action="' . route('letter.destroy', $item->id) . '" method="POST" onsubmit="return confirm('."'Anda akan menghapus item ini dari situs anda?'".')">
    //                         ' . method_field('delete') . csrf_field() . '
    //                         <button class="btn btn-danger btn-xs">
    //                             <i class="far fa-trash-alt"></i> &nbsp; Hapus
    //                         </button>
    //                     </form>
    //                 ';
    //             })
    //             ->editColumn('post_status', function ($item) {
    //                return $item->post_status == 'Published' ? '<div class="badge bg-green-soft text-green">'.$item->post_status.'</div>':'<div class="badge bg-gray-200 text-dark">'.$item->post_status.'</div>';
    //             })
    //             ->addIndexColumn()
    //             ->removeColumn('id')
    //             ->rawColumns(['action','post_status'])
    //             ->make();
    //     }

    //     return view('pages.admin.letter.incoming');
    // }

    // public function outgoing_mail()
    // {
    //     if (request()->ajax()) {
    //         $query = Letter::with(['department','sender'])->where('letter_type', 'Surat Keluar')->latest()->get();

    //         return Datatables::of($query)
    //             ->addColumn('action', function ($item) {
    //                 return '
    //                     <a class="btn btn-success btn-xs" href="' . route('detail-surat', $item->id) . '">
    //                         <i class="fa fa-search-plus"></i> &nbsp; Detail
    //                     </a>
    //                     <a class="btn btn-primary btn-xs" href="' . route('letter.edit', $item->id) . '">
    //                         <i class="fas fa-edit"></i> &nbsp; Ubah
    //                     </a>
                       
    //                     <form action="' . route('letter.destroy', $item->id) . '" method="POST" onsubmit="return confirm('."'Anda akan menghapus item ini dari situs anda?'".')">
    //                         ' . method_field('delete') . csrf_field() . '
    //                         <button class="btn btn-danger btn-xs">
    //                             <i class="far fa-trash-alt"></i> &nbsp; Hapus
    //                         </button>
    //                     </form>
    //                 ';
    //             })
    //             ->editColumn('post_status', function ($item) {
    //                return $item->post_status == 'Published' ? '<div class="badge bg-green-soft text-green">'.$item->post_status.'</div>':'<div class="badge bg-gray-200 text-dark">'.$item->post_status.'</div>';
    //             })
    //             ->addIndexColumn()
    //             ->removeColumn('id')
    //             ->rawColumns(['action','post_status'])
    //             ->make();
    //     }

    //     return view('pages.admin.letter.outgoing');
    // }

    public function show($id)
    {
        $item = Jadwal::with(['prodi'])->findOrFail($id);

        return view('pages.admin.jadwal.show',[
            'item' => $item,
        ]);
    }

    public function edit($id)
    {
        $item = Jadwal::findOrFail($id);

        $jadwals = Jadwal::all();

        return view('pages.admin.letter.edit',[
            'jadwals' => $jadwals,
            'item' => $item,
        ]);
    }

    public function download_letter($id)
    {
        $item = Jadwal::findOrFail($id);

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

        $item = Jadwal::findOrFail($id);

        if($request->file('jadwal_file')){
            $validatedData['jadwal_file'] = $request->file('jadwal_file')->store('assets/jadwal-file');
        }

        $item->update($validatedData);

        return redirect()
                    ->route('jadwal.index')
                    ->with('success', 'Sukses! 1 Data Berhasil Diubah');
    }

    public function destroy($id)
    {
        $item = Jadwal::findorFail($id);
     
        $redirect = 'jadwal.index';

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
