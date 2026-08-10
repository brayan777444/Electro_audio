FROM php:8.4-apache

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libzip-dev \
    && docker-php-ext-install pdo pdo_mysql zip

# Habilitar mod_rewrite para las rutas amigables de Laravel
RUN a2enmod rewrite

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader --ignore-platform-reqs

# Redirigir el DocumentRoot de Apache a la carpeta public de Laravel
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Crear el enlace simbólico del storage para las imágenes
RUN php artisan storage:link

EXPOSE 80

# Ejecutar migraciones automáticamente antes de encender el servidor Apache
CMD ["sh", "-c", "php artisan migrate --force && apache2-foreground"]