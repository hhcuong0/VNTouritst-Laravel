# ==============================
# VNTourist Laravel - Render PHP Deployment (Frontend demo, no DB)
# ==============================

FROM php:8.2-apache

# Cài đặt các thư viện cần thiết
RUN apt-get update && apt-get install -y \
    libpng-dev libjpeg-dev libfreetype6-dev zip git unzip libonig-dev libxml2-dev curl \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Cài composer
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

# Làm việc trong thư mục gốc
WORKDIR /var/www/html
COPY . .

# Cài Laravel dependencies
RUN composer install --no-dev --optimize-autoloader

# ✅ Cấu hình Apache trỏ vào thư mục public
RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|' /etc/apache2/sites-available/000-default.conf

# ✅ Cho phép .htaccess hoạt động và bật rewrite
RUN echo '<Directory /var/www/html/public>\n\
    Options Indexes FollowSymLinks\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' > /etc/apache2/conf-available/laravel.conf && \
    a2enconf laravel && a2enmod rewrite

# ✅ Đặt ServerName để tránh cảnh báo domain
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# ✅ Cấp quyền cần thiết
RUN chmod -R 777 storage bootstrap/cache

# ✅ Render dùng cổng động
ENV APACHE_LISTEN_PORT=$PORT
RUN sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf

EXPOSE $PORT

# ✅ Khởi động Apache
CMD ["apache2-foreground"]
