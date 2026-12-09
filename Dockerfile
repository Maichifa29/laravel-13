FROM php:8.3-apache
RUN apt-get update && apt-get install -y git unzip libpq-dev libzip-dev zip && docker-php-ext-install pdo pdo_pgsql pgsql zip
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --optimize-autoloader
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e " s!/var/www/html!\!g\ /etc/apache2/sites-available/*.conf
RUN sed -ri -e \s!/var/www/!\!g\ /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf
RUN a2enmod rewrite
CMD php artisan migrate --force && apache2-foreground
