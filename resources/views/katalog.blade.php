
@extends('layouts.app')

@section('title', 'Katalog Sembako - Warung Sembako Rocha')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Katalog Sembako</h2>
    <p class="text-muted mb-0">
        Pilih kebutuhan pokok harian dan pesan langsung lewat WhatsApp.
    </p>
</div>

<form method="GET" action="{{ url('/katalog') }}"
      class="row g-2 mb-4 bg-white p-3 rounded-3 shadow-sm">

    <div class="col-md-5">
        <input type="text"
               name="q"
               value="{{ $kataKunci }}"
               class="form-control"
               placeholder="Cari beras, minyak, gula, telur...">
    </div>

    <div class="col-md-4">
        <select name="kategori" class="form-select">
            @foreach ($kategoris as $kategori)
                <option value="{{ $kategori }}"
                    {{ $kategoriDipilih === $kategori ? 'selected' : '' }}>
                    {{ $kategori }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-success w-100">
            Filter
        </button>

        <a href="{{ url('/katalog') }}"
           class="btn btn-outline-secondary">
            Reset
        </a>
    </div>
</form>

@if ($produks->count() > 0)

    <div class="row g-4">

        @foreach ($produks as $produk)

            @php
                $pesanWa = urlencode(
                    'Halo Warung Sembako Rocha, saya mau pesan: '
                    . $produk->nama
                    . ' (Rp '
                    . number_format($produk->harga, 0, ',', '.')
                    . ')'
                );
            @endphp

            <div class="col-md-6 col-lg-4">

                <div class="card border-0 shadow-sm h-100 rounded-3 overflow-hidden">

                    <img src="{{ asset('images/' . $produk->gambar) }}"
                        alt="{{ $produk->nama }}"
                        class="card-img-top ratio ratio-1x1"
                        style="aspect-ratio: 1 / 1; width: 100%; object-fit: cover;">

                    <div class="card-body d-flex flex-column">

                        <div class="d-flex justify-content-between align-items-center mb-2">

                            <span class="badge bg-success-subtle text-success">
                                {{ $produk->kategori }}
                            </span>

                            @if ($produk->stok === 'Tersedia')
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-secondary">Habis</span>
                            @endif

                        </div>

                        <h5 class="card-title fw-bold text-dark">
                            {{ $produk->nama }}
                        </h5>

                        <p class="card-text text-muted small flex-grow-1">
                            {{ $produk->deskripsi }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">

                            <span class="fw-bold fs-5 text-success">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </span>

                        </div>

                        <div class="d-flex gap-2 mt-3">

                            <a href="{{ url('/katalog/' . $produk->id) }}"
                               class="btn btn-sm btn-outline-primary flex-fill">
                                Lihat Detail
                            </a>

                            @if ($produk->stok === 'Tersedia')

                                <a href="https://wa.me/6285151699440?text={{ $pesanWa }}"
                                   target="_blank"
                                   class="btn btn-sm btn-success flex-fill">
                                    Pesan WA
                                </a>

                            @else

                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary flex-fill"
                                        disabled>
                                    Stok Habis
                                </button>

                            @endif

                        </div>

                    </div>
                </div>
            </div>

        @endforeach

    </div>

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center bg-white px-4 py-3 rounded-3 shadow-sm mt-4 gap-2">

        <div class="text-muted small">
            Showing
            <span class="fw-semibold text-dark">
                {{ $produks->firstItem() }}
            </span>
            to
            <span class="fw-semibold text-dark">
                {{ $produks->lastItem() }}
            </span>
            of
            <span class="fw-semibold text-dark">
                {{ $produks->total() }}
            </span>
            results
        </div>

        @if ($produks->hasPages())

            <nav aria-label="Navigasi halaman katalog">
                <ul class="pagination pagination-sm mb-0">

                    <li class="page-item {{ $produks->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link"
                           href="{{ $produks->previousPageUrl() ?? '#' }}">
                            &laquo;
                        </a>
                    </li>

                    @for ($page = 1; $page <= $produks->lastPage(); $page++)

                        <li class="page-item {{ $page === $produks->currentPage() ? 'active' : '' }}">

                            <a class="page-link {{ $page === $produks->currentPage() ? 'bg-success border-success' : 'text-success' }}"
                               href="{{ $produks->url($page) }}">
                                {{ $page }}
                            </a>

                        </li>

                    @endfor

                    <li class="page-item {{ $produks->hasMorePages() ? '' : 'disabled' }}">
                        <a class="page-link"
                           href="{{ $produks->nextPageUrl() ?? '#' }}">
                            &raquo;
                        </a>
                    </li>

                </ul>
            </nav>

        @endif

    </div>

@else

    <div class="bg-white p-5 rounded-3 shadow-sm text-center">

        <p class="text-muted mb-3">
            Barang yang kamu cari tidak ditemukan.
        </p>

        <a href="{{ url('/katalog') }}" class="btn btn-success">
            Tampilkan Semua Barang
        </a>

    </div>

@endif

@endsection