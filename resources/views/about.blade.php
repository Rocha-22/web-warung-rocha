@extends('layouts.app')

@section('title', 'Tentang & Kontak - Warung Sembako Rocha')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Tentang &amp; Kontak Warung</h2>
    <p class="text-muted mb-0">Informasi layanan, metode pembayaran, jam buka, dan lokasi warung.</p>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
            <h4 class="fw-bold text-success mb-3">Tentang Warung Sembako Rocha</h4>
            <p class="text-muted">
                Warung Sembako Rocha melayani kebutuhan pokok harian warga sekitar dengan harga bersahabat, timbangan pas, dan stok barang yang selalu diperbarui.
            </p>

            <h6 class="fw-bold text-dark mt-3">Keunggulan Layanan</h6>
            <ul class="text-muted mb-3">
                <li>Bisa pesan lewat WhatsApp dan ambil langsung di warung.</li>
                <li>Layanan antar sekitar area terdekat untuk pembelian tertentu.</li>
                <li>Menyediakan ukuran eceran maupun kemasan besar.</li>
            </ul>

            <h6 class="fw-bold text-dark mt-3">Metode Pembayaran</h6>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-success-subtle text-success px-3 py-2">Tunai</span>
                <span class="badge bg-success-subtle text-success px-3 py-2">QRIS</span>
                <span class="badge bg-success-subtle text-success px-3 py-2">Transfer Bank</span>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
            <h4 class="fw-bold text-success mb-3">Kontak &amp; Lokasi</h4>

            <div class="mb-3">
                <div class="fw-semibold text-dark">Alamat</div>
                <div class="text-muted">Tangerang Selatan, Banten</div>
            </div>

            <div class="mb-3">
                <div class="fw-semibold text-dark">Jam Operasional</div>
                <div class="text-muted">Setiap Hari, 06.00 - 23.00 WIB</div>
            </div>

            <div class="mb-3">
                <div class="fw-semibold text-dark">WhatsApp</div>
                <div class="text-muted mb-2">0851-5169-9440</div>
                @php
                    $pesanWa = "Halo Warung Sembako Rocha Chaniago, saya ingin memesan:\n"
                        . "Nama barang        : \n"
                        . "Jumlah barang      : \n"
                        . "Ambil / Antar      : \n"
                        . "Metode pembayaran  : Cash / Transfer\n"
                        . "Jumlah uang (cash) : \n\n"
                        . "Terima kasih telah berbelanja di warung kami.";
                @endphp

                <a href="https://wa.me/6285151699440?text={{ urlencode($pesanWa) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-success btn-sm px-3">
                    Chat WhatsApp
                </a>
            </div>

            <div class="ratio ratio-16x9 rounded-3 overflow-hidden border mt-3">
                <iframe src="https://www.google.com/maps?q=Tangerang+Selatan&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>
@endsection