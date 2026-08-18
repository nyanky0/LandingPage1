# ─────────────────────────────────────────────────────────
# Yuda Hernawan — SAP Portfolio (Laravel 13 + Docker)
# Multi-stage build: PHP 8.4 + Nginx + Node build
# ─────────────────────────────────────────────────────────

# ── Stage 1: Build frontend assets ─────────────────────
FROM node:22-alpine AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

# ── Stage 2: PHP runtime ───────────────────────────────
FROM php:8.4-fpm-alpine AS backend

RUN apk add --no-cache \
        libzip-dev \
        zip \
        unzip \
        icu-dev \
        oniguruma-dev \
        sqlite-dev \
        nginx \
        curl \
    && docker-php-ext-install \
        pdo_mysql \
        pdo_sqlite \
        mbstring \
        exif \
        pcntl \
        bcmath \
        zip \
        intl \
        opcache

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# App code (deps first for layer caching)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist

COPY . .
COPY --from=frontend /app/public/build public/build

RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && php artisan route:cache \
    && php artisan view:cache \
    && chown -R www-data:www-data storage bootstrap/cache

# ── Nginx config ────────────────────────────────────────
COPY docker/nginx.conf /etc/nginx/http.d/default.conf

EXPOSE 80

CMD ["sh", "-c", "php-fpm & nginx -g 'daemon off;'"]
