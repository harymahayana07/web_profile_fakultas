@extends('layouts.admin')

@section('title', 'Feedbacks')

@section('container')
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="mail"></i><i data-feather="arrow-right"></i></div>
                            Data Feedback
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main page content-->
    <div class="container-xl px-4 mt-4">
        <div class="row">
            <div class="col-lg-12">
                <!-- Rata-rata hasil feedback -->
                <div class="card mb-4">
                    <div class="card-header fw-bold">Rata-Rata Penilaian</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th>Q1</th>
                                        <th>Q2</th>
                                        <th>Q3</th>
                                        <th>Q4</th>
                                        <th>Q5</th>
                                        <th>Q6</th>
                                        <th>Q7</th>
                                        <th>Q8</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ $average['q1'] }}</td>
                                        <td>{{ $average['q2'] }}</td>
                                        <td>{{ $average['q3'] }}</td>
                                        <td>{{ $average['q4'] }}</td>
                                        <td>{{ $average['q5'] }}</td>
                                        <td>{{ $average['q6'] }}</td>
                                        <td>{{ $average['q7'] }}</td>
                                        <td>{{ $average['q8'] }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Tabel Data Feedback -->
                <div class="card card-header-actions mb-4">
                    <div class="card-body">
                        <div class="table table-responsive">
                            <table class="table table-striped table-hover table-sm" id="crudTable">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Q1</th>
                                        <th>Q2</th>
                                        <th>Q3</th>
                                        <th>Q4</th>
                                        <th>Q5</th>
                                        <th>Q6</th>
                                        <th>Q7</th>
                                        <th>Q8</th>
                                        <th>Ulasan Lain</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>
@endsection

@push('addon-script')
<script>
    var datatable = $('#crudTable').DataTable({
        processing: true,
        serverSide: true,
        ordering: true,
        ajax: {
            url: '{!! url()->current() !!}',
        },
        columns: [{
                data: 'DT_RowIndex',
                orderable: false,
                searchable: false
            },
            {
                data: 'nama',
                name: 'namas',
                width: '15%'
            },
            {
                data: 'email',
                name: 'emails',
                width: '15%'
            },
            {
                data: 'q1_kemudahan_informasi',
                name: 'q1_kemudahan_informasi',
                width: '6%'
            },
            {
                data: 'q2_tampilan_layout',
                name: 'q2_tampilan_layout',
                width: '6%'
            },
            {
                data: 'q3_akses_perangkat',
                name: 'q3_akses_perangkat',
                width: '6%'
            },
            {
                data: 'q4_kecepatan_akses',
                name: 'q4_kecepatan_akses',
                width: '6%'
            },
            {
                data: 'q5_navigasi',
                name: 'q5_navigasi',
                width: '6%'
            },
            {
                data: 'q6_kelangkapan_informasi',
                name: 'q6_kelangkapan_informasi',
                width: '6%'
            },
            {
                data: 'q7_keakuratan_informasi',
                name: 'q7_keakuratan_informasi',
                width: '6%'
            },
            {
                data: 'q8_pengumuman_berita',
                name: 'q8_pengumuman_berita',
                width: '6%'
            },
            {
                data: 'ulasan_lain',
                name: 'ulasan_lain',
                width: '20%'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false,
                width: '10%'
            },
        ]
    });
</script>
@endpush