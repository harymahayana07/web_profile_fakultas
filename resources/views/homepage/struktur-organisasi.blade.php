@extends('layouts.main')

@section('content')
<style>
    .img-baru {
        width: 500px;
    }

    @media (max-width: 1100px) {
        .img-baru {
            width: 370px;
        }
    }
</style>
<div id="about" class="about section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="about-left-image  wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.5s">
                            <img src="{{ url('/homepage/assets/images/struktur-organisasi2.png') }}" class="img-baru" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6 align-self-center  wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                        <div class="about-right-content">
                            <div class="section-heading">
                                <h6>Struktur Organisasi Kami</h6>
                                </em></h4>
                            </div>
                            <p>Struktur Organisasi di Fakultas Kami</p>

                        </div>
                    </div>
                    <div class="col-lg-12">
                        <p>
                            <br>
                            <br>
                            <br>
                            <br>
                            <br>
                            <br>
                            <br>
                            <br>
                            <br>
                            <br>
                            <br>
                            <br>
                            <br>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection