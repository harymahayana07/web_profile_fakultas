@extends('layouts.admin')

@section('title')
Pengajuan Lokasi PKL
@endsection

@section('container')
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="mail"></i><i data-feather="arrow-right"></i></div>
                            Data Pengajuan PKL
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
                <div class="card card-header-actions mb-4">
                    <div class="card-body">
                        <div class="table table-responsive">
                            <table class="table table-striped table-hover table-sm" id="crudTable">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama</th>
                                        <th>Nim</th>
                                        <th>No. HP</th>
                                        <th>Lokasi PKL</th>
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
                "data": 'DT_RowIndex',
                orderable: false,
                searchable: false
            },
            {
                data: 'nama_mahasiswa',
                name: 'Nama',
                width: '30%'
            },
            {
                data: 'nim_mahasiswa',
                name: 'NIM',
                width: '10%'
            },
            {
                data: 'no_telp',
                name: 'No. HP',
                width: '15%'
            },
            {
                data: 'lokasi_pkl',
                name: 'Lokasi Pengajuan PKL',
                width: '35%'
            },
            {
                data: 'action',
                name: 'Aksi',
                orderable: false,
                searcable: true,
                width: '10%'
            },
        ]
    });
</script>
@endpush