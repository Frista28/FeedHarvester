FROM php:8.2-fpm

# Установка зависимостей, расширений и т.д.
RUN apt-get update && apt-get install -y \
    git curl zip unzip supervisor libpng-dev libonig-dev libxml2-dev libzip-dev libicu-dev \
 && docker-php-ext-install pdo_mysql mbstring bcmath gd intl zip pcntl \
 && pecl install redis \
 && docker-php-ext-enable redis

# Копируем конфиги с правильными путями относительно контекста сборки
COPY docker/php/php.ini /usr/local/etc/php/php.ini
COPY docker/supervisord/supervisord.conf /etc/supervisord.conf

WORKDIR /var/www

# Копируем composer из официального образа
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer