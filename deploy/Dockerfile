# The app as one image: PHP 8.3 + nginx (serversideup/php), Composer packages and the built
# front-end assets. Built on the server from a `git archive` of the repo:
#   docker build -f deploy/Dockerfile .
# Uploaded photos, logs and caches live in a volume (storage/), not in the image.

# 1. PHP packages
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts

# 2. Front-end assets (Vite). The Ziggy alias reads from vendor/, so it comes from step 1.
FROM node:22-slim AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY . .
COPY --from=vendor /app/vendor ./vendor
RUN npx vite build

# 3. The app
FROM serversideup/php:8.3-fpm-nginx
USER root
# Media Library needs GD and EXIF for the photo sizes; intl and bcmath for Laravel helpers.
RUN install-php-extensions gd exif intl bcmath
COPY --chown=www-data:www-data . /var/www/html
COPY --from=vendor --chown=www-data:www-data /app/vendor /var/www/html/vendor
COPY --from=assets --chown=www-data:www-data /app/public/build /var/www/html/public/build
# Make the folders Laravel needs inside the (possibly empty) storage volume on start.
COPY --chmod=755 deploy/storage-dirs.sh /etc/entrypoint.d/10-storage-dirs.sh
USER www-data
