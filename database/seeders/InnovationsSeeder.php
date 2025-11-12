<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Innovation;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema; // <-- TAMBAHKAN INI

class InnovationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nonaktifkan pemeriksaan foreign key
        Schema::disableForeignKeyConstraints();

        Innovation::truncate();

        // Aktifkan kembali pemeriksaan foreign key
        Schema::enableForeignKeyConstraints();

        // Ambil user Dosen dan Mahasiswa untuk dijadikan pemilik inovasi
        $dosenUser = User::where('email', 'dosen@dosen.sttnf.ac.id')->first();
        $mhsUser = User::where('email', 'mhs@mahasiswa.sttnf.ac.id')->first();

        // Ambil beberapa kategori
        $catPembelajaran = Category::where('name', 'Inovasi Pembelajaran')->first();
        $catStartup = Category::where('name', 'Startup Digital')->first();

        // Data attachment dummy
        $attachment1 = [
            ['file_name' => 'proposal_gamifikasi.pdf', 'path' => 'inovasi/dummy-1.pdf', 'size' => 123456],
            ['file_name' => 'haki_gamifikasi.pdf', 'path' => 'inovasi/dummy-2.pdf', 'size' => 789012],
        ];

        $attachment2 = [
            ['file_name' => 'deck_sisfo_lppm.pdf', 'path' => 'inovasi/dummy-3.pdf', 'size' => 345678],
        ];

        Innovation::create([
            'title' => 'Gamifikasi Kurikulum Pembelajaran',
            'abstract' => 'Penerapan metode gamifikasi untuk meningkatkan motivasi belajar mahasiswa pada mata kuliah X.',
            'status' => 'pending',
            'attachments_meta' => $attachment1,
            'user_id' => $dosenUser->id,
            'category_id' => $catPembelajaran->id,
        ]);

        Innovation::create([
            'title' => 'Pengembangan Sistem Informasi LPPM (SID-LPPM)',
            'abstract' => 'Startup internal untuk mengelola data penelitian dan inovasi dosen di STT-NF.',
            'status' => 'verified',
            'attachments_meta' => $attachment2,
            'user_id' => $mhsUser->id,
            'category_id' => $catStartup->id,
        ]);

        // Tambahkan 3 inovasi lagi jika perlu...
    }
}
