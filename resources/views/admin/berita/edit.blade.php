@extends('admin.template')

@section('title', 'Edit Berita/Promo')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Edit Berita / Promo</h5>
            <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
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

        <form method="POST" action="{{ route('admin.berita.update', $berita->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" value="{{ old('judul', $berita->judul) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Ringkasan</label>
                <input type="text" name="ringkasan" value="{{ old('ringkasan', $berita->ringkasan) }}" class="form-control" maxlength="255" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Berita / Promo</label>
                <textarea name="isi" rows="5" class="form-control" required>{{ old('isi', $berita->isi) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Baru (Opsional)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
                @if($berita->gambar)
                    <div class="mt-2">
                        <img src="{{ asset('images/' . $berita->gambar) }}" alt="{{ $berita->judul }}" style="width: 100px; height: 100px; object-fit: cover;" class="rounded border">
                    </div>
                @endif
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection