
# ==========================================
# STAGE 1: Build frontend menggunakan Node.js
# ==========================================
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package*.json ./

RUN npm ci

COPY . .

RUN npm run build


# ==========================================
# STAGE 2: Jalankan Laravel menggunakan PHP
# ==========================================
FROM serversideup/php:8.4-fpm-nginx

WORKDIR /var/www/html

ENV PHP_OPCACHE_ENABLE=1
ENV NGINX_HTTP_PORT=10000

# Salin source code Laravel
COPY --chown=www-data:www-data . .

# Salin hasil build Vite dan Tailwind
COPY --from=frontend --chown=www-data:www-data /app/public/build ./public/build

# Install dependency Laravel
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader
