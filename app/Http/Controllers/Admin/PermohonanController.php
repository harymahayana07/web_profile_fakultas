<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aktif;
use App\Models\Cuti;
use Illuminate\Http\Request;

use App\Models\Jadwal;
use App\Models\Pkl;
use App\Models\Prodi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PermohonanController extends Controller
{

    public function cuti()
    {
        $prodi = Prodi::all();
        return view('permohonan-cuti', [
            'prodis' => $prodi
        ]);
    }

    public function cuti_store(Request $request)
    {
        $validated = $request->validate([
            'nama_mahasiswa' => 'required|string|max:255',
            'nim_mahasiswa' => 'required|string|max:50',
            'fakultas' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'semester' => 'required|string|max:255',
            'prodi_id' => 'required',
            'tahun_akademik' => 'required',
            'alamat_sekarang' => 'required|string|max:500',
            'alasan_cuti' => 'required|string|max:700',
            'terhitung_mulai_semester' => 'required|string|max:20',
            'sks_yang_diperoleh_saat_ini' => 'required|string|max:50',
        ]);

        $permohonan = Cuti::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Permohonan Cuti berhasil dikirim!',
            'id' => $permohonan->id,
        ]);
    }

    public function cuti_cetak($id)
    {
        $cuti = Cuti::with(['prodi'])->findOrFail($id);

        $pdf = Pdf::loadView('cetak-permohonan-cuti', compact('cuti'))->setPaper('F4', 'portrait');

        return $pdf->stream('Surat_Permohonan_Cuti_' . $cuti->nama_mahasiswa . '.pdf');
    }

    public function aktif()
    {
        $prodi = Prodi::all();
        return view('permohonan-aktif-kuliah', [
            'prodis' => $prodi
        ]);
    }

    public function aktif_store(Request $request)
    {
        $validated = $request->validate([
            'nama_mahasiswa' => 'required|string|max:255',
            'nim_mahasiswa' => 'required|string|max:50',
            'tempat_lahir' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'jurusan' => 'required|string|max:255',
            'prodi_id' => 'required',
            'semester' => 'required|integer|min:1|max:8',
            'alamat' => 'required|string|max:255',
            'no_telp' => 'required|string|max:20',
            'alasan' => 'required|string|max:500',
        ]);

        $permohonan = Aktif::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Permohonan aktif kuliah berhasil dikirim!',
            'id' => $permohonan->id,
        ]);
    }

    public function aktif_cetak($id)
    {
        $permohonan = Aktif::with(['prodi'])->findOrFail($id);

        $pdf = Pdf::loadView('cetak-permohonan-aktif', compact('permohonan'))->setPaper('A4', 'portrait');

        return $pdf->stream('Surat_Permohonan_Aktif_' . $permohonan->nama_mahasiswa . '.pdf');
    }

    public function pkl()
    {
        $prodi = Prodi::all();
        return view('permohonan-lokasi-pkl', [
            'prodis' => $prodi
        ]);
    }

    public function pkl_store(Request $request)
    {
        $validated = $request->validate([
            'nama_mahasiswa' => 'required|string|max:255',
            'nim_mahasiswa' => 'required|string|max:50',
            'prodi_id' => 'required',
            'fakultas' => 'required|string|max:255',
            'no_telp' => 'required|string|max:20',
            'lokasi_pkl' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
        ]);

        $permohonan = Pkl::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Permohonan Lokasi PKL berhasil dikirim!',
            'id' => $permohonan->id,
        ]);
    }

    public function pkl_cetak($id)
    {
        $permohonan = Pkl::with(['prodi'])->findOrFail($id);

        $pdf = Pdf::loadView('cetak-permohonan-lokasi-pkl', compact('permohonan'))->setPaper('A4', 'portrait');

        return $pdf->stream('Surat_Permohonan_PKL_' . $permohonan->nama_mahasiswa . '.pdf');
    }

    public function jadwal()
    {
        $jadwals = Jadwal::all();
        $prodis = Prodi::all();
        return view('persebaran-jadwal', compact('prodis', 'jadwals'));
    }

    public function filter_jadwal(Request $request)
    {
        $query = Jadwal::query();

        if ($request->filled('prodi')) {
            $query->where('prodi_id', $request->prodi);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $jadwals = $query->latest()->get();

        return view('jadwal-grid', compact('jadwals'));
    }


    public function download_jadwal($id)
    {
        $item = Jadwal::with('prodi')->findOrFail($id);
        $prodiName = $item->prodi->name;
        $semester = $item->semester;
        $newName = "Jadwal_{$prodiName}_Semester_{$semester}.pdf";
        return Storage::download($item->jadwal_file, $newName);
    }

    public function cobaCetak()
    {
        return view('pages.admin.letter.cetak-disposisi');
    }
}
