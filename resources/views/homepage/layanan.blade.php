@extends('layouts.main')

@section('content')
<div id="portfolio" class="our-portfolio section">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="section-heading wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.3s">
                    <h6>Layanan</h6>
                    <h4>Pelayanan Terkait Kemahasiswaan & <em>Sistem Informasi</em></h4>
                    <div class="line-dec"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid wow fadeIn" data-wow-duration="1s" data-wow-delay="0.7s">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="menu d-flex flex-wrap justify-content-center gap-3">

                    <a href="{{ route('permohonan.pkl') }}" class="menu-card active">
                        <div class="menu-content">
                            <h5>Permohonan Lokasi PKL</h5>
                            <p>Pengisian Informasi lengkap untuk Program PKL.</p>
                        </div>
                    </a>

                    <a href="{{ route('permohonan.aktif') }}" class="menu-card active">
                        <div class="menu-content">
                            <h5>Permohonan Aktif</h5>
                            <p>Pengisian Form untuk Permohonan Aktif Kuliah.</p>
                        </div>
                    </a>

                    <a href="{{ route('permohonan.cuti') }}" class="menu-card active">
                        <div class="menu-content">
                            <h5>Pengajuan Cuti</h5>
                            <p>Pengajuan Cuti yang mudah dan .</p>
                        </div>
                    </a>

                    <a href="{{ route('persebaran.jadwal') }}" class="menu-card active">
                        <div class="menu-content">
                            <h5>Persebaran Jadwal</h5>
                            <p>Jadwal kegiatan perkuliahan untuk tiap prodi dan semester.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection