@extends('admin.template')

@section('title', 'Kelola Produk')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h5 class="fw-bold mb-0">Halaman Kelola Produk</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.produk.pdf') }}" class="btn btn-danger">Export PDF</a>
                <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">Tambah Data</a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.produk.index') }}" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text" name="q" value="{{ $cari }}" class="form-control" placeholder="Cari nama atau kategori produk...">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-success">Cari</button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produks as $index => $produk)
                        <tr>
                            <td>{{ $produks->firstItem() + $index }}</td>
                            <td>
                                <img src="{{ asset('images/' . $produk->gambar) }}" alt="{{ $produk->nama }}" style="width: 60px; height: 60px; object-fit: contain;" class="bg-white border rounded p-1">
                            </td>
                            <td class="fw-semibold">{{ $produk->nama }}</td>
                            <td>{{ $produk->kategori }}</td>
                            <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $produk->stok === 'Tersedia' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $produk->stok }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.produk.edit', $produk->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.produk.destroy', $produk->id) }}" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $produks->links() }}
        </div>
    </div>
</div>
@endsection