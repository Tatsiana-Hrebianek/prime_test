FROM php:8.2-fpm

# system deps
RUN apt-get update && apt-get install -y \
    git zip unzip libonig-dev libxml2-dev libzip-dev libpng-dev libjpeg-dev libicu-dev \
    libpq-dev default-mysql-client nodejs npm libpng-dev

# extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd intl zip 

# composer
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# install npm tools if needed