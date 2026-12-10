FROM php:8.3-cli

RUN apt-get update && apt-get install -y libonig-dev libsqlite3-dev unzip curl \
    && docker-php-ext-install pdo_sqlite mbstring \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN mkdir -p storage/framework/{cache,sessions,views} storage/logs database \
    && touch database/database.sqlite \
    && chmod -R 777 storage bootstrap/cache database

ENV APP_ENV=production
ENV APP_DEBUG=false
ENV DB_CONNECTION=sqlite
ENV DB_DATABASE=/var/www/html/database/database.sqlite

EXPOSE 10000
CMD php artisan optimize && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
