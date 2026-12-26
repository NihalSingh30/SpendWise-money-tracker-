# Resep untuk menjalankan SpendWise di hosting. Tidak dipakai saat coding di laptop.
FROM php:8.3-apache

# Driver PostgreSQL untuk Neon, dan opcache supaya PHP lebih cepat
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev unzip \
    && docker-php-ext-install pdo_pgsql opcache \
    && rm -rf /var/lib/apt/lists/* \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && echo "expose_php = Off" > "$PHP_INI_DIR/conf.d/spendwise.ini"

# Pengaturan Apache kita menggantikan bawaannya
COPY docker/apache.conf /etc/apache2/ports.conf
RUN a2dissite 000-default && a2enmod rewrite

WORKDIR /var/www/html

# Paket Laravel dipasang lebih dulu supaya build berikutnya lebih cepat
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --no-scripts --no-autoloader

COPY . .
RUN composer dump-autoload --no-dev --optimize \
    && php artisan route:cache \
    && php artisan view:cache \
    && chown -R www-data:www-data storage bootstrap/cache

ENV PORT=80

# Environment variables baru tersedia saat website dinyalakan, jadi config disimpan di sini
CMD ["sh", "-c", "php artisan config:cache && exec apache2-foreground"]
