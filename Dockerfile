FROM php:8.2-apache
RUN apt-get update && apt-get install -y libpq-dev && docker-php-ext-install pdo_pgsql
COPY . /var/www/html/
RUN mkdir -p /var/www/data && chown www-data:www-data /var/www/data
EXPOSE 80