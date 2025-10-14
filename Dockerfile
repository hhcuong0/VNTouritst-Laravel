# ==============================
# VNTourist Laravel - Render PHP Deployment
# ==============================

# Sử dụng PHP 8.2 + Apache
FROM php:8.2-apache

# Cài extension cần cho Laravel
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zip \
    git \
    unzip \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Cài Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy toàn bộ mã nguồn vào container
COPY . /var/www/html

# Làm việc tại thư mục Laravel
WORKDIR /var/www/html

# Cấp quyền ghi cho storage và cache
RUN chmod -R 777 storage bootstrap/cache

# Cài dependencies của Laravel
RUN composer install --no-interaction --no-plugins --no-scripts && \
    composer dump-autoload

# Sinh APP_KEY nếu chưa có
RUN php artisan key:generate --force || true

# Mở port 80 cho Apache
EXPOSE 80

# Chạy Apache (Render tự gọi lệnh này khi khởi động)
CMD ["apache2-foreground"]
