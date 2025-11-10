@extends('layouts.admin')

@section('title')
Setting Profile Website
@endsection

@section('container')

<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="home"></i></div>
                            Setting Profile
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
                        Setting Bagian Home
                    </div>
                    <div class="card-body">
                        <form action="{{ route('setprofile-home.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="container-fluid px-4">
                                {{-- Alert --}}
                                @if (session()->has('success-home'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success-home') }}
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
                                <!--  -->
                                <div class="card-body">

                                    <div class="mb-3 row">
                                        <label for="deskripsi_1" class="col-sm-3 col-form-label">Deskripsi 1</label>
                                        <div class="col-sm-9">
                                            <textarea name="deskripsi_1" class="form-control @error('deskripsi_1') is-invalid @enderror" name="deskripsi_1" placeholder="Isikan Deskripsi Pertama untuk menu home">{{ old('deskripsi_1', $home->deskripsi_1 ?? '') }}</textarea>
                                        </div>
                                        @error('deskripsi_1')
                                        <div class="invalid-feedback">
                                            {{ $message; }}
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="deskripsi_2" class="col-sm-3 col-form-label">Deskripsi 2</label>
                                        <div class="col-sm-9">
                                            <textarea name="deskripsi_2" class="form-control @error('deskripsi_2') is-invalid @enderror" name="deskripsi_2" placeholder="Isikan Deskripsi Kedua untuk menu home">{{ old('deskripsi_2', $home->deskripsi_2 ?? '') }}</textarea>
                                        </div>
                                        @error('deskripsi_2')
                                        <div class="invalid-feedback">
                                            {{ $message; }}
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="deskripsi_3" class="col-sm-3 col-form-label">Deskripsi 3</label>
                                        <div class="col-sm-9">
                                            <textarea name="deskripsi_3" class="form-control @error('deskripsi_3') is-invalid @enderror" name="deskripsi_3" placeholder="Isikan Deskripsi Ketiga untuk menu home">{{ old('deskripsi_3', $home->deskripsi_3 ?? '') }}</textarea>
                                        </div>
                                        @error('deskripsi_3')
                                        <div class="invalid-feedback">
                                            {{ $message; }}
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="letter_file" class="col-sm-3 col-form-label"></label>
                                        <div class="col-sm-9">
                                            <button type="submit" class="btn btn-primary">Ubah Atau Simpan</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="mb-3 row">
                <div class="col-lg-12">
                    <div class="card-header-actions">
                        <div class="card mb-4">
                            <div class="card-header">Thumbnail Halaman Home</div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <!-- Kiri (col-6) -->
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <form action="{{ route('thumbnail.store') }}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <div class="mb-3 row">
                                                <label for="jenis_thumbnail" class="col-sm-3 col-form-label">Jenis Thumbnail</label>
                                                <div class="col-sm-8">
                                                    <select name="jenis_thumbnail" class="form-control" required>
                                                        <option value="Event" {{ (old('jenis_thumbnail') == 'Event')? 'selected':''; }}>Event</option>
                                                        <option value="Berita" {{ (old('jenis_thumbnail') == 'Berita')? 'selected':''; }}>Berita</option>
                                                        <option value="Pengumuman" {{ (old('jenis_thumbnail') == 'Pengumuman')? 'selected':''; }}>Pengumuman</option>
                                                    </select>
                                                </div>
                                                @error('jenis_thumbnail')
                                                <div class="invalid-feedback">
                                                    {{ $message; }}
                                                </div>
                                                @enderror
                                            </div>

                                            <div class="mb-3 row">
                                                <label for="nama_thumbnail" class="col-sm-3 col-form-label">Nama Thumbnail</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control @error('nama_thumbnail') is-invalid @enderror" value="{{ old('nama_thumbnail') }}" name="nama_thumbnail" placeholder="Nama Thumbnail..." required>
                                                </div>
                                                @error('nama_thumbnail')
                                                <div class="invalid-feedback">
                                                    {{ $message; }}
                                                </div>
                                                @enderror
                                            </div>

                                            <div class="mb-3 row">
                                                <label for="desc_ringkas" class="col-sm-3 col-form-label">Deskripsi Ringkas</label>
                                                <div class="col-sm-8">
                                                    <textarea id="desc_ringkas" class="form-control @error('desc_ringkas') is-invalid @enderror" name="desc_ringkas" placeholder="Isikan Deskripsi Ringkas untuk Thumbnail">{{ old('desc_ringkas') }}</textarea>
                                                </div>
                                                @error('desc_ringkas')
                                                <div class="invalid-feedback">
                                                    {{ $message; }}
                                                </div>
                                                @enderror
                                            </div>

                                            <div class="mb-3 row">
                                                <label for="thumbnail_image" class="col-sm-3 col-form-label">Input Gambar Thumbnail</label>
                                                <div class="col-sm-8">
                                                    <input type="file" class="form-control @error('thumbnail_image') is-invalid @enderror" value="{{ old('thumbnail_image') }}" name="thumbnail_image" required>
                                                    <div id="thumbnail_image" class="form-text">Ekstensi .jpg,png</div>
                                                </div>
                                                @error('thumbnail_image')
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
                                        </form>
                                    </div>

                                    <!-- Kanan (col-4) -->
                                    <div class="col-lg-6 col-md-6 col-12 ms-auto">
                                        @if($thumbnails->count())
                                        <div class="owl-carousel owl-theme">
                                            @foreach($thumbnails as $thumb)
                                            <div class="item">
                                                <div class="card shadow-sm">
                                                    <img src="{{ Storage::url($thumb->thumbnail_image) }}"
                                                        alt="{{ $thumb->nama_thumbnail }}"
                                                        class="card-img-top"
                                                        style="height:250px;object-fit:cover;">
                                                    <div class="card-body text-center">
                                                        <h6 class="mb-1">{{ $thumb->nama_thumbnail }}</h6>
                                                        <small class="text-muted">{{ $thumb->jenis_thumbnail }}</small>
                                                        <p class="mt-2 mb-0">{{ $thumb->desc_ringkas }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                        @else
                                        <p class="text-muted text-center">Belum ada thumbnail yang diupload.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="card card-header-actions mb-4">
                    <div class="card-header">
                        Setting Bagian Tentang Kami
                    </div>
                    <div class="card-body">
                        <form action="{{ route('tentangkami.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="container-fluid px-4">
                                {{-- Alert --}}
                                @if (session()->has('success-tentangkami'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success-tentangkami') }}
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
                                <div class="card-body">
                                    <div class="mb-3 row">
                                        <label for="deskripsi_pertama" class="col-sm-3 col-form-label">Deskripsi Pertama</label>
                                        <div class="col-sm-9">
                                            <textarea name="deskripsi_pertama" class="form-control @error('deskripsi_pertama') is-invalid @enderror" name="deskripsi_pertama" placeholder="Isikan Deskripsi Pertama...">{{ old('deskripsi_pertama', $home->deskripsi_pertama ?? '') }}</textarea>
                                        </div>
                                        @error('deskripsi_pertama')
                                        <div class="invalid-feedback">
                                            {{ $message; }}
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="deskripsi_opsional" class="col-sm-3 col-form-label">Deskripsi Opsional</label>
                                        <div class="col-sm-9">
                                            <textarea name="deskripsi_opsional" class="form-control @error('deskripsi_opsional') is-invalid @enderror" name="deskripsi_pertama" placeholder="Isikan Deskripsi Opsional...">{{ old('deskripsi_opsional', $home->deskripsi_opsional ?? '') }}</textarea>
                                        </div>
                                        @error('deskripsi_opsional')
                                        <div class="invalid-feedback">
                                            {{ $message; }}
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="deskripsi_ringkasan" class="col-sm-3 col-form-label">Deskripsi Ringkasan</label>
                                        <div class="col-sm-9">
                                            <textarea name="deskripsi_ringkasan" class="form-control @error('deskripsi_ringkasan') is-invalid @enderror" name="deskripsi_ringkasan" placeholder="Isikan Deskripsi Ringkasan...">{{ old('deskripsi_ringkasan', $home->deskripsi_ringkasan ?? '') }}</textarea>
                                        </div>
                                        @error('deskripsi_ringkasan')
                                        <div class="invalid-feedback">
                                            {{ $message; }}
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 row align-items-center">
                                        <label for="image_tentangkami" class="col-sm-3 col-form-label">Gambar Tentang Kami</label>
                                        <div class="col-sm-9">
                                            <div class="row g-3 align-items-center">
                                                <!-- Input kiri -->
                                                <div class="col-md-8">
                                                    <input
                                                        type="file"
                                                        class="form-control @error('image_tentangkami') is-invalid @enderror"
                                                        name="image_tentangkami"
                                                        id="image_tentangkami"
                                                        accept="image/png, image/jpeg"
                                                        onchange="previewTentangKami(event)">
                                                    <div id="image_tentangkami" class="form-text">Format diperbolehkan: .PNG, .JPG</div>
                                                    @error('image_tentangkami')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                    @enderror
                                                </div>

                                                <!-- Preview kanan -->
                                                <div class="col-md-4 text-center">
                                                    <div class="border rounded p-2 bg-light" style="max-height:220px; overflow:hidden;">
                                                        <img
                                                            id="preview-image-tentangkami"
                                                            src="{{ isset($home->image_tentangkami) ? Storage::url($home->image_tentangkami) : asset('images/no-image.png') }}"
                                                            alt="Preview Gambar"
                                                            class="img-fluid rounded"
                                                            style="max-height:200px; object-fit:cover;">
                                                    </div>
                                                    <small class="text-muted d-block mt-1">Preview Gambar</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label for="letter_file" class="col-sm-3 col-form-label"></label>
                                        <div class="col-sm-9">
                                            <button type="submit" class="btn btn-primary">Ubah Atau Simpan</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card card-header-actions mb-4">
                    <div class="card-header">
                        Setting Bagian Kontak Kami
                    </div>
                    <div class="card-body">
                        <form action="{{ route('kontakkami.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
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
                            <div class="container-fluid px-4">
                                <div class="card-body">
                                    <div class="mb-3 row">
                                        <label for="no_telp" class="col-sm-3 col-form-label">No. Telp</label>
                                        <div class="col-sm-9">
                                            <textarea name="no_telp" class="form-control @error('no_telp') is-invalid @enderror" name="no_telp" placeholder="Isikan No Telepon Profile...">{{ old('no_telp', $home->no_telp ?? '') }}</textarea>
                                        </div>
                                        @error('no_telp')
                                        <div class="invalid-feedback">
                                            {{ $message; }}
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="email" class="col-sm-3 col-form-label">Email</label>
                                        <div class="col-sm-9">
                                            <textarea name="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Isikan Email Profile...">{{ old('email', $home->email ?? '') }}</textarea>
                                        </div>
                                        @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message; }}
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="alamat" class="col-sm-3 col-form-label">Alamat</label>
                                        <div class="col-sm-9">
                                            <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" name="alamat" placeholder="Isikan Alamat Profile...">{{ old('alamat', $home->alamat ?? '') }}</textarea>
                                        </div>
                                        @error('alamat')
                                        <div class="invalid-feedback">
                                            {{ $message; }}
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="letter_file" class="col-sm-3 col-form-label"></label>
                                        <div class="col-sm-9">
                                            <button type="submit" class="btn btn-primary">Ubah Atau Simpan</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection