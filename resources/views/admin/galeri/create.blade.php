@extends('admin.template')

@section('title', 'Tambah Foto Galeri')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Tambah Foto Galeri</h5>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.galeri.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Judul Foto</label>
                <input type="text" name="judul" value="{{ old('judul') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan (Opsional)</label>
                <input type="text" name="keterangan" value="{{ old('keterangan') }}" class="form-control" maxlength="255">
            </div>

            <div class="mb-3">
                <label class="form-label">File Foto</label>
                <input type="file" name="gambar" class="form-control" accept="image/*" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection