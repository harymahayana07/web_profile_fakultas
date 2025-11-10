<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedbacks;
use Illuminate\Http\Request;


class FeedbackController extends Controller
{

    public function feedback_store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'q1_kemudahan_informasi' => 'required|integer|min:1|max:5',
            'q2_tampilan_layout' => 'required|integer|min:1|max:5',
            'q3_akses_perangkat' => 'required|integer|min:1|max:5',
            'q4_kecepatan_akses' => 'required|integer|min:1|max:5',
            'q5_navigasi' => 'required|integer|min:1|max:5',
            'q6_kelangkapan_informasi' => 'required|integer|min:1|max:5',
            'q7_keakuratan_informasi' => 'required|integer|min:1|max:5',
            'q8_pengumuman_berita' => 'required|integer|min:1|max:5',
            'ulasan_lain' => 'nullable|string|max:1000',
        ]);

        Feedbacks::create($validated);

        return redirect()->route('home')
            ->with('success-feedback', 'Terima kasih! Feedback Anda berhasil dikirim.');
    }

    public function index()
    {
        // Kalau request dari DataTables (AJAX)
        if (request()->ajax()) {
            $feedback = Feedbacks::latest()->get();

            return datatables()->of($feedback)
                ->addIndexColumn()
                ->addColumn('action', function ($item) {
                    return '
                    <form action="' . route('feedbacks.destroy', $item->id) . '" method="POST" class="d-inline">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin ingin hapus data ini?\')">Hapus</button>
                    </form>
                ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        // Data biasa untuk halaman awal
        $feedback = Feedbacks::all();

        $average = [
            'q1' => round($feedback->avg('q1_kemudahan_informasi'), 2),
            'q2' => round($feedback->avg('q2_tampilan_layout'), 2),
            'q3' => round($feedback->avg('q3_akses_perangkat'), 2),
            'q4' => round($feedback->avg('q4_kecepatan_akses'), 2),
            'q5' => round($feedback->avg('q5_navigasi'), 2),
            'q6' => round($feedback->avg('q6_kelangkapan_informasi'), 2),
            'q7' => round($feedback->avg('q7_keakuratan_informasi'), 2),
            'q8' => round($feedback->avg('q8_pengumuman_berita'), 2),
        ];

        return view('pages.admin.feedbacks.index', compact('average'));
    }
}
