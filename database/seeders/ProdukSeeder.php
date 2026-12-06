<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'nama' => 'Beras Ramos Pulen 5 Kg',
                'kategori' => 'Beras & Biji-bijian',
                'harga' => 74000,
                'stok' => 'Tersedia',
                'gambar' => 'beras-ramos.jpg',
                'deskripsi' => 'Beras putih bersih dan pulen untuk konsumsi harian keluarga.',
            ],
            [
                'nama' => 'Beras Pandan Wangi 2.5 Kg',
                'kategori' => 'Beras & Biji-bijian',
                'harga' => 41000,
                'stok' => 'Tersedia',
                'gambar' => 'beras-pandan.jpg',
                'deskripsi' => 'Beras wangi alami dengan tekstur nasi lembut.',
            ],
            [
                'nama' => 'Kacang Hijau Kupas 500 gr',
                'kategori' => 'Beras & Biji-bijian',
                'harga' => 14000,
                'stok' => 'Tersedia',
                'gambar' => 'kacang-hijau.jpg',
                'deskripsi' => 'Kacang hijau kering pilihan untuk bubur atau kue.',
            ],
            [
                'nama' => 'Minyak Goreng Kemasan 2 Liter',
                'kategori' => 'Minyak & Mentega',
                'harga' => 36000,
                'stok' => 'Tersedia',
                'gambar' => 'minyak-2l.jpg',
                'deskripsi' => 'Minyak goreng sawit jernih untuk menggoreng dan menumis.',
            ],
            [
                'nama' => 'Minyak Goreng Pouch 1 Liter',
                'kategori' => 'Minyak & Mentega',
                'harga' => 18500,
                'stok' => 'Tersedia',
                'gambar' => 'minyak-1l.jpg',
                'deskripsi' => 'Kemasan praktis 1 liter untuk kebutuhan rumah tangga.',
            ],
            [
                'nama' => 'Margarin Sachet 200 gr',
                'kategori' => 'Minyak & Mentega',
                'harga' => 9500,
                'stok' => 'Tersedia',
                'gambar' => 'margarin-200g.jpg',
                'deskripsi' => 'Cocok untuk olesan roti, tumisan, dan adonan kue.',
            ],
            [
                'nama' => 'Gula Pasir Putih 1 Kg',
                'kategori' => 'Gula & Kopi',
                'harga' => 17500,
                'stok' => 'Tersedia',
                'gambar' => 'gula-1kg.jpg',
                'deskripsi' => 'Gula kristal putih bersih untuk minuman dan masakan.',
            ],
            [
                'nama' => 'Gula Merah Aren 500 gr',
                'kategori' => 'Gula & Kopi',
                'harga' => 16000,
                'stok' => 'Tersedia',
                'gambar' => 'gula-merah.jpg',
                'deskripsi' => 'Gula batok alami untuk kolak, wedang, dan bumbu.',
            ],
            [
                'nama' => 'Kopi Bubuk Hitam 250 gr',
                'kategori' => 'Gula & Kopi',
                'harga' => 19000,
                'stok' => 'Tersedia',
                'gambar' => 'kopi-250g.jpg',
                'deskripsi' => 'Kopi bubuk aromatik untuk seduhan pagi atau malam.',
            ],
            [
                'nama' => 'Teh Celup Kotak Isi 25',
                'kategori' => 'Gula & Kopi',
                'harga' => 7500,
                'stok' => 'Tersedia',
                'gambar' => 'teh-25.jpg',
                'deskripsi' => 'Teh celup praktis untuk sajian hangat keluarga.',
            ],
            [
                'nama' => 'Telur Ayam Negeri 1 Kg',
                'kategori' => 'Telur & Mie Instan',
                'harga' => 28000,
                'stok' => 'Tersedia',
                'gambar' => 'telur-1kg.jpg',
                'deskripsi' => 'Telur segar pilihan dengan cangkang utuh.',
            ],
            [
                'nama' => 'Aqua galon 19 Liter',
                'kategori' => 'Air Minum & Minuman',
                'harga' => 22000,
                'stok' => 'Tersedia',
                'gambar' => 'aqua-19l.jpg',
                'deskripsi' => 'Air mineral kemasan 19 liter untuk kebutuhan rumah tangga.',
            ],
            [
                'nama' => 'Aqua botol 600 ml',
                'kategori' => 'Air Minum & Minuman',
                'harga' => 3000,
                'stok' => 'Habis',
                'gambar' => 'aqua-600ml.jpg',
                'deskripsi' => 'Air mineral kemasan 600 ml untuk kebutuhan sehari-hari.',
            ],
            [
                'nama' => 'Mie Instan Goreng',
                'kategori' => 'Telur & Mie Instan',
                'harga' => 4000,
                'stok' => 'Tersedia',
                'gambar' => 'mie-goreng.jpg',
                'deskripsi' => 'Mie instan goreng dengan bumbu khas untuk sajian cepat dan lezat.',
            ],
            [
                'nama' => 'Mie Instan Kuah Soto',
                'kategori' => 'Telur & Mie Instan',
                'harga' => 3500,
                'stok' => 'Tersedia',
                'gambar' => 'mie-soto.jpg',
                'deskripsi' => 'Mie kuah rasa soto gurih untuk menu praktis.',
            ],
        ];

        foreach ($items as $item) {
            Produk::create($item);
        }
    }
}