FROM php:8.2-fpm-alpine

RUN apk update && \
    apk add --no-cache libpq-dev && \
    docker-php-ext-install pdo pdo_pgsql

COPY ./src /var/www/html/
RUN chown -R www-data:www-data /var/www/html
