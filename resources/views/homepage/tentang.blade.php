@extends('layouts.main')

@section('content')
<div id="about" class="about section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="about-left-image  wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.5s">
                            <img src="{{ url('/homepage/assets/images/about-dec-v3.png') }}" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6 align-self-center  wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                        <div class="about-right-content">
                            <div class="section-heading">
                                <h6>Tentang Kami</h6>
                                <h4>{{ $setprofile->deskripsi_pertama ?? 'Deskripsi Pertama' }} <em>{{ $setprofile->deskripsi_opsional ?? 'deskripsi Opsional' }}</em></h4>
                                <div class="line-dec"></div>
                            </div>
                            <p>{{ $setprofile->deskripsi_ringkasan ?? 'Deskripsi Ringkasan' }}</p>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="border-first-button scroll-to-section">
                                        <a href="#">Selengkapnya</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection