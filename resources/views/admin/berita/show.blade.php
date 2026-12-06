@extends('admin.template')

@section('title', 'Detail Berita/Promo')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Detail Berita / Promo</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
            </div>
        </div>

        @if($berita->gambar)
            <div class="mb-3">
                <img src="{{ asset('images/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="img-fluid rounded border" style="max-height: 300px; object-fit: cover;">
            </div>
        @endif

        <h4 class="fw-bold text-dark">{{ $berita->judul }}</h4>
        <p class="text-muted fw-semibold">{{ $berita->ringkasan }}</p>
        <hr>
        <div class="text-secondary" style="white-space: pre-line;">{{ $berita->isi }}</div>
    </div>
</div>
@endsection