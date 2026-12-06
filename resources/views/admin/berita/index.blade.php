@extends('admin.template')

@section('title', 'Kelola Berita/Promo')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Halaman Kelola Berita/Promo</h5>
            <a href="{{ route('admin.berita.create') }}" class="btn btn-primary">Tambah Berita/Promo</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Ringkasan</th>
                        <th style="width: 210px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($beritas as $index => $berita)
                        <tr>
                            <td>{{ $beritas->firstItem() + $index }}</td>
                            <td>
                                @if($berita->gambar)
                                    <img src="{{ asset('images/' . $berita->gambar) }}" alt="{{ $berita->judul }}" style="width: 60px; height: 60px; object-fit: cover;" class="rounded border">
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $berita->judul }}</td>
                            <td>{{ $berita->ringkasan }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.berita.show', $berita->id) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                    <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.berita.destroy', $berita->id) }}" onsubmit="return confirm('Hapus berita/promo ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data berita atau promo.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $beritas->links() }}
        </div>
    </div>
</div>
@endsection