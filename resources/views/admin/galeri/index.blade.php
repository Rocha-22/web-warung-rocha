@extends('admin.template')

@section('title', 'Kelola Galeri')

@section('content')

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Halaman Kelola Galeri</h5>

            <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">
                Tambah Foto
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">

                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Foto</th>
                        <th>Judul</th>
                        <th>Keterangan</th>
                        <th style="width: 160px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($galeris as $index => $galeri)
                        <tr>
                            <td>{{ $galeris->firstItem() + $index }}</td>

                            <td>
                                <img src="{{ asset('images/' . $galeri->gambar) }}"
                                     alt="{{ $galeri->judul }}"
                                     style="width: 70px; height: 70px; object-fit: cover;"
                                     class="rounded border">
                            </td>

                            <td class="fw-semibold">
                                {{ $galeri->judul }}
                            </td>

                            <td>
                                {{ $galeri->keterangan ?? '-' }}
                            </td>

                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.galeri.edit', $galeri->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.galeri.destroy', $galeri->id) }}"
                                          onsubmit="return confirm('Hapus foto galeri ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada foto galeri.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $galeris->links() }}
        </div>

    </div>
</div>

@endsection