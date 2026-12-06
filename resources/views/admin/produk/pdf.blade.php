<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk - Warung Sembako Rocha</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { margin: 0 0 4px 0; }
        p { margin: 0 0 12px 0; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; vertical-align: middle; }
        th { background-color: #f2f2f2; }
        img.thumb { width: 55px; height: 55px; object-fit: cover; }
    </style>
</head>
<body>
    <h2>Laporan Daftar Produk - Warung Sembako Rocha</h2>
    <p>Alamat: Tangerang Selatan | Dicetak: {{ $tanggalCetak }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produks as $i => $produk)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        @if($produk->gambar && file_exists(public_path('images/' . $produk->gambar)))
                            <img src="{{ public_path('images/' . $produk->gambar) }}" alt="{{ $produk->nama }}" class="thumb">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $produk->nama }}</td>
                    <td>{{ $produk->kategori }}</td>
                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td>{{ $produk->stok }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>