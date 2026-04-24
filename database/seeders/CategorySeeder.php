<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Fiksi', 'deskripsi' => 'Buku-buku imajinatif seperti novel, cerpen, dan roman.'],
            ['nama_kategori' => 'Non-Fiksi', 'deskripsi' => 'Buku-buku berdasarkan fakta dan informasi nyata.'],
            ['nama_kategori' => 'Teknologi', 'deskripsi' => 'Buku-buku tentang pemrograman, IT, dan rekayasa perangkat lunak.'],
            ['nama_kategori' => 'Sains', 'deskripsi' => 'Buku-buku tentang ilmu pengetahuan alam dan matematika.'],
            ['nama_kategori' => 'Sejarah', 'deskripsi' => 'Buku-buku yang membahas peristiwa masa lalu dan tokoh sejarah.'],
            ['nama_kategori' => 'Agama', 'deskripsi' => 'Buku-buku tentang ilmu agama dan spiritualitas.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['nama_kategori' => $category['nama_kategori']],
                ['deskripsi' => $category['deskripsi']]
            );
        }
    }
}
