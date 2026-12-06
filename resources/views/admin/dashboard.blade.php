@extends('admin.template')

@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="text-muted small">Total Produk</div>
                <h3 class="fw-bold mt-1">{{ $totalProduk }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="text-muted small">Stok Tersedia</div>
                <h3 class="fw-bold text-success mt-1">{{ $produkTersedia }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="text-muted small">Stok Habis</div>
                <h3 class="fw-bold text-danger mt-1">{{ $produkHabis }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="text-muted small">Berita & Galeri</div>
                <h3 class="fw-bold text-primary mt-1">{{ $totalBerita + $totalGaleri }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <h6 class="fw-bold mb-3">Akses Cepat Pengelolaan</h6>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">Tambah Produk</a>
            <a href="{{ route('admin.produk.pdf') }}" class="btn btn-danger">Export Laporan PDF</a>
            <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">Kelola Berita/Promo</a>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Kelola Galeri</a>
        </div>
    </div>
</div>
@endsection