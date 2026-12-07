
# Menggunakan PHP 8.2 dengan Apache
FROM php:8.2-apache

# Memasang ekstensi MySQLi untuk koneksi database
RUN docker-php-ext-install mysqli \
    && docker-php-ext-enable mysqli

# Menentukan folder kerja aplikasi
WORKDIR /var/www/html

# Menyalin seluruh source code ke dalam container
COPY . /var/www/html/

# Menyiapkan folder gambar agar dapat digunakan untuk upload
RUN mkdir -p /var/www/html/assets/img \
    && chown -R www-data:www-data /var/www/html/assets/img \
    && chmod -R 775 /var/www/html/assets/img

# Membuka port Apache
EXPOSE 80
