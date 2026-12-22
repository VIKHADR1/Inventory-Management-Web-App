FROM node:22-bookworm AS ui
WORKDIR /ui
ARG UI_REV=f02a9122ec4ba3b7109be2058a5ca5908489b357
RUN curl -fsSL --retry 3 "https://codeload.github.com/SawThomasMMK/Inventory-Management-Web-App/tar.gz/${UI_REV}" -o /tmp/ui.tar.gz \
    && tar xzf /tmp/ui.tar.gz --strip-components=1 \
    && npm ci --no-audit --no-fund \
    && VITE_API_BASE_URL=/api/v1 npm run build

FROM php:8.4-apache-bookworm
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev unzip \
    && docker-php-ext-install pdo_pgsql \
    && a2enmod rewrite \
    && sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction
COPY . .
RUN composer dump-autoload --no-dev --optimize --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache
COPY --from=ui /ui/dist/ public/
COPY deploy/htaccess public/.htaccess
EXPOSE 80
CMD ["sh", "-ec", "php artisan migrate --force && exec apache2-foreground"]
