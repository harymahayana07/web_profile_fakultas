<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>Sistem Informasi Fakultas</title>

    <!-- Bootstrap core CSS -->
    <link href="{{ url('/homepage/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{ url('/homepage/assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ url('/homepage/assets/css/templatemo-digimedia-v3.css') }}">
    <link rel="stylesheet" href="{{ url('/homepage/assets/css/custom_rytech.css') }}">
    <link rel="stylesheet" href="{{ url('/homepage/assets/css/animated.css') }}">
    <link rel="stylesheet" href="{{ url('/homepage/assets/css/owl.css') }}">
    <!-- slick css -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
    <!-- template digitalmedia -->
</head>

<body>

    <!-- ***** Preloader Start ***** -->
    <div id="js-preloader" class="js-preloader">
        <div class="preloader-inner">
            <span class="dot"></span>
            <div class="dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
    <!-- ***** Preloader End ***** -->

    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky wow slideInDown" data-wow-duration="0.75s" data-wow-delay="0s">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="index.html" class="logo">
                            <img src="{{ url('/homepage/assets/images/FDDBWDS.png') }}" alt="">
                        </a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="#top" class="active">Home</a></li>
                            <li class="scroll-to-section"><a href="#about">Tentang Kami</a></li>
                            <li class="scroll-to-section"><a href="#services">Akademik</a></li>
                            <li class="scroll-to-section"><a href="#portfolio">Layanan</a></li>
                            <li class="scroll-to-section"><a href="#blog">Berita & Agenda</a></li>
                            <li class="scroll-to-section"><a href="#contact">Kontak</a></li>
                            <li class="scroll-to-section">
                                <div class="border-first-button"><a href="{{ url('/login') }}">Login</a></div>
                            </li>
                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->

    <div class="main-banner wow fadeIn" id="top" data-wow-duration="1s" data-wow-delay="0.5s">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-6 align-self-center">
                            <div class="left-content show-up header-text wow fadeInLeft" data-wow-duration="1s" data-wow-delay="1s">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <h6>{{ $setprofile->deskripsi_1 ?? 'Deskripsi_pertama' }}</h6>
                                        <h2>{{ $setprofile->deskripsi_2 ?? 'Deskripsi_kedua' }}</h2>
                                        <p>{{ $setprofile->deskripsi_3 ?? 'Deskripsi_ketiga' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="container-fluid wow fadeIn" data-wow-duration="1s" data-wow-delay="0.7s">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="loop owl-carousel">
                                            <!-- Loop Start -->
                                            <div class="item">
                                                <a href="#">
                                                    <div class="portfolio-item">
                                                        <div class="thumb">
                                                            <img src="{{ url('/homepage/assets/images/portfolio-01.jpg') }}" alt="">
                                                        </div>
                                                        <div class="down-content">
                                                            <h4>Event</h4>
                                                            <span>Test Event</span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <!-- Loop -->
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

    
   

    

   

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p>Copyright © Institut Agama Hindu Gde Pudja Mataram 2025
                    </p>
                </div>
            </div>
        </div>
    </footer>


    <!-- Scripts -->
    <script src="{{ url('/homepage/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ url('/homepage/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('/homepage/assets/js/owl-carousel.js') }}"></script>
    <script src="{{ url('/homepage/assets/js/animation.js') }}"></script>
    <script src="{{ url('/homepage/assets/js/imagesloaded.js') }}"></script>
    <script src="{{ url('/homepage/assets/js/custom.js') }}"></script>
    <!-- slick js -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.slider').slick({
                dots: true, // navigasi titik di bawah
                infinite: true, // loop
                speed: 500, // kecepatan animasi
                slidesToShow: 1, // berapa item tampil sekaligus
                slidesToScroll: 1, // geser berapa item per kali
                autoplay: true, // otomatis geser
                autoplaySpeed: 5000, // interval autoplay
            });
        });
    </script>
</body>

</html>