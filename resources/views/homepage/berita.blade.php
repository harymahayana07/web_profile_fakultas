@extends('layouts.main')

@section('content')
<style>
    .img_baru {
        width: 300px!important;
        max-width: 400px!important;
    }
</style>
<div id="blog" class="blog">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 offset-lg-4  wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.3s">
                <div class="section-heading">
                    <h6>Berita & Agenda Terbaru</h6>
                    <h4>Pengumuman & Berita Penting <em>Terbaru</em></h4>
                    <div class="line-dec"></div>
                </div>
            </div>
            <div class="col-lg-6 show-up wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.3s">
                <div class="blog-posts">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="post-item">
                                <div class="thumb">
                                    <a href="#"><img src="{{ url('/homepage/assets/images/slide_1.jpeg') }}" class="img_baru" alt=""></a>
                                </div>
                                <div class="right-content">
                                    <span class="category">Pengumuman</span>
                                    <span class="date">21 Oktober 2025</span>
                                    <a href="#">
                                        <h4>Pengumuman Pendaftaran Wisuda Periode November 2025</h4>
                                    </a>
                                    <p>Diumumkan kepada seluruh mahasiswa tingkat akhir bahwa pendaftaran wisuda periode November 2025 telah dibuka. Silakan melengkapi berkas di bagian akademik.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="post-item">
                                <div class="thumb">
                                    <a href="#"><img src="{{ url('/homepage/assets/images/data-dosen.jpeg') }}" class="img_baru" alt=""></a>
                                </div>
                                <div class="right-content">
                                    <span class="category">Berita</span>
                                    <span class="date">18 Oktober 2025</span>
                                    <a href="#">
                                        <h4>Dosen IAHN Gde Pudja Raih Penghargaan Nasional</h4>
                                    </a>
                                    <p>Salah satu dosen Fakultas Dharma Duta berhasil meraih penghargaan Nasional dalam bidang Pengabdian Masyarakat. Prestasi ini menjadi kebanggaan bagi seluruh civitas akademika.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="post-item last-post-item">
                                <div class="thumb">
                                    <a href="#"><img src="{{ url('/homepage/assets/images/slide_3.jpeg') }}" class="img_baru" alt=""></a>
                                </div>
                                <div class="right-content">
                                    <span class="category">Event</span>
                                    <span class="date">15 Oktober 2025</span>
                                    <a href="#">
                                        <h4>Seminar Nasional: Spiritualitas dan Digitalisasi Pendidikan</h4>
                                    </a>
                                    <p>IAHN Gde Pudja Mataram menggelar seminar nasional dengan tema "Membangun Spiritualitas di Era Digital". Acara dihadiri akademisi dan mahasiswa dari berbagai perguruan tinggi.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.3s">
                <div class="blog-posts">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="post-item">
                                <div class="thumb">
                                    <a href="#"><img src="{{ url('/homepage/assets/images/blog-post-02.jpg') }}" class="img_baru" alt=""></a>
                                </div>
                                <div class="right-content">
                                    <span class="category">Pengumuman</span>
                                    <span class="date">10 Oktober 2025</span>
                                    <a href="#">
                                        <h4>Perpanjangan Jadwal Ujian Tengah Semester (UTS)</h4>
                                    </a>
                                    <p>Diberitahukan kepada seluruh mahasiswa bahwa jadwal UTS diperpanjang hingga tanggal 20 Oktober 2025. Mohon segera menyesuaikan jadwal masing-masing.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="post-item">
                                <div class="thumb">
                                    <a href="#"><img src="{{ url('/homepage/assets/images/slide_2.jpeg') }}" class="img_baru" alt=""></a>
                                </div>
                                <div class="right-content">
                                    <span class="category">Berita</span>
                                    <span class="date">5 Oktober 2025</span>
                                    <a href="#">
                                        <h4>IAHN Gde Pudja Gelar Lomba Debat Keagamaan</h4>
                                    </a>
                                    <p>Kegiatan ini diikuti oleh mahasiswa dari berbagai fakultas untuk meningkatkan kemampuan argumentasi dan pemahaman nilai-nilai keagamaan Hindu di era globalisasi.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="post-item last-post-item">
                                <div class="thumb">
                                    <a href="#"><img src="{{ url('/homepage/assets/images/blog-post-04.jpg') }}" class="img_baru" alt=""></a>
                                </div>
                                <div class="right-content">
                                    <span class="category">Event</span>
                                    <span class="date">30 September 2025</span>
                                    <a href="#">
                                        <h4>Pelatihan Public Speaking untuk Mahasiswa</h4>
                                    </a>
                                    <p>Kegiatan ini bertujuan meningkatkan kepercayaan diri dan kemampuan komunikasi publik mahasiswa. Narasumber berasal dari kalangan profesional dan akademisi.</p>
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