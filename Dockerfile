# Stufe 1: PHPUnit mit Composer installieren (das Composer-Image hat git und unzip schon dabei)
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock* ./
RUN composer install --no-interaction

# Stufe 2: das eigentliche Image
FROM php:8.3-apache

# PHP-Erweiterung für MariaDB (mit allen CPU-Kernen kompilieren)
RUN docker-php-ext-install -j"$(nproc)" pdo_mysql
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Apache soll nur den Ordner public/ ausliefern
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

# Abhängigkeiten aus Stufe 1 und Code kopieren (die .env bleibt bewusst draußen)
COPY --from=vendor /app/vendor vendor
COPY composer.json phpunit.xml ./
COPY src src
COPY public public
COPY templates templates
COPY tests tests

RUN chown -R www-data:www-data /var/www/html
