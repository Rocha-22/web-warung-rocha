<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $kategoriDipilih = $request->query('kategori');
        $kataKunci = trim((string) $request->query('q'));

        $query = Produk::query();

        if ($kategoriDipilih && $kategoriDipilih !== 'Semua') {
            $query->where('kategori', $kategoriDipilih);
        }

        if ($kataKunci !== '') {
            $query->where(function ($q) use ($kataKunci) {
                $q->where('nama', 'like', '%' . $kataKunci . '%')
                    ->orWhere('deskripsi', 'like', '%' . $kataKunci . '%');
            });
        }

        $produks = $query->orderBy('id')->paginate(6)->withQueryString();

        $kategoris = [
            'Semua',
            'Beras & Biji-bijian',
            'Minyak & Mentega',
            'Gula & Kopi',
            'Telur & Mie Instan',
            'Air Minum & Minuman',
        ];

        return view('katalog', [
            'produks' => $produks,
            'kategoris' => $kategoris,
            'kategoriDipilih' => $kategoriDipilih ?: 'Semua',
            'kataKunci' => $kataKunci,
        ]);
    }

    public function show($id)
    {
        $produk = Produk::findOrFail($id);

        return view('detail', [
            'produk' => $produk,
        ]);
    }
}