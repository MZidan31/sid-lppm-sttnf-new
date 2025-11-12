# Gunakan image PHP 8.2 CLI resmi sebagai basis
FROM php:8.2-cli

# Set working directory di dalam container
WORKDIR /var/www/html

# Instal ekstensi PHP yang umum dibutuhkan Laravel & Filament
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libgd-dev \
    # Ekstensi untuk database
    && docker-php-ext-install pdo pdo_mysql \
    # Ekstensi untuk manipulasi gambar (dibutuhkan Filament)
    && docker-php-ext-install gd \
    # Ekstensi untuk Filament/Livewire
    && docker-php-ext-install bcmath \
    # Ekstensi untuk 'composer install'
    && docker-php-ext-install zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer (Global)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Expose port untuk 'php artisan serve'
EXPOSE 8000

# Perintah default untuk menjalankan container
# Kita akan menjalankan 'artisan serve' dari docker-compose.yml
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]