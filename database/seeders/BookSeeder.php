<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $tech = Category::where('nama_kategori', 'Teknologi')->first();
        $fiksi = Category::where('nama_kategori', 'Fiksi')->first();
        $sains = Category::where('nama_kategori', 'Sains')->first();

        $books = [
            [
                'kode_buku' => 'BK-001',
                'judul_buku' => 'Belajar Laravel 11',
                'penulis' => 'Taylor Otwell',
                'penerbit' => 'Tech Press',
                'tahun_terbit' => '2024',
                'category_id' => $tech->id ?? 1,
                'stok' => 10,
                'harga_buku' => 150000
            ],
            [
                'kode_buku' => 'BK-002',
                'judul_buku' => 'Clean Code',
                'penulis' => 'Robert C. Martin',
                'penerbit' => 'Pearson',
                'tahun_terbit' => '2008',
                'category_id' => $tech->id ?? 1,
                'stok' => 5,
                'harga_buku' => 250000
            ],
            [
                'kode_buku' => 'BK-003',
                'judul_buku' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => '2005',
                'category_id' => $fiksi->id ?? 1,
                'stok' => 15,
                'harga_buku' => 95000
            ],
            [
                'kode_buku' => 'BK-004',
                'judul_buku' => 'Bumi',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => '2014',
                'category_id' => $fiksi->id ?? 1,
                'stok' => 12,
                'harga_buku' => 85000
            ],
            [
                'kode_buku' => 'BK-005',
                'judul_buku' => 'Cosmos',
                'penulis' => 'Carl Sagan',
                'penerbit' => 'Random House',
                'tahun_terbit' => '1980',
                'category_id' => $sains->id ?? 1,
                'stok' => 8,
                'harga_buku' => 180000
            ],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['kode_buku' => $book['kode_buku']],
                $book
            );
        }
    }
}
