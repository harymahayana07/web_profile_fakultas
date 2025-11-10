<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\setprofile;
use App\Models\Thumbnail;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class SetprofileController extends Controller
{
    public function index()
    {
        $setprofile = setprofile::first();
        $thumbnails = Thumbnail::latest()->get();

        return view('pages.admin.setprofile.index',[
            'home' => $setprofile,
            'thumbnails' => $thumbnails
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        ddd($request);
        $request->validate([
            'name' => 'required',
        ]);

        setprofile::create([
            'name' => $request->name
        ]);

        return redirect()
                    ->route('setprofile.index')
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
            'name' => 'required'
        ]);

        setprofile::where('id', $id)
                ->update([
                    'name' => $request->name
                ]);

        return redirect()
                    ->route('setprofile.index')
                    ->with('success', 'Sukses! 1 Data telah diperbarui');
    }

    public function thumbnail_destroy($id)
    {
        $item = setprofile::findorFail($id);

        $item->delete();

        return redirect()
                ->route('setprofile.index')
                ->with('success', 'Sukses! 1 Data Berhasil Dihapus');
    }

    public function home_store(Request $request)
    {
        $validated = $request->validate([
            'deskripsi_1' => 'required|string',
            'deskripsi_2' => 'required|string',
            'deskripsi_3' => 'required|string',
        ]);

        $home = setprofile::first();

        if ($home) {
            $home->update($validated);
        } else {
            setprofile::create($validated);
        }
        
        return redirect()
            ->route('setprofile.index')
            ->with('success-home', 'Setting Home berhasil disimpan.');
    }

    public function thumbnail_index()
    {
        $thumbnails = Thumbnail::latest()->get();

        return view('pages.admin.setprofile.index', compact('thumbnails'));
    }

    public function thumbnail_store(Request $request)
    {
        $validated = $request->validate([
            'jenis_thumbnail' => 'required|string|max:100',
            'nama_thumbnail' => 'required|string|max:255',
            'desc_ringkas' => 'nullable|string',
            'thumbnail_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('thumbnail_image')) {
            $path = $request->file('thumbnail_image')->store('thumbnails', 'public');
            $validated['thumbnail_image'] = $path;
        }

        Thumbnail::create($validated);

        return redirect()
            ->route('setprofile.index')
            ->with('success-thumbnail', 'Thumbnail berhasil disimpan!');
    }

    public function tentangkami_store(Request $request)
    {
        $validated = $request->validate([
            'deskripsi_pertama' => 'required|string',
            'deskripsi_opsional' => 'nullable|string',
            'deskripsi_ringkasan' => 'nullable|string',
            'image_tentangkami' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $tentangkami = setprofile::first();

        if ($request->hasFile('image_tentangkami')) {
            if ($tentangkami && $tentangkami->image_tentangkami && Storage::exists($tentangkami->image_tentangkami)) {
                Storage::delete($tentangkami->image_tentangkami);
            }

            $validated['image_tentangkami'] = $request->file('image_tentangkami')->store('tentangkami', 'public');
        }

        if ($tentangkami) {
            $tentangkami->update($validated);
        } else {
            setprofile::create($validated);
        }

        return back()->with('success-tentangkami', 'Bagian Tentang Kami berhasil disimpan.');
    }

    public function kontakkami_store(Request $request)
    {
        $validated = $request->validate([
            'no_telp' => 'required',
            'email' => 'required|string',
            'alamat' => 'required|string',
        ]);

        $home = setprofile::first();

        if ($home) {
            $home->update($validated);
        } else {
            setprofile::create($validated);
        }

        return redirect()
            ->route('setprofile.index')
            ->with('success-kontakkami', 'Setting Kontak Kami berhasil disimpan.');

    }
    
}
