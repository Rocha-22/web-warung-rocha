@extends('layouts.app')

@section('title', $produk->nama . ' - Warung Sembako Rocha')

@section('content')
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="row g-0">
       <div class="col-md-5">
            <img src="{{ asset('images/' . $produk->gambar) }}"
                alt="{{ $produk->nama }}"
                class="w-100 h-100 bg-white p-2"
                style="min-height: 280px; object-fit: contain;">
        </div>
        <div class="col-md-7 p-4 p-md-5 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-success-subtle text-success">{{ $produk->kategori }}</span>
                    @if ($produk->stok === 'Tersedia')
                        <span class="badge bg-success">Tersedia</span>
                    @else
                        <span class="badge bg-secondary">Habis</span>
                    @endif
                </div>

                <h2 class="fw-bold text-dark mb-3">{{ $produk->nama }}</h2>
                <p class="text-muted mb-4">{{ $produk->deskripsi }}</p>
            </div>

            <div>
                <div class="fw-bold fs-4 text-success mb-3">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </div>

                @php
                    $pesanWa = urlencode(
                        'Halo Warung Sembako Rocha, saya mau pesan: '
                        . $produk->nama
                        . ' (Rp '
                        . number_format($produk->harga, 0, ',', '.')
                        . ')'
                    );
                @endphp

                <div class="d-flex flex-wrap gap-2">
                    @if ($produk->stok === 'Tersedia')
                        <a href="https://wa.me/6285151699440?text={{ $pesanWa }}"
                           target="_blank"
                           class="btn btn-success px-4">
                            Pesan lewat WhatsApp
                        </a>
                    @else
                        <button type="button"
                                class="btn btn-outline-secondary px-4"
                                disabled>
                            Stok Habis
                        </button>
                    @endif

                    <a href="{{ url('/katalog') }}"
                       class="btn btn-outline-success px-4">
                        Kembali ke Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection