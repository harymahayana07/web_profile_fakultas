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
                            <img src="{{ url('/homepage/assets/images/tenaga-pendidik-1.jpeg') }}" class="img-baru" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6 align-self-center  wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                        <div class="about-right-content">
                            <div class="section-heading">
                                <h6>Data Tenaga Kependidikan</h6>
                            </div>
                            <p style="text-align: justify;"><span>&emsp13;&emsp13;&emsp13;</span>Tenaga kependidikan adalah anggota masyarakat yang mengabdikan diri dan diangkat untuk menunjang penyelenggaraan pendidikan dengan tugas-tugas yang mendukung kegiatan administrasi dan teknis, bukan mengajar secara langsung. Mereka memiliki peran penting dalam kelancaran operasional lembaga pendidikan, seperti staf administrasi, pustakawan, laboran, teknisi, dan petugas kebersihan. </p>
                            <table border="0" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width:100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Tenaga Kependidikan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1.</td>
                                        <td>I Made Bayu Perdana, S.Kom.,M.Ak.</td>
                                    </tr>
                                    <tr>
                                        <td>2.</td>
                                        <td>I Ketut Budi Sastrawan, S.E.</td>
                                    </tr>
                                    <tr>
                                        <td>3.</td>
                                        <td>Ida Bagus Kemenuh, S.M.</td>
                                    </tr>
                                    <tr>
                                        <td>4.</td>
                                        <td>Ni Nyoman Sari, S.Pd.</td>
                                    </tr>
                                    <tr>
                                        <td>5.</td>
                                        <td>Ni Putu Reni Permitasari, S.Keb</td>
                                    </tr>
                                    <tr>
                                        <td>6.</td>
                                        <td>Diah Novitasari, S.P.</td>
                                    </tr>
                                    <tr>
                                        <td>7.</td>
                                        <td>Putu Ananda Pradnya Wirawan, S.Kom.,S.I.Kom.</td>
                                    </tr>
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