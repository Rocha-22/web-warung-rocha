
@extends('admin.template')

@section('title', 'Edit Foto Galeri')

@section('content')

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">

        <h5 class="fw-bold mb-4">Edit Foto Galeri</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('admin.galeri.update', $galeri->id) }}"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Foto</label>

                <input type="text"
                       name="judul"
                       value="{{ old('judul', $galeri->judul) }}"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Keterangan</label>

                <textarea name="keterangan"
                          class="form-control"
                          rows="3"
                          maxlength="255">{{ old('keterangan', $galeri->keterangan) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Foto Saat Ini</label>

                @if($galeri->gambar)
                    <div class="mb-3">
                        <img src="{{ asset('images/' . $galeri->gambar) }}"
                             alt="{{ $galeri->judul }}"
                             style="width: 150px; height: 150px; object-fit: cover;"
                             class="rounded border">
                    </div>
                @endif

                <label class="form-label">Pilih Foto Baru (Opsional)</label>

                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">

                <small class="text-muted">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    Kosongkan jika tidak ingin mengganti foto.
                </small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    Update
                </button>

                <a href="{{ route('admin.galeri.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

@endsection