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
                            <img src="{{ url('/homepage/assets/images/data-dosen.jpeg') }}" class="img-baru" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6 align-self-center  wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                        <div class="about-right-content">
                            <div class="section-heading">
                                <h6>Data Dosen</h6>
                            </div>
                            <p style="text-align: justify;"><span>&emsp13;&emsp13;&emsp13;</span>Dosen adalah pendidik profesional dan ilmuwan di perguruan tinggi yang bertugas mengembangkan, menyebarluaskan, dan mengaplikasikan ilmu pengetahuan, teknologi, dan seni melalui kegiatan pendidikan, penelitian, dan pengabdian kepada masyarakat (Tri Dharma Perguruan Tinggi). Tugas mereka mencakup mengajar, membimbing mahasiswa, serta melakukan penelitian dan publikasi ilmiah di bidang keahliannya. </p>
                            <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width:100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Dosen</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dosens as $index => $dosen)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $dosen->name }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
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