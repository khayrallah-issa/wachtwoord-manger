FROM php:8.2-apache

# PDO MySQL extensie installeren (nodig voor database verbinding)
RUN docker-php-ext-install pdo pdo_mysql

# Apache mod_rewrite aanzetten
RUN a2enmod rewrite

# Projectbestanden kopiëren naar de webserver map
COPY . /var/www/html/

# Juiste rechten instellen
RUN chown -R www-data:www-data /var/www/html
