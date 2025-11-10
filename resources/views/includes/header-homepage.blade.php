<header class="header-area header-sticky" style="background-color: #3A6F43;">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- Logo -->
                    <a href="{{ route('home') }}" class="logo">
                        <img src="{{ url('/homepage/assets/images/logo-fakultas.png') }}" alt="Logo">
                    </a>

                    <!-- Tombol Hamburger -->
                    <div class="menu-toggle" id="mobile-menu">
                        <span class="bar"></span>
                        <span class="bar"></span>
                        <span class="bar"></span>
                    </div>

                    <!-- Menu -->
                    <ul class="nav">
                        <li>
                            <a href="{{ route('home') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
                        </li>

                        <!-- Tentang Kami dengan Hover -->
                        <li class="dropdown">
                            <a href="#" class="{{ request()->is('tentang*') ? 'active' : '' }}">
                                Tentang Kami <i class="fa fa-chevron-down"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a href="{{ route('sejarah') }}"><span style="font-size: 10px;margin-left: 10px;">Sejarah</span></a></li>
                                <li><a href="{{ route('visi-misi') }}"><span style="font-size: 10px; margin-left: 10px;">Visi &amp; Misi</span></a></li>
                                <li><a href="{{ route('struktur-organisasi') }}"><span style="font-size: 10px;margin-left: 10px;">Struktur Organisasi</span></a></li>
                                <li><a href="{{ route('data-dosen') }}"><span style="font-size: 10px;margin-left: 10px;">Data Dosen</span></a></li>
                                <li><a href="{{ route('tenaga-kependidikan') }}"><span style="font-size: 10px;margin-left: 10px;">Tenaga Kependidikan</span></a></li>
                                <li></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="{{ request()->is('akademik*') ? 'active' : '' }}">
                                Akademik <i class="fa fa-chevron-down"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a href="{{ route('program-studi') }}"><span style="font-size: 10px;margin-left: 10px;">Program Studi</span></a></li>
                                <li><a href="#"><span style="font-size: 10px; margin-left: 10px;">Kehidupan Kampus</span></a></li>
                                <li><a href="#"><span style="font-size: 10px;margin-left: 10px;">Panduan dan Peraturan</span></a></li>
                                <li></li>
                            </ul>
                        </li>

                        <li><a href="{{ route('layanan') }}" class="{{ request()->is('layanan') ? 'active' : '' }}">Layanan</a></li>
                        <li><a href="{{ route('berita') }}" class="{{ request()->is('berita') ? 'active' : '' }}">Berita</a></li>
                        <li><a href="{{ route('kontak') }}" class="{{ request()->is('kontak') ? 'active' : '' }}">Kontak</a></li>
                        <li>
                            <div class="border-first-button">
                                <a href="{{ url('/login') }}">Login</a>
                            </div>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <div class="nav-mobile-new" id="nav-mobile-new">
        <ul>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li class="mobile-dropdown">
                <a href="#">Tentang Kami <i class="fa fa-chevron-down"></i></a>
                <ul class="mobile-submenu">
                    <li><a href="{{ route('sejarah') }}">Sejarah</a></li>
                    <li><a href="{{ route('visi-misi') }}">Visi & Misi</a></li>
                    <li><a href="{{ route('struktur-organisasi') }}">Struktur Organisasi</a></li>
                    <li><a href="{{ route('data-dosen') }}">Data Dosen</a></li>
                    <li><a href="{{ route('tenaga-kependidikan') }}">Tenaga Kependidikan</a></li>
                </ul>
            </li>
            <li class="mobile-dropdown">
                <a href="#">Akademik <i class="fa fa-chevron-down"></i></a>
                <ul class="mobile-submenu">
                    <li><a href="{{ route('program-studi') }}">Program Studi</a></li>
                    <li><a href="#">Panduan dan Peraturan</a></li>
                </ul>
            </li>
            <li><a href="{{ route('layanan') }}">Layanan</a></li>
            <li><a href="{{ route('berita') }}">Berita</a></li>
            <li><a href="{{ route('kontak') }}">Kontak</a></li>
            <li>
                <div class="border-first-button"><a href="{{ url('/login') }}">Login</a></div>
            </li>
        </ul>
    </div>

</header>

<style>
    /* ====== FORCE DROPDOWN HOVER ====== */

    .main-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
    }

    .nav li.dropdown {
        position: relative !important;
    }

    .nav li .dropdown-menu {
        display: none !important;
        position: absolute !important;
        top: 100% !important;
        left: 0 !important;
        min-width: 200px !important;
        background: #fff !important;
        border-radius: 8px !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15) !important;
        z-index: 999 !important;
    }

    .nav li.dropdown:hover>.dropdown-menu {
        display: block !important;
    }

    .nav li .dropdown-menu li a {
        border: 2px solid #007bff;
        border-radius: 8px;
        color: #fff;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        text-align: left;
        justify-content: center;
    }

    .nav li .dropdown-menu li a:hover {
        background-color: #FFDE63;
        color: white;
        box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
    }


    @media (max-width: 1100px) {

        /* ======= HAMBURGER TO X ======= */
        .menu-toggle {
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 30px;
            height: 25px;
            cursor: pointer;
            position: relative;
            z-index: 10000;
        }

        .menu-toggle .bar {
            width: 100%;
            height: 3px;
            background-color: #333;
            margin: 4px 0;
            border-radius: 2px;
            transition: all 0.4s ease;
        }

        /* Saat aktif (jadi X) */
        .menu-toggle.active .bar:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .menu-toggle.active .bar:nth-child(2) {
            opacity: 0;
        }

        .menu-toggle.active .bar:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
        }

        .menu-toggle {
            display: flex;
        }

        .nav {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #fff;
            flex-direction: column;
            align-items: flex-start;
            padding: 10px 0;
            display: none;
            border-top: 1px solid #ddd;
            z-index: 9999;
        }

        .nav.active {
            display: flex;
            animation: fadeIn 0.3s ease-in-out;
        }

        .nav li {
            width: 100%;
            position: relative;
        }

        .nav li a {
            display: block;
            width: 100%;
            padding: 12px 20px;
            color: #333 !important;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        /* Style panah dropdown */
        .nav li.dropdown>a i {
            float: right;
            margin-right: 10px;
            transition: transform 0.3s;
        }

        .nav li.dropdown.open>a i {
            transform: rotate(180deg);
        }

        /* Dropdown menu di mobile */
        .nav li.dropdown .dropdown-menu {
            position: static !important;
            display: none !important;
            box-shadow: none !important;
            background: #f9f9f9 !important;
            border-radius: 0 !important;
            padding: 5px 0 5px 15px !important;
            width: 100%;
            animation: dropdownSlide 0.3s ease-in-out;
        }

        .nav li.dropdown.open>.dropdown-menu {
            display: block !important;
        }

        .nav li .dropdown-menu li a {
            border: none !important;
            color: #333 !important;
            background: transparent !important;
            padding: 8px 15px !important;
            font-size: 14px !important;
        }

        .nav li .dropdown-menu li a:hover {
            background-color: #007bff !important;
            color: #fff !important;
            border-radius: 4px !important;
        }



        /* Efek animasi */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes dropdownSlide {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    }

    /* ====== MENU MOBILE BARU ====== */
    .nav-mobile-new {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background: white;
        transform: translateY(-100%);
        transition: transform 0.4s ease;
        z-index: 1500;
        padding-top: 80px;
        display: flex;
        align-items: flex-start;
    }

    .nav-mobile-new.active {
        transform: translateY(0);
    }

    .nav-mobile-new ul {
        list-style: none;
        width: 90%;
        padding: 0;
    }

    .nav-mobile-new ul li {
        margin-bottom: 15px;
    }

    .nav-mobile-new ul li a {
        display: block;
        font-size: 18px;
        color: #333;
        font-weight: 600;
        text-decoration: none;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
        text-align: left;
        margin-left: 4rem;
    }

    .nav-mobile-new ul li a:hover {
        color: #007bff;
    }

    /* ====== SUBMENU MOBILE ====== */
    .mobile-dropdown {
        position: relative;
    }

    .mobile-dropdown>a i {
        float: right;
        transition: transform 0.3s;
    }

    .mobile-dropdown.open>a i {
        transform: rotate(180deg);
    }

    .mobile-submenu {
        display: none;
        padding-left: 15px;
    }

    .mobile-dropdown.open .mobile-submenu {
        display: block;
    }

    .mobile-submenu li a {
        font-size: 14px !important;
        color: #555;
        padding: 8px 0;
        border-bottom: none;
        margin-left: 5rem !important;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const menuToggle = document.getElementById("mobile-menu");
        const nav = document.querySelector(".nav");
        const dropdowns = document.querySelectorAll(".nav li.dropdown > a");

        // Toggle menu mobile + animasi hamburger ke X
        menuToggle.addEventListener("click", function() {
            this.classList.toggle("active");
            nav.classList.toggle("active");
        });

        // Dropdown di mobile: klik untuk buka/tutup
        dropdowns.forEach((dropdownLink) => {
            dropdownLink.addEventListener("click", function(e) {
                if (window.innerWidth <= 1100) {
                    e.preventDefault();
                    const parent = this.parentElement;
                    parent.classList.toggle("open");
                }
            });
        });
    });

    document.addEventListener("DOMContentLoaded", function() {
        const menuToggle = document.getElementById("mobile-menu");
        const mobileNav = document.getElementById("nav-mobile-new");
        const dropdownLinks = document.querySelectorAll(".mobile-dropdown > a");

        menuToggle.addEventListener("click", function() {
            this.classList.toggle("active");
            mobileNav.classList.toggle("active");
        });

        dropdownLinks.forEach(link => {
            link.addEventListener("click", function(e) {
                e.preventDefault();
                this.parentElement.classList.toggle("open");
            });
        });
    });
</script>