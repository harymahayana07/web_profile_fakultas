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

    <title>Permohonan Cuti</title>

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
    <style>
        .section-heading .line-dec {
            width: 60px;
            height: 3px;
            background-color: #0d6efd;
            border-radius: 5px;
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }
    </style>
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

    <div id="contact" class="contact-us section py-5">
        <div class="container">
            <!-- Judul -->
            <div class="row">
                <div class="section-heading wow fadeIn" data-wow-duration="1s" data-wow-delay="0.5s">
                    <h6 class="text-primary fw-bold">Permohonan Cuti</h6>
                    <h3 class="fw-semibold mb-3">
                        Ajukan Permohonan Cuti <b class="text-primary">Sekarang</b>
                    </h3>
                    <div class="line-dec mx-auto mb-3"></div>
                    <p class="text-muted">
                        Silakan isi form berikut untuk mengajukan surat permohonan cuti anda. Pastikan semua data benar sebelum dikirim.
                    </p>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card-body p-md-5">
                    <div id="successMessage" class="alert alert-success d-none text-center shadow-sm p-4 rounded-3">
                        <h5 class="fw-bold">✅ Formulir Berhasil Dikirim!</h5>
                        Form sudah kamu isi, silakan cetak sendiri untuk proses pengajuan agar lebih cepat dan
                        diserahkan ke pihak kami.
                        </p>
                        <a href="#" id="printButton" class="btn btn-outline-primary mt-3">
                            Cetak Sekarang
                        </a>
                    </div>
                    <form id="permohonanForm" class="bg-light p-4 rounded-4 shadow-sm" action="{{ route('permohonan-cuti.store') }}" method="POST">
                        @csrf
                        <div class="row g-4">
                            <!-- Nama & NIM -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama_mahasiswa" class="form-label fw-semibold">Nama Mahasiswa</label>
                                    <input autocomplete="off" type="text" id="nama_mahasiswa" name="nama_mahasiswa" class="form-control form-control rounded-3" placeholder="Masukkan nama lengkap" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nim_mahasiswa" class="form-label fw-semibold">NIM</label>
                                    <input autocomplete="off" type="text" id="nim_mahasiswa" name="nim_mahasiswa" class="form-control form-control rounded-3" placeholder="Masukkan NIM" required>
                                </div>
                            </div>

                            <!-- fakultas -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fakultas" class="form-label fw-semibold">Fakultas</label>
                                    <select id="fakultas" name="fakultas" class="form-select form-select rounded-3" required>
                                        <option value="1" {{ (old('fakultas') == '1')? 'selected':''; }}>Dharma Duta, Brahma Widya, Dharma Sastra</option>
                                    </select>
                                </div>
                            </div>
                            <!-- jurusan -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jurusan" class="form-label fw-semibold">Jurusan</label>
                                    <select id="jurusan" name="jurusan" class="form-select form-select rounded-3" required>
                                        <option value="">-- Pilih Jurusan --</option>
                                        <option value="1" {{ (old('jurusan') == '1')? 'selected':''; }}>Dharma Duta</option>
                                        <option value="2" {{ (old('jurusan') == '2')? 'selected':''; }}>Brahma Widya</option>
                                        <option value="3" {{ (old('jurusan') == '3')? 'selected':''; }}>Dharma Sastra</option>
                                    </select>
                                </div>
                            </div>
                            <!-- prodi -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="prodi" class="form-label fw-semibold">Program Studi</label>
                                    <select name="prodi_id" class="form-select form-select rounded-3" required>
                                        <option value="">Pilih Prodi...</option>
                                        @foreach ($prodis as $prodi)
                                        <option value="{{ $prodi->id }}" {{ (old('prodi_id') == $prodi->id)? 'selected':''; }}>{{ $prodi->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <!-- tahun akademik -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tahun_akademik" class="form-label fw-semibold">Tahun Akademik</label>
                                    <select id="tahun_akademik" name="tahun_akademik" class="form-select form-select rounded-3" required>
                                        <option value="2025" {{ (old('tahun_akademik') == '2025')? 'selected':''; }}>2025</option>
                                        <option value="2026" {{ (old('tahun_akademik') == '2026')? 'selected':''; }}>2026</option>
                                        <option value="2027" {{ (old('tahun_akademik') == '2027')? 'selected':''; }}>2027</option>
                                    </select>
                                </div>
                            </div>
                            <!-- semester -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="semester" class="form-label fw-semibold">Semester</label>
                                    <select id="semester" name="semester" class="form-select form-select rounded-3" required>
                                        <option value="">-- Pilih Semester --</option>
                                        @for ($i = 1; $i <= 8; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                    </select>
                                </div>
                            </div>
                            <!-- alamat sekarang -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="alamat_sekarang" class="form-label fw-semibold">Alamat Sekarang</label>
                                    <input autocomplete="off" type="text" id="alamat_sekarang" name="alamat_sekarang" class="form-control form-control rounded-3" placeholder="Masukkan Alamat Lengkap saat ini" required>
                                </div>
                            </div>
                            <!-- Alasan cuti -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="alasan_cuti" class="form-label fw-semibold">Alasan Pengajuan Cuti</label>
                                    <textarea autocomplete="off" id="alasan_cuti" name="alasan_cuti" class="form-control form-control rounded-3" rows="4" placeholder="Tulis alasan mengajukan cuti..." required></textarea>
                                </div>
                            </div>
                            <!-- terhitung mulai semester -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="terhitung_mulai_semester" class="form-label fw-semibold">Terhitung Mulai Semester</label>
                                    <input autocomplete="off" type="number" id="terhitung_mulai_semester" name="terhitung_mulai_semester" class="form-control form-control rounded-3" placeholder="mulai semester berapa ..." required>
                                </div>
                            </div>

                            <!-- sks_yang_diperoleh_saat_ini -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sks_yang_diperoleh_saat_ini" class="form-label fw-semibold">SKS yang sudah diperoleh</label>
                                    <input autocomplete="off" type="number" id="terhitung_mulai_semester" name="sks_yang_diperoleh_saat_ini" class="form-control form-control rounded-3" placeholder="Jumlah sks yang sudah diambil ..." required>
                                </div>
                            </div>

                            <div class="col-12 text-center mt-3">
                                <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm">
                                    <i class="bi bi-send-fill me-2"></i> Kirim Permohonan
                                </button>
                            </div>
                        </div>
                    </form>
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
    <script>
        $('#permohonanForm').on('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('permohonan-cuti.store') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.success) {
                        $('#permohonanForm').fadeOut(400, function() {
                            $('#successMessage').removeClass('d-none').hide().fadeIn(600);
                            // Atur link cetak
                            $('#printButton').attr('href', 'permohonan-cuti/cetak/' + res.id);
                        });
                    }
                },
                error: function(xhr) {
                    alert('Gagal mengirim data. Pastikan semua kolom sudah diisi dengan benar.');
                }
            });
        });
    </script>
</body>

</html>