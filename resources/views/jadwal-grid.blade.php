@if($jadwals->count())
@foreach($jadwals as $jadwal)
<div class="col-lg-4 col-md-6">
    <div class="card shadow-lg border-0 h-100">
        <div class="card-body">
            <p class="text-muted mb-2">
                Prodi: <b>{{ $jadwal->prodi->name ?? '-' }}</b><br>
                Semester: {{ $jadwal->semester ?? '-' }}<br>
                Diupload: {{ $jadwal->created_at->format('d M Y') }}
            </p>
            <a href="{{ route('jadwal.download', $jadwal->id) }}" class="btn btn-outline-success w-100">
                <i class="bi bi-download"></i> Unduh PDF
            </a>
        </div>
    </div>
</div>
@endforeach
@else
<div class="text-center text-muted py-5">
    <p>Tidak ada jadwal ditemukan untuk filter ini.</p>
</div>
@endif