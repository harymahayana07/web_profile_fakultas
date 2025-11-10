@extends('layouts.admin')

@section('title')
Data Mahasiswa
@endsection

@section('container')
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="user"></i></div>
                            Data Mahasiswa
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
                    <div class="card-header">
                        List Data Mahasiswa
                        <a class="btn btn-sm btn-primary" href="{{ route('mahasiswa.create') }}" data-bs-toggle="modal" data-bs-target="#createModal">
                            Tambah Data
                        </a>
                    </div>
                    <div class="card-body">
                        {{-- Alert --}}
                        @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif
                        @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif
                        {{-- List Data --}}
                        <div class="table table-responsive">
                            <table class="table table-striped table-hover table-sm" id="crudTable">
                                <thead>
                                    <tr>
                                        <th width="10">No.</th>
                                        <th>Nama Mahasiswa</th>
                                        <th>Semester</th>
                                        <th>IPK</th>
                                        <th>Status Keaktifan</th>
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
{{-- Modal Add --}}
<div class="modal fade" id="createModal" role="dialog" aria-labelledby="createModal" aria-hidden="true" style="overflow:hidden;">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createModal">Tambah Data Mahasiswa</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('mahasiswa.store') }}" method="POST">
                @csrf
                <div class="modal-body">

                    {{-- Nama Mahasiswa --}}
                    <div class="mb-1">
                        <label for="nama" class="form-label">Nama Mahasiswa</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Mahasiswa..." value="{{ old('nama') }}" required>
                    </div>

                    <div class="row">
                        {{-- NIM --}}
                        <div class="col-md-6 mb-1">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM..." value="{{ old('nim') }}" required>
                        </div>

                        {{-- Semester --}}
                        <div class="col-md-6 mb-1">
                            <label for="semester" class="form-label">Semester</label>
                            <select name="semester" class="form-control" required>
                                @for ($i = 1; $i <= 8; $i++)
                                    <option value="{{ $i }}" {{ old('semester') == $i ? 'selected' : '' }}>
                                    {{ $i }} ({{ ['Satu','Dua','Tiga','Empat','Lima','Enam','Tujuh','Delapan'][$i-1] }})
                                    </option>
                                    @endfor
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Prodi --}}
                        <div class="col-md-6 mb-1">
                            <label for="prodi_id" class="form-label">Program Studi</label>
                            <select name="prodi_id" class="form-control" required>
                                <option value="">-- Pilih Prodi --</option>
                                @foreach ($prodis as $prodi)
                                <option value="{{ $prodi->id }}" {{ old('prodi_id') == $prodi->id ? 'selected' : '' }}>
                                    {{ $prodi->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Jenis Kelamin --}}
                        <div class="col-md-6 mb-1">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control" required>
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Status --}}
                        <div class="col-md-6 mb-1">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" class="form-control" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Cuti" {{ old('status') == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                <option value="Lulus" {{ old('status') == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                <option value="DO" {{ old('status') == 'DO' ? 'selected' : '' }}>Drop Out</option>
                            </select>
                        </div>

                        {{-- IPK --}}
                        <div class="col-md-6 mb-1">
                            <label for="ipk" class="form-label">IPK</label>
                            <input type="number" step="0.01" name="ipk" class="form-control" placeholder="Masukkan IPK..." value="{{ old('ipk') }}" required>
                        </div>
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-1">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Masukkan Alamat..." required>{{ old('address') }}</textarea>
                    </div>

                    <div class="row">
                        {{-- Nomor Telepon --}}
                        <div class="col-md-6 mb-1">
                            <label for="phone" class="form-label">No. Telepon</label>
                            <input type="text" name="phone" class="form-control" placeholder="Masukkan Nomor Telepon..." value="{{ old('phone') }}" required>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6 mb-1">
                            <label for="email" class="form-label">E-Mail</label>
                            <input type="email" name="email" class="form-control" placeholder="Masukkan Email..." value="{{ old('email') }}" required>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>
{{-- Modal Update --}}
@foreach ($mahasiswa as $item)
@php
$id = $item->id;
$name = $item->name;
$address = $item->address;
$phone = $item->phone;
$email = $item->email;
@endphp
<div class="modal fade" id="updateModal{{ $id }}" role="dialog" aria-labelledby="createModal" aria-hidden="true" style="overflow:hidden;">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateModal{{ $id }}">Ubah Data</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('mahasiswa.update', $item->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="col-md-12">
                            <label for="name">Nama Pengirim</label>
                            <input type="text" name="name" class="form-control" value="{{ $name; }}" placeholder="Masukan Nama Pengirim.." required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="col-md-12">
                            <label for="address">Alamat</label>
                            <textarea name="address" class="form-control" required>{{ $address; }}</textarea>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="col-md-12">
                            <label for="phone">Kontak</label>
                            <input type="text" name="phone" value="{{ $phone; }}" class="form-control" placeholder="Masukan Kontak.." required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="col-md-12">
                            <label for="email">E-Mail</label>
                            <input type="email" name="email" value="{{ $email; }}" class="form-control" placeholder="Masukan E-Mail.." required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary" type="submit">Ubah</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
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
                data: 'name',
                name: 'name'
            },
            {
                data: 'address',
                name: 'address'
            },
            {
                data: 'phone',
                name: 'phone'
            },
            {
                data: 'email',
                name: 'email'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searcable: false,
                width: '15%'
            },
        ]
    });
</script>
@endpush