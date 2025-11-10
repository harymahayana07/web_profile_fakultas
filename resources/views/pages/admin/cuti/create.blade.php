@extends('layouts.admin')

@section('title')
Pengajuan Cuti
@endsection

@section('container')
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-fluid px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="file-text"></i></div>
                            Tambah Pengajuan Cuti
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <a class="btn btn-sm btn-light text-primary" href="{{ route('jadwal.index') }}">
                            <i class="me-1" data-feather="arrow-left"></i>
                            Kembali ke Daftar Pengajuan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Main page content-->
    <div class="container-fluid px-4">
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
        <form action="{{ route('jadwal.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row gx-4">
                <div class="col-lg-9">
                    <div class="card mb-4">
                        <div class="card-header">Form Jadwal Baru</div>
                        <div class="card-body">
                            <div class="mb-3 row">
                                <label for="prodi_id" class="col-sm-3 col-form-label">Prodi</label>
                                <div class="col-sm-9">
                                    <select name="prodi_id" class="form-control" required>
                                        <option value="">Pilih Prodi...</option>
                                        @foreach ($prodis as $prodi)
                                        <option value="{{ $prodi->id }}" {{ (old('prodi_id') == $prodi->id)? 'selected':''; }}>{{ $prodi->name }} - {{ $prodi->akreditas }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('prodi_id')
                                <div class="invalid-feedback">
                                    {{ $message; }}
                                </div>
                                @enderror
                            </div>

                            <div class="mb-3 row">
                                <label for="semester" class="col-sm-3 col-form-label">Semester</label>
                                <div class="col-sm-8">
                                    <select name="semester" class="form-control" required>
                                        <option value="1" {{ (old('semester') == '1')? 'selected':''; }}>1 (Satu)</option>
                                        <option value="2" {{ (old('semester') == '2')? 'selected':''; }}>2 (Dua)</option>
                                        <option value="3" {{ (old('semester') == '3')? 'selected':''; }}>3 (Tiga)</option>
                                        <option value="4" {{ (old('semester') == '4')? 'selected':''; }}>4 (Empat)</option>
                                        <option value="5" {{ (old('semester') == '5')? 'selected':''; }}>5 (Lima)</option>
                                        <option value="6" {{ (old('semester') == '6')? 'selected':''; }}>6 (Enam)</option>
                                        <option value="7" {{ (old('semester') == '7')? 'selected':''; }}>7 (Tujuh)</option>
                                        <option value="8" {{ (old('semester') == '8')? 'selected':''; }}>8 (Delapan)</option>
                                    </select>
                                </div>
                                @error('semester')
                                <div class="invalid-feedback">
                                    {{ $message; }}
                                </div>
                                @enderror
                            </div>

                            <div class="mb-3 row">
                                <label for="nama_file" class="col-sm-3 col-form-label">Nama File</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control @error('nama_file') is-invalid @enderror" value="{{ old('nama_file') }}" name="nama_file" placeholder="isikan Nama file ...">
                                </div>
                                @error('nama_file')
                                <div class="invalid-feedback">
                                    {{ $message; }}
                                </div>
                                @enderror
                            </div>

                            <div class="mb-3 row">
                                <label for="jadwal_file" class="col-sm-3 col-form-label">File</label>
                                <div class="col-sm-9">
                                    <input type="file" class="form-control @error('jadwal_file') is-invalid @enderror" value="{{ old('jadwal_file') }}" name="jadwal_file" required>
                                    <div id="jadwal_file" class="form-text">Ekstensi .pdf | <span style="color: blue;"> * Harus diisi</span></div>
                                </div>
                                @error('jadwal_file')
                                <div class="invalid-feedback">
                                    {{ $message; }}
                                </div>
                                @enderror
                            </div>
                            <div class="mb-3 row">
                                <label for="letter_file" class="col-sm-3 col-form-label"></label>
                                <div class="col-sm-9">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>
@endsection

@push('addon-style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.1.1/dist/select2-bootstrap-5-theme.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
@endpush

@push('addon-script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(".selectx").select2({
        theme: "bootstrap-5"
    });
</script>
@endpush