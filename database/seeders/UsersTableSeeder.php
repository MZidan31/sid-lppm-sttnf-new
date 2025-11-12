<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema; // <-- TAMBAHKAN INI

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nonaktifkan pemeriksaan foreign key
        Schema::disableForeignKeyConstraints();

        // Hapus data lama jika ada
        User::truncate();

        // Aktifkan kembali pemeriksaan foreign key
        Schema::enableForeignKeyConstraints();

        // Password default
        $password = Hash::make('Password123!');

        User::create([
            'name' => 'Admin LPPM',
            'email' => 'admin@lppm.sttnf.ac.id',
            'password' => $password,
            'role' => UserRole::ADMIN,
        ]);

        User::create([
            'name' => 'Staf LPPM',
            'email' => 'staf@lppm.sttnf.ac.id',
            'password' => $password,
            'role' => UserRole::STAF,
        ]);

        User::create([
            'name' => 'Reviewer Eksternal',
            'email' => 'reviewer@eksternal.com',
            'password' => $password,
            'role' => UserRole::REVIEWER,
        ]);

        User::create([
            'name' => 'Dosen Penginovasi',
            'email' => 'dosen@dosen.sttnf.ac.id',
            'password' => $password,
            'role' => UserRole::DOSEN,
        ]);

        User::create([
            'name' => 'Mahasiswa Penginovasi',
            'email' => 'mhs@mahasiswa.sttnf.ac.id',
            'password' => $password,
            'role' => UserRole::MAHASISWA,
        ]);
    }
}
