<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil seeder baru kita secara berurutan
        $this->call([
            UsersTableSeeder::class,
            CategoriesSeeder::class,
            InnovationsSeeder::class,
            // Tambahkan seeder lain di sini jika perlu
        ]);
    }
}
