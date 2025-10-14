# ==============================
# VNTourist Laravel - Render PHP Deployment (Fixed)
# ==============================

FROM php:8.2-apache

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

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Sao chép toàn bộ mã nguồn vào container
COPY . /var/www/html

WORKDIR /var/www/html

RUN composer install --no-interaction --no-plugins --no-scripts && \
    composer dump-autoload && \
    php artisan key:generate --force || true

# 👇 Thêm dòng này để Apache trỏ đúng vào thư mục Laravel /public
RUN echo "DocumentRoot /var/www/html/public" >> /etc/apache2/sites-available/000-default.conf

RUN chmod -R 777 storage bootstrap/cache

EXPOSE 80

CMD ["apache2-foreground"]
