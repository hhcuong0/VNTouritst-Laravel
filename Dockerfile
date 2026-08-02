# ==============================
# VNTourist Laravel - Render PHP Deployment
# Frontend demo, no database
# ==============================

FROM php:8.2-apache

# Cài các thư viện hệ thống và PHP extensions
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Cài Composer
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

# Thư mục dự án
WORKDIR /var/www/html

# Copy toàn bộ source code
COPY . .

# Cài Laravel dependencies
ENV COMPOSER_ALLOW_SUPERUSER=1

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

# Bật Apache rewrite
RUN a2enmod rewrite

# Ghi đè cấu hình port Apache để chạy đúng trên Render
RUN printf '%s\n' \
    'Listen 10000' \
    > /etc/apache2/ports.conf

# Ghi đè VirtualHost:
# - chạy ở port 10000
# - trỏ trực tiếp vào thư mục public của Laravel
# - cho phép Laravel sử dụng .htaccess
RUN printf '%s\n' \
    '<VirtualHost *:10000>' \
    '    ServerName localhost' \
    '    DocumentRoot /var/www/html/public' \
    '' \
    '    <Directory /var/www/html/public>' \
    '        Options FollowSymLinks' \
    '        AllowOverride All' \
    '        Require all granted' \
    '        DirectoryIndex index.php' \
    '    </Directory>' \
    '' \
    '    ErrorLog ${APACHE_LOG_DIR}/error.log' \
    '    CustomLog ${APACHE_LOG_DIR}/access.log combined' \
    '</VirtualHost>' \
    > /etc/apache2/sites-available/000-default.conf

# Tạo các thư mục Laravel cần để ghi cache, session và log
RUN mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Cấp quyền cho Apache
RUN chown -R www-data:www-data \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache \
    && chmod -R 775 \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache

# Render Web Service sử dụng port 10000
EXPOSE 10000

# Khởi động Apache
CMD ["apache2-foreground"]