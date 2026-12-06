
@extends('layouts.app')

@section('title', 'Beranda - Warung Sembako Rocha')

@section('content')
<div class="bg-white p-4 p-md-5 rounded-4 shadow-sm mb-5">
    <div class="row align-items-center g-4">
        <div class="col-md-6">
            <span class="badge bg-success-subtle text-success mb-2 px-3 py-2 rounded-pill">
                Buka Setiap Hari 07.00 - 21.00
            </span>
            <h1 class="display-6 fw-bold text-dark mb-3">
                Belanja Kebutuhan Pokok Lebih Mudah dan Hemat
            </h1>
            <p class="text-muted mb-4">
                Menyediakan beras pulen, minyak goreng, gula pasir, telur segar,
                hingga bumbu dapur dengan harga terjangkau dan stok selalu baru.
            </p>
            <div class="d-flex gap-2">
                <a href="{{ url('/katalog') }}" class="btn btn-success btn-lg px-4">
                    Lihat Katalog
                </a>
                <a href="{{ url('/about') }}" class="btn btn-outline-success btn-lg px-4">
                    Lokasi Warung
                </a>
            </div>
        </div>

        <div class="col-md-6 text-center">
            <img src="{{ asset('images/banner-sembako.jpg') }}"
                 alt="Produk Sembako"
                 class="img-fluid rounded-3 shadow-sm"
                 style="max-height: 320px; width: 100%; object-fit: cover;">
        </div>
    </div>
</div>

<div class="mb-3">
    <h4 class="fw-bold text-dark">Kategori Sembako Utama</h4>
    <p class="text-muted small">Pilihan kebutuhan dapur yang tersedia di warung kami</p>
</div>

<div class="row g-3">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100 text-center p-3">
            <div class="card-body">
                <h5 class="fw-bold text-success">Beras & Biji-bijian</h5>
                <p class="text-muted small mb-0">Beras Ramos, Pandan Wangi, dan Ketan</p>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100 text-center p-3">
            <div class="card-body">
                <h5 class="fw-bold text-success">Minyak & Mentega</h5>
                <p class="text-muted small mb-0">Minyak kemasan 1L, 2L, dan margarin</p>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100 text-center p-3">
            <div class="card-body">
                <h5 class="fw-bold text-success">Gula & Kopi</h5>
                <p class="text-muted small mb-0">Gula pasir putih, gula merah, teh, dan kopi</p>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100 text-center p-3">
            <div class="card-body">
                <h5 class="fw-bold text-success">Telur & Mie Instan</h5>
                <p class="text-muted small mb-0">Telur ayam negeri segar dan aneka mie</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-5">
    <div class="mb-3">
        <h4 class="fw-bold text-dark">Berita & Promo Terbaru</h4>
        <p class="text-muted small">
            Informasi stok, promo, dan kabar terbaru dari Warung Sembako Rocha
        </p>
    </div>

    <div class="row g-4">
        @forelse($beritas ?? [] as $berita)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-3 overflow-hidden d-flex flex-column">

                    @if($berita->gambar)
                        <img src="{{ asset('images/' . $berita->gambar) }}"
                             alt="{{ $berita->judul }}"
                             class="card-img-top"
                             style="height: 180px; object-fit: cover;">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold text-dark">{{ $berita->judul }}</h5>

                        <p class="text-muted small mb-2">
                            {{ $berita->ringkasan }}
                        </p>

                        <p class="small text-secondary mb-3">
                            {{ \Illuminate\Support\Str::limit($berita->isi, 110) }}
                        </p>

                        <button type="button"
                                class="btn btn-sm btn-outline-success mt-auto align-self-start"
                                data-bs-toggle="modal"
                                data-bs-target="#modalBerita{{ $berita->id }}">
                            Baca Selengkapnya
                        </button>
                    </div>
                </div>
            </div>

            {{-- Membuat URL berita menjadi link aktif --}}
            @php
                $isiBeritaLink = preg_replace_callback(
                    '~https?://[^\s<]+~i',
                    function ($matches) {
                        $url = rtrim($matches[0], '.,!?;:)');
                        $sisa = substr($matches[0], strlen($url));
                        $urlAman = e($url);

                        return '<a href="' . $urlAman . '"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="text-success text-decoration-underline">'
                            . $urlAman .
                            '</a>' . e($sisa);
                    },
                    e($berita->isi)
                );
            @endphp

            {{-- Modal detail berita --}}
            <div class="modal fade"
                 id="modalBerita{{ $berita->id }}"
                 tabindex="-1"
                 aria-labelledby="modalBeritaLabel{{ $berita->id }}"
                 aria-hidden="true">

                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content border-0 shadow rounded-4">

                        <div class="modal-header">
                            <h5 class="modal-title fw-bold"
                                id="modalBeritaLabel{{ $berita->id }}">
                                {{ $berita->judul }}
                            </h5>

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Tutup">
                            </button>
                        </div>

                        <div class="modal-body">
                            @if($berita->gambar)
                                <img src="{{ asset('images/' . $berita->gambar) }}"
                                     alt="{{ $berita->judul }}"
                                     class="img-fluid rounded-3 mb-3 w-100"
                                     style="max-height: 340px; object-fit: cover;">
                            @endif

                            <p class="fw-semibold text-success mb-2">
                                {{ $berita->ringkasan }}
                            </p>

                            <hr>

                            <div class="text-secondary" style="white-space: pre-line;">
                                {!! $isiBeritaLink !!}
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button"
                                    class="btn btn-secondary btn-sm"
                                    data-bs-dismiss="modal">
                                Tutup
                            </button>
                        </div>

                    </div>
                </div>
            </div>

        @empty
            <div class="col-12">
                <div class="alert alert-light border text-muted mb-0">
                    Belum ada berita atau promo terbaru.
                </div>
            </div>
        @endforelse
    </div>
</div>

<div class="mt-5">
    <div class="mb-3">
        <h4 class="fw-bold text-dark">Galeri Warung</h4>
        <p class="text-muted small">
            Suasana dan dokumentasi produk di Warung Sembako Rocha
        </p>
    </div>

    <div class="row g-3">
        @forelse($galeris ?? [] as $galeri)
            <div class="col-6 col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-3 overflow-hidden">

                    <img src="{{ asset('images/' . $galeri->gambar) }}"
                         alt="{{ $galeri->judul }}"
                         class="w-100"
                         style="height: 190px; object-fit: cover;">

                    <div class="card-body py-2">
                        <div class="fw-semibold small text-dark">
                            {{ $galeri->judul }}
                        </div>

                        @if($galeri->keterangan)
                            <div class="text-muted small">
                                {{ $galeri->keterangan }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        @empty
            <div class="col-12">
                <div class="alert alert-light border text-muted mb-0">
                    Belum ada foto galeri.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
