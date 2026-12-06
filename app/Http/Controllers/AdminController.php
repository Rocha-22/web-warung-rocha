<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $totalProduk = Produk::count();
        $produkTersedia = Produk::where('stok', 'Tersedia')->count();
        $produkHabis = Produk::where('stok', 'Habis')->count();
        $totalBerita = Berita::count();
        $totalGaleri = Galeri::count();

        return view('admin.dashboard', [
            'adminName' => $request->session()->get('auth_user_name', 'Admin'),
            'totalProduk' => $totalProduk,
            'produkTersedia' => $produkTersedia,
            'produkHabis' => $produkHabis,
            'totalBerita' => $totalBerita,
            'totalGaleri' => $totalGaleri,
        ]);
    }

    // --- CRUD PRODUK ---

    public function produkIndex(Request $request)
    {
        $cari = trim((string) $request->query('q'));
        $query = Produk::query();

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', '%' . $cari . '%')
                    ->orWhere('kategori', 'like', '%' . $cari . '%');
            });
        }

        $produks = $query->orderBy('id')->paginate(10)->withQueryString();

        return view('admin.produk.index', [
            'produks' => $produks,
            'cari' => $cari,
        ]);
    }

    public function produkCreate()
    {
        $kategoris = [
            'Beras & Biji-bijian',
            'Minyak & Mentega',
            'Gula & Kopi',
            'Telur & Mie Instan',
            'Air Minum & Minuman',
        ];

        return view('admin.produk.create', compact('kategoris'));
    }

    public function produkStore(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'in:Tersedia,Habis'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama.required' => 'Nama produk wajib diisi.',
            'kategori.required' => 'Kategori produk wajib dipilih.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka bulat.',
            'stok.required' => 'Status stok wajib dipilih.',
            'deskripsi.required' => 'Deskripsi produk wajib diisi.',
            'gambar.required' => 'Gambar produk wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $namaFile = $this->simpanGambar($request->file('gambar'), $validated['nama']);
        $validated['gambar'] = $namaFile;

        Produk::create($validated);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function produkEdit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategoris = [
            'Beras & Biji-bijian',
            'Minyak & Mentega',
            'Gula & Kopi',
            'Telur & Mie Instan',
            'Air Minum & Minuman',
        ];

        return view('admin.produk.edit', compact('produk', 'kategoris'));
    }

    public function produkUpdate(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'in:Tersedia,Habis'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama.required' => 'Nama produk wajib diisi.',
            'kategori.required' => 'Kategori produk wajib dipilih.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka bulat.',
            'stok.required' => 'Status stok wajib dipilih.',
            'deskripsi.required' => 'Deskripsi produk wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($produk->gambar);
            $validated['gambar'] = $this->simpanGambar($request->file('gambar'), $validated['nama']);
        } else {
            $validated['gambar'] = $produk->gambar;
        }

        $produk->update($validated);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function produkDestroy($id)
    {
        $produk = Produk::findOrFail($id);
        $this->hapusGambar($produk->gambar);
        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function produkExportPdf()
    {
    $produks = Produk::orderBy('id')->get();$tanggalCetak = now()->format('d-m-Y H:i');

    $pdf = Pdf::loadView('admin.produk.pdf', compact('produks', 'tanggalCetak'))
        ->setPaper('A4', 'landscape')
        ->setOptions([
            'chroot' => public_path(),
            'isRemoteEnabled' => true,
        ]);

    return $pdf->stream('laporan-produk-warung-rocha.pdf');
    }

    // --- CRUD BERITA / INFO TOKO ---

    public function beritaIndex()
    {
        $beritas = Berita::latest()->paginate(10);
        return view('admin.berita.index', compact('beritas'));
    }

    public function beritaCreate()
    {
        return view('admin.berita.create');
    }

    public function beritaStore(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:180'],
            'ringkasan' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->simpanGambar($request->file('gambar'), $validated['judul']);
        }

        Berita::create($validated);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita atau info warung berhasil ditambahkan.');
    }

    public function beritaEdit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    public function beritaUpdate(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:180'],
            'ringkasan' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($berita->gambar);
            $validated['gambar'] = $this->simpanGambar($request->file('gambar'), $validated['judul']);
        }

        $berita->update($validated);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita atau info warung berhasil diperbarui.');
    }

    public function beritaDestroy($id)
    {
        $berita = Berita::findOrFail($id);
        $this->hapusGambar($berita->gambar);
        $berita->delete();

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita atau info warung berhasil dihapus.');
    }

public function galeriEdit($id)
{
    $galeri = Galeri::findOrFail($id);

    return view('admin.galeri.edit', compact('galeri'));
}

    public function galeriUpdate(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($galeri->gambar);

            $validated['gambar'] = $this->simpanGambar(
                $request->file('gambar'),
                $validated['judul']
            );
        }

        $galeri->update($validated);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    // --- CRUD GALERI WARUNG ---

    public function galeriIndex()
    {
        $galeris = Galeri::latest()->paginate(10);
        return view('admin.galeri.index', compact('galeris'));
    }

    public function galeriCreate()
    {
        return view('admin.galeri.create');
    }

    public function galeriStore(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['gambar'] = $this->simpanGambar($request->file('gambar'), $validated['judul']);

        Galeri::create($validated);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function galeriDestroy($id)
    {
        $galeri = Galeri::findOrFail($id);
        $this->hapusGambar($galeri->gambar);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }

        public function beritaShow($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.show', compact('berita'));
    }

    

    // --- HELPER GAMBAR ---

    private function simpanGambar($file, string $prefix): string
    {
        $slug = Str::slug($prefix) ?: 'item';
        $ekstensi = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $namaFile = $slug . '-' . time() . '.' . $ekstensi;
        $file->move(public_path('images'), $namaFile);

        return $namaFile;
    }

    private function hapusGambar(?string $namaFile): void
    {
        if (!$namaFile) {
            return;
        }

        $dilindungi = [
            'aqua-19l.jpg',
            'aqua-600ml.jpg',
            'banner-sembako.jpg',
            'beras-pandan.jpg',
            'beras-ramos.jpg',
            'gula-1kg.jpg',
            'gula-merah.jpg',
            'kacang-hijau.jpg',
            'kopi-250g.jpg',
            'margarin-200g.jpg',
            'mie-goreng.jpg',
            'mie-soto.jpg',
            'minyak-1l.jpg',
            'minyak-2l.jpg',
            'teh-25.jpg',
            'telur-1kg.jpg',
        ];

        if (in_array($namaFile, $dilindungi, true)) {
            return;
        }

        $path = public_path('images/' . $namaFile);
        if (file_exists($path)) {
            @unlink($path);
        }
    }
}