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

    @include('includes.header-homepage')

    @yield('content')

    @include('includes.footer-homepage')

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