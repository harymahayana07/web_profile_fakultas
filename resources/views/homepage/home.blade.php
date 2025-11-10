@extends('layouts.main')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    .item {
        position: relative;
        width: 100%;
        overflow: hidden;
    }

    .item img {
        width: 100%;
        height: 80vh;
        object-fit: cover;
        filter: brightness(70%);
        border-radius: 10px;
    }

    .banner-caption {
        position: absolute;
        top: 92.3%;
        left: 20%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: #fff;
        background-color: #E9B63B;
        max-width: 41rem;
        width: 41rem;
        padding: 1.5rem;
        border-radius: 5px 50px 0px 0px;
    }

    .banner-caption h2 {
        font-size: 1.5rem;
        font-weight: bold;
        color: #5D866C;
    }

    .banner-caption p {
        font-size: 1.2rem;
        color: #2F5755;
    }

    @media (max-width: 768px) {
        .item {
            height: 65vh;
        }

        .item img {
            height: 65vh;
        }

        .banner-caption {
            position: absolute;
            top: 92.3%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: #fff;
            background-color: #E9B63B;
            max-width: 41rem;
            width: 19rem;
            padding: 1.5rem;
            border-radius: 20px 20px 0px 0px;
        }

        .banner-caption h2 {
            font-size: 1rem;
            font-weight: bold;
            color: #5D866C;
        }

        .banner-caption p {
            font-size: 0.78rem;
            color: #2F5755;
        }
    }
</style>

<!-- === SLIDER SECTION === -->
<div id="portfolio" class="our-portfolio section" style="padding-top: 110px;">
    <div class="container-fluid wow fadeIn" data-wow-duration="1s" data-wow-delay="0.7s">

        <!-- === OWL CAROUSEL WRAPPER === -->
        <div id="hero-slider" class="owl-carousel owl-theme">

            {{-- Loop data slide --}}
            @forelse($slides as $slide)
            <div class="item">
                <img src="{{ Storage::url($slide->thumbnail_image) }}" alt="{{ $slide->nama_thumbnail }}">
                <div class="banner-caption">
                    <h2>{{ $slide->nama_thumbnail ?? 'Judul Slide' }}</h2>
                    <p>{{ $slide->desc_ringkas ?? 'Deskripsi singkat untuk slide ini.' }}</p>
                </div>
            </div>
            @empty
            {{-- Default slide kalau tidak ada data --}}
            <div class="item">
                <img src="{{ asset('homepage/assets/images/portfolio-01.jpg') }}" alt="Default Slide">
                <div class="banner-caption">
                    <h2>Selamat Datang di Website IAHN Gde Pudja Mataram</h2>
                    <p>Portal informasi akademik, jadwal kuliah, dan layanan mahasiswa</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- === SECTION DESKRIPSI PROFIL === -->
<section class="py-5 text-center bg-light">
    <div class="container">
        <h6 class="text-primary fw-bold">{{ $setprofile->deskripsi_1 ?? 'Deskripsi Pertama' }}</h6>
        <h2 class="fw-semibold mb-3">{{ $setprofile->deskripsi_2 ?? 'Deskripsi Kedua' }}</h2>
        <p class="text-muted">{{ $setprofile->deskripsi_3 ?? 'Deskripsi Ketiga' }}</p>
    </div>
</section>

<div id="about" class="about section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-12 align-self-center  wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                        <div class="about-right-content">
                            <div class="section-heading">
                                <h5>Feedback Website</h5>
                                <p>terimakasih atas perhatianmu, berikan penilaian dan ulasan untuk website yang telah dibangun.</p>
                                <div class="line-dec"></div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    @if (session()->has('success-feedback'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ session('success-feedback') }}
                                        <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                    @endif

                                    <form action="{{ route('feedback.store') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label>Nama:</label>
                                            <input type="text" name="nama" class="form-control" required>
                                        </div>

                                        <div class="mb-3">
                                            <label>Email:</label>
                                            <input type="email" name="email" class="form-control" required>
                                        </div>

                                        <table class="table table-bordered">
                                            <thead>
                                                <tr class="text-center">
                                                    <th>Pertanyaan</th>
                                                    <th>1</th>
                                                    <th>2</th>
                                                    <th>3</th>
                                                    <th>4</th>
                                                    <th>5</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                $questions = [
                                                'q1_kemudahan_informasi' => 'Seberapa mudah Anda menemukan informasi yang Anda butuhkan di website ini?',
                                                'q2_tampilan_layout' => 'Apakah tampilan dan tata letak website ini mudah dipahami?',
                                                'q3_akses_perangkat' => 'Apakah menu dan fitur mudah diakses dari berbagai perangkat?',
                                                'q4_kecepatan_akses' => 'Apakah kecepatan website ini sudah memadai?',
                                                'q5_navigasi' => 'Apakah navigasi antar halaman terasa jelas dan tidak membingungkan?',
                                                'q6_kelangkapan_informasi' => 'Apakah informasi di website ini lengkap dan relevan?',
                                                'q7_keakuratan_informasi' => 'Seberapa akurat dan terbaru informasi akademik di website ini?',
                                                'q8_pengumuman_berita' => 'Apakah pengumuman atau berita akademik mudah ditemukan?',
                                                ];
                                                @endphp

                                                @foreach ($questions as $key => $text)
                                                <tr>
                                                    <td>{{ $text }}</td>
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <td class="text-center">
                                                        <input type="radio" name="{{ $key }}" value="{{ $i }}" required>
                                                        </td>
                                                        @endfor
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                        <div class="mb-3">
                                            <label>Ulasan / Saran Lainnya:</label>
                                            <textarea name="ulasan_lain" class="form-control" rows="4"></textarea>
                                        </div>

                                        <button type="submit" class="btn btn-primary">Kirim Feedback</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- === SECTION DESKRIPSI PROFIL === -->
<section class="py-5">
    <div class="container d-flex justify-content-end">
        <button class="btn btn-secondary d-flex align-items-center gap-1">
            <i class="bi bi-eye">️</i>
            <span>&nbsp;{{ $count }}</span>
        </button>
    </div>
</section>

<!-- Tambahkan ini kalau belum ada di layout -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
    $(document).ready(function() {
        $('#hero-slider').owlCarousel({
            items: 1,
            loop: true,
            margin: 0,
            autoplay: true,
            autoplayTimeout: 5000, // 5 detik
            autoplayHoverPause: false,
            dots: true,
            nav: false,
            animateOut: 'fadeOut',
            smartSpeed: 1000
        });
    });
</script>
@endsection