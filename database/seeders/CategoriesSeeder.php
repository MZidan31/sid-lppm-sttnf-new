<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema; // <-- TAMBAHKAN INI

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nonaktifkan pemeriksaan foreign key
        Schema::disableForeignKeyConstraints();

        Category::truncate();

        // Aktifkan kembali pemeriksaan foreign key
        Schema::enableForeignKeyConstraints();

        $categories = [
            ['name' => 'Inovasi Pembelajaran', 'description' => 'Inovasi dalam metode, media, atau evaluasi pembelajaran.'],
            ['name' => 'Penelitian Terapan', 'description' => 'Hasil penelitian yang memiliki dampak praktis langsung.'],
            ['name' => 'Startup Digital', 'description' => 'Pengembangan produk atau layanan berbasis teknologi digital.'],
            ['name' => 'Pengabdian Masyarakat', 'description' => 'Program yang memberikan solusi nyata bagi masalah komunitas.'],
            ['name' => 'Karya Tulis Ilmiah', 'description' => 'Publikasi jurnal, prosiding, atau HAKI.'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
