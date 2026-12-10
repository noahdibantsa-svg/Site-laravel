FROM php:8.3-cli

RUN apt-get update && apt-get install -y --no-install-recommends libonig-dev libsqlite3-dev unzip curl \
    && docker-php-ext-install pdo_sqlite mbstring \
    && curl -fsSL https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . .

# Composer's Laravel scripts need these writable directories during package discovery.
RUN mkdir -p bootstrap/cache storage/framework/{cache/data,sessions,views} storage/logs storage/app/private storage/app/public database \
    && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

ENV APP_ENV=production \
    APP_DEBUG=false \
    DB_CONNECTION=sqlite \
    DB_DATABASE=/var/www/html/database/database.sqlite

EXPOSE 10000
CMD php artisan optimize && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
