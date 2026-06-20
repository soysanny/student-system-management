FROM php:8.2-apache

# mysqli isn't strictly needed since we use PDO, but installing both
# is a common safety net and barely adds build time.
RUN docker-php-ext-install pdo pdo_mysql mysqli

COPY app/ /var/www/html/

EXPOSE 80
