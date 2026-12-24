# Stage 1: Install Composer dependencies (so vendor/livewire/flux exists for Vite)
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --prefer-dist --optimize-autoloader
RUN composer require mpdf/mpdf:^8.2 --no-scripts --update-no-dev --ignore-platform-reqs

# Stage 2: Build Vite assets (CSS/JS) with access to vendor/
FROM node:20 AS assets
WORKDIR /app
COPY package.json package-lock.json* ./
RUN npm install
COPY . .
COPY --from=vendor /app/vendor ./vendor
RUN npm run build

# Stage 3: Final PHP runtime container
FROM php:8.4-cli
WORKDIR /app

# Install system dependencies & PHP extensions needed for Laravel
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libonig-dev libxml2-dev libsqlite3-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_sqlite mbstring zip exif pcntl bcmath gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Copy app code, vendor/, and compiled public/build/ assets
COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build

# Ensure Laravel storage & cache are writable
RUN mkdir -p storage/app/mpdf && chmod -R 775 storage bootstrap/cache

# Create SQLite database file and make it writable
RUN mkdir -p database && touch database/database.sqlite && chmod -R 775 database

EXPOSE 10000

CMD php artisan config:clear && php artisan migrate --force && php artisan app:super-admin && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
