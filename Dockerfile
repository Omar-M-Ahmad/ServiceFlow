# syntax=docker/dockerfile:1

FROM node:22-bookworm-slim AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM php:8.5-cli-bookworm AS php-deps
RUN apt-get update && apt-get install -y --no-install-recommends \
    libsqlite3-dev libzip-dev unzip git \
    && docker-php-ext-install pdo_sqlite bcmath zip \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
RUN composer install --no-dev --no-interaction --prefer-dist --no-progress --optimize-autoloader --no-scripts

FROM php:8.5-apache-bookworm AS runtime
RUN apt-get update && apt-get install -y --no-install-recommends \
    libsqlite3-dev libzip-dev unzip \
    && docker-php-ext-install pdo_sqlite bcmath zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY --from=php-deps /app/vendor ./vendor
COPY . .
# Copy compiled assets last so source files can never overwrite the production build.
COPY --from=frontend /app/public/build ./public/build
RUN php -r '$m=json_decode(file_get_contents("public/build/manifest.json"), true); $f=$m["resources/css/app.css"]["file"] ?? null; if (!$f || !is_file("public/build/".$f)) { fwrite(STDERR, "Compiled CSS missing from Vite manifest\\n"); exit(1); }' \\
    && rm -f public/hot
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/entrypoint.sh /usr/local/bin/serviceflow-entrypoint
RUN chmod +x /usr/local/bin/serviceflow-entrypoint \
    && printf '\nListen 10000\n' >> /etc/apache2/ports.conf \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R ug+rwX storage bootstrap/cache database

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
EXPOSE 80 10000
ENTRYPOINT ["serviceflow-entrypoint"]
