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
                            <img src="{{ url('/homepage/assets/images/visi-misi.jpeg') }}" class="img-baru" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6 align-self-center  wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                        <div class="about-right-content">
                            <div class="section-heading">
                                <h5 style="text-align: justify;">Visi, Misi, Tujuan dan Kebijakan Mutu</h5>
                                <div class="line-dec"></div>
                                <br>
                            </div>
                            <h6 style="font-weight: 500; text-align: justify;">
                                <strong style="margin-bottom: 5px;">Visi</strong>
                                <br><br>
                                &emsp13;&emsp13;&emsp13;Menjadi Pusat Kajian Hindu Yang Unggul Dan Berdaya Saing Dalam Menghasilkan Sumber Daya Manusia Yang Cerdas Dan Beradab Di Bidang Dharma Duta, Brahma Widya, Dharma Sastra Dan Artha Sastra Pada Tingkat Internasional Tahun 2030.
                                <br><br>
                                <strong style="margin-bottom: 5px;">Misi</strong><br>
                            </h6>
                            <div>
                                <table border="0" style="text-align: justify;">
                                    <tr>
                                        <td width="10%">1.</td>
                                        <td>Menyelenggarakan Pendidikan yang berbasis bidang Dharma Duta, Brahma Widya, Dharma Sastra, dan Artha Sastra yang berkualitas, efektif secara berkelanjutan.</td>
                                    </tr>
                                    <tr>
                                        <td>2.</td>
                                        <td>Menyelenggarakan penelitian dan pengabdian kepada masyarakat di bidang Dharma Duta, Brahma Widya Dharma Sastra Dan Artha Sastra guna memberi nilai tambah bagi pembangunan yang berkelanjutan.</td>
                                    </tr>
                                    <tr>
                                        <td>3.</td>
                                        <td>Mengembangkan organsasi dalam meningkatkan kualitas tata kelola yang baik (<i> good university govermance</i>), sehingga mampu mengakomodasi dan merespon perubahan secara strategis.</td>
                                    </tr>
                                    <tr>
                                        <td>4.</td>
                                        <td>Menjalin kerjasama yang produktif untuk menunjang kegiatan Tridharma perguruan tinggi secara berkelanjutan dengan kelembagaan pendidikan, pemerintahan, dunia usaha, dan dunia industri di tingkat daerah, nasional dan regional.</td>
                                    </tr>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection