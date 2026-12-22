FROM php:8.4-fpm

RUN docker-php-ext-install pdo_mysql
RUN apt-get update && apt-get install -y unzip
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www/html
COPY app/ .
RUN composer install --no-dev
RUN chown -R www-data:www-data storage bootstrap/cache
