# ==============================
# VNTourist Laravel - Render PHP Deployment (Fixed)
# ==============================

FROM php:8.2-apache

# Cài các thư viện cần thiết cho Laravel
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zip \
    git \
    unzip \
    libonig-dev \
    libxml2-dev \
    curl \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Cài composer
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

# Copy mã nguồn vào container
WORKDIR /var/www/html
COPY . .

# Cài dependencies Laravel
RUN composer install --no-dev --optimize-autoloader

# Clear cache và set quyền
RUN php artisan config:clear && php artisan cache:clear && \
    chmod -R 777 storage bootstrap/cache

# Cấu hình Apache trỏ đúng vào thư mục public
RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|' /etc/apache2/sites-available/000-default.conf

# Cho phép override .htaccess
RUN echo '<Directory /var/www/html/public>\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' > /etc/apache2/conf-available/laravel.conf && \
    a2enconf laravel && a2enmod rewrite

# Render tự động gán biến môi trường $PORT → nên map tới Apache
ENV APACHE_RUN_USER www-data
ENV APACHE_RUN_GROUP www-data
ENV APACHE_PID_FILE /var/run/apache2/apache2.pid
ENV APACHE_LOCK_DIR /var/lock/apache2
ENV APACHE_LOG_DIR /var/log/apache2
ENV APACHE_RUN_DIR /var/run/apache2
ENV APACHE_LISTEN_PORT $PORT
RUN sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf

EXPOSE $PORT

# Khởi động Apache
CMD ["apache2-foreground"]
