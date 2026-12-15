FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libsqlite3-dev libonig-dev curl nodejs npm \
    && docker-php-ext-install pdo pdo_sqlite pdo_mysql mbstring zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader \
    && npm install \
    && npm run build \
    && chmod -R 775 storage bootstrap/cache

CMD mkdir -p /tmp && touch /tmp/database.sqlite \
    && php artisan migrate --force \
    && php artisan db:seed --force \
    && (php artisan storage:link || true) \
    && exec php artisan serve --host=0.0.0.0 --port=${PORT:-8000}