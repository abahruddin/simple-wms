# Menggunakan image dasar PHP-FPM (FastCGI Process Manager)
FROM php:8.2-fpm-alpine

# Menginstall dependensi sistem yang dibutuhkan
RUN apk update && apk add \
    git \
    curl \
    libzip-dev \
    libpng-dev \
    jpeg-dev \
    g++ \
    make \
    autoconf \
    mysql-client \
    nodejs \
    npm \
    libxml2-dev

# Menginstall ekstensi PHP yang dibutuhkan Laravel
RUN docker-php-ext-install pdo pdo_mysql opcache bcmath soap 
RUN docker-php-ext-configure gd --with-jpeg
RUN docker-php-ext-install gd

# Menginstall Composer secara global
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Menetapkan direktori kerja
WORKDIR /var/www/html

# --- PERBAIKAN BUG CHMOD: Buat direktori dulu sebelum mengubah izin ---
# Flag -p memastikan folder induk (bootstrap) dibuat jika belum ada.
RUN mkdir -p storage bootstrap/cache

# Mengatur owner ke www-data (user yang menjalankan PHP-FPM)
RUN chown -R www-data:www-data /var/www/html

# Mengatur izin untuk folder storage dan bootstrap/cache
RUN chmod -R 775 storage 
RUN chmod -R 775 bootstrap/cache

# Menjalankan PHP-FPM
CMD ["php-fpm"]