FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    libpq-dev \
    git \
    unzip \
    && docker-php-ext-install pdo pdo_pgsql

COPY docker/php.ini /usr/local/etc/php/

WORKDIR /var/www/html
COPY . .

RUN a2enmod rewrite
