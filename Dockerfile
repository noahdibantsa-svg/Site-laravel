FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip curl libonig-dev libsqlite3-dev libxml2-dev \
    && docker-php-ext-install pdo_sqlite mbstring xml \
    && curl -fsSL https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . .

RUN mkdir -p bootstrap/cache storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs storage/app/private storage/app/public database \
    && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist --no-scripts --no-progress --ignore-platform-reqs

ENV APP_ENV=production
ENV APP_DEBUG=false
ENV DB_CONNECTION=sqlite
ENV DB_DATABASE=/var/www/html/database/database.sqlite
ENV LOG_CHANNEL=stderr

EXPOSE 10000
CMD ["sh", "-c", "php artisan package:discover --ansi || true; php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"]
