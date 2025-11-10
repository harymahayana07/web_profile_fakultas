@extends('layouts.main')

@section('content')
<!--  -->
<div id="portfolio" class="our-portfolio section">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="section-heading wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.3s">
                    <h6>📅 Persebaran Jadwal Kuliah</h6>
                    <p>Silakan filter berdasarkan program studi dan semester untuk melihat jadwal yang relevan.</p>
                    <div class="line-dec"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid wow fadeIn" data-wow-duration="1s" data-wow-delay="0.7s">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                {{-- FILTER --}}
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-3 col-md-4 mb-2">
                        <select id="filterProdi" class="form-select">
                            <option value="">-- Semua Prodi --</option>
                            @foreach($prodis as $prodi)
                            <option value="{{ $prodi->id }}">{{ $prodi->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-4 mb-2">
                        <select id="filterSemester" class="form-select">
                            <option value="">-- Semua Semester --</option>
                            <option value="1">Semester 1</option>
                            <option value="2">Semester 2</option>
                            <option value="3">Semester 3</option>
                            <option value="4">Semester 4</option>
                            <option value="5">Semester 5</option>
                            <option value="6">Semester 6</option>
                            <option value="7">Semester 7</option>
                            <option value="8">Semester 8</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-3 mb-2">
                        <button id="btnFilter" class="btn btn-primary w-100">Filter</button>
                    </div>
                </div>

                {{-- GRID VIEW --}}
                <div id="jadwalGrid" class="row g-4">
                    @include('jadwal-grid', ['jadwals' => $jadwals])
                </div>
            </div>
        </div>
    </div>
</div>
{{-- SCRIPT FILTER AJAX --}}
<script>
    document.getElementById('btnFilter').addEventListener('click', function() {
        let prodi = document.getElementById('filterProdi').value;
        let semester = document.getElementById('filterSemester').value;

        let url = "{{ route('jadwal.filter') }}" + `?prodi=${prodi}&semester=${semester}`;

        fetch(url)
            .then(response => response.text())
            .then(html => {
                document.getElementById('jadwalGrid').innerHTML = html;
            })
            .catch(err => {
                alert('Gagal memuat data jadwal.');
                console.error(err);
            });
    });
</script>
@endsection