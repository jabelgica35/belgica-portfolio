# PHP 8.3 + Apache with PostgreSQL support, for Render (or any Docker host)
FROM php:8.3-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libpq-dev \
 && docker-php-ext-install pdo_pgsql pgsql \
 && rm -rf /var/lib/apt/lists/*

COPY . /var/www/html/
RUN rm -f /var/www/html/includes/config.php && chown -R www-data:www-data /var/www/html

# Render tells the app which port to use via $PORT (defaults to 80 elsewhere)
CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT:-80}/\" /etc/apache2/ports.conf && sed -i \"s/:80>/:${PORT:-80}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
