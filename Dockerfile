FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql \
    && a2enmod rewrite

# Railway tells the container which port to use through $PORT
ENV PORT=80
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf
COPY docker/apache.conf /etc/apache2/conf-enabled/campusevents.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY backend ./backend
COPY frontend ./frontend

# config.php is not in git: create it from the template, real values come from Railway variables
RUN cp backend/config/config.example.php backend/config/config.php \
    && composer install --working-dir=backend --no-dev --no-interaction --optimize-autoloader \
    && mkdir -p backend/logs && chown -R www-data:www-data backend/logs
