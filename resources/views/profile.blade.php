@extends('layouts.app')

@section('title', 'Profil - Warung Sembako Rocha')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
            <div class="d-flex flex-column align-items-center text-center mb-4">
                <img src="{{ asset('images/profil-warung.jpg') }}"
                     alt="Foto Warung Sembako Rocha"
                     class="rounded-circle border border-3 border-success mb-3"
                     style="width: 130px; height: 130px; object-fit: cover;">

                <span class="badge bg-success px-3 py-2 rounded-pill mb-2">Buka Hari Ini</span>
                <h2 class="fw-bold text-dark mb-1">Warung Sembako Rocha</h2>
                <p class="text-muted mb-0">Toko Kebutuhan Pokok &amp; Harian Warga</p>
            </div>

            <hr class="my-4">

            <div class="row gy-3">
                <div class="col-sm-5 fw-semibold text-muted">Nama Pemilik</div>
                <div class="col-sm-7 text-dark">Rizky Rocha</div>

                <div class="col-sm-5 fw-semibold text-muted">Jam Operasional</div>
                <div class="col-sm-7 text-dark">Setiap Hari, 07.00 - 21.00 WIB</div>

                <div class="col-sm-5 fw-semibold text-muted">WhatsApp Pesanan</div>
                <div class="col-sm-7 text-dark">0812-3456-7890</div>

                <div class="col-sm-5 fw-semibold text-muted">Lokasi Warung</div>
                <div class="col-sm-7 text-dark">Tangerang Selatan, Banten</div>
            </div>

            <div class="mt-4 pt-2 d-flex flex-wrap gap-2 justify-content-center">
                <a href="{{ url('/project') }}" class="btn btn-success px-4">Lihat Katalog</a>
                <a href="{{ url('/about') }}" class="btn btn-outline-success px-4">Kontak &amp; Peta</a>
            </div>
        </div>
    </div>
</div>
@endsection