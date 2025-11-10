@extends('layouts.main')

@section('content')
<style>
    /* === Gaya Umum === */
    .prodi-section {
        padding: 120px 0;
        text-align: center;
    }

    .prodi-section h4 {
        font-weight: 700;
        color: #333;
        margin-bottom: 15px;
        font-size: 1.8rem;
    }

    .prodi-section p.desc {
        max-width: 800px;
        margin: 0 auto 40px;
        color: #555;
        line-height: 1.7;
        font-size: 15px;
        text-align: justify;
    }

    /* === Grid Prodi === */
    .prodi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 25px;
        justify-content: center;
    }

    .prodi-card {
        background: #ffffff;
        border: 2px solid #007bff;
        border-radius: 12px;
        padding: 25px 20px;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        cursor: pointer;
    }

    .prodi-card:hover {
        background: #007bff;
        color: #fff;
        transform: translateY(-6px);
        box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3);
    }

    .prodi-card h5 {
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 1rem;
    }

    .prodi-card p {
        font-size: 14px;
        color: #666;
        margin: 0;
    }

    .prodi-card:hover p {
        color: #f1f1f1;
    }

    /* === Responsif Mobile === */
    @media (max-width: 768px) {
        .prodi-section h4 {
            font-size: 1.4rem;
        }

        .prodi-section p.desc {
            font-size: 14px;
            margin-bottom: 30px;
        }

        .prodi-card {
            padding: 20px 15px;
        }
    }
</style>

<div class="prodi-section wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.3s">
    <div class="container">
        <h4>Program Studi di IAHN Gde Pudja Mataram</h4>

        <p class="desc">
            <strong>Program Studi (Prodi)</strong> adalah satuan pendidikan dan pembelajaran yang mengkaji suatu bidang ilmu tertentu di perguruan tinggi.
            Di Institut Agama Hindu Negeri (IAHN) Gde Pudja Mataram, setiap Prodi dirancang untuk menghasilkan lulusan yang memiliki kompetensi
            akademik, spiritual, dan profesional sesuai dengan nilai-nilai agama Hindu serta kebutuhan masyarakat modern.
            <br><br>
            Berikut adalah daftar program studi yang tersedia di lingkungan IAHN Gde Pudja Mataram:
        </p>

        <div class="prodi-grid">
            @forelse($prodis as $prodi)
            <div class="prodi-card">
                <h5>{{ $prodi['name'] }}</h5>
                <p>{{ $prodi['akreditas'] }}</p>
            </div>
            @empty
            <p class="text-muted w-100">Belum ada data program studi yang tersedia.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection