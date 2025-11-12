SID-LPPM STT-NF (Sistem Inovasi Dosen)Repositori ini berisi kode sumber untuk proyek SID-LPPM yang dibangun menggunakan Laravel 10, Filament v3, dan Docker.Repo URL: https://github.com/MZidan31/sid-lppm-sttnf-new.gitQuick Start (Docker)Panduan ini mengasumsikan Anda telah menginstal Git dan Docker (lihat STAGE_0_SETUP_GUIDE.md).Inisialisasi Proyek & Jalankan:Ada panduan rinci untuk setup pertama kali di file README_RUN.md. Silakan ikuti file itu terlebih dahulu.Menjalankan (Setelah setup awal):# Mulai container di background
docker-compose up -d
Aplikasi akan berjalan di http://localhost:8000.Menghentikan:docker-compose down
Berkontribusi & Push ke GitClone Repositori (Jika belum):git clone https://github.com/MZidan31/sid-lppm-sttnf-new.git sid-lppm-sttnf
cd sid-lppm-sttnf
Jika Anda baru bergabung dan repo sudah ada:Pastikan master atau main branch Anda terbaru:git checkout main
git pull origin main
Membuat Perubahan:Selalu buat branch baru untuk fitur atau perbaikan Anda.# Buat branch baru
git checkout -b fitur/nama-fitur-anda

# (Lakukan perubahan kode...)

# Tambahkan perubahan dan commit

git add .
git commit -m "feat: tambahkan fitur X"
Push Perubahan Anda:# Push branch baru Anda ke remote
git push -u origin fitur/nama-fitur-anda
Setelah itu, buat Pull Request (PR) di interface Git Anda (GitHub/GitLab).
