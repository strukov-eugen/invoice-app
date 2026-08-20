FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    git \
    libcurl4-openssl-dev \
    libpq-dev \
    unzip \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install curl pdo_pgsql pgsql

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY docker/backend/php-fpm.conf /usr/local/etc/php-fpm.d/www.conf

WORKDIR /var/www/backend

COPY backend/ /var/www/backend

RUN composer install --prefer-dist --no-interaction --optimize-autoloader \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 9000

CMD ["sh", "-c", "php artisan migrate --force && php-fpm"]
