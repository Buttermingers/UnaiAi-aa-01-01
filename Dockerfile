# Usar una imagen base de PHP
FROM php:8.2-apache

# Instalar dependencias del sistema y Composer
RUN apt-get update && apt-get install -y git unzip
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Copiar los archivos del proyecto
COPY . /var/www/html/

# Ejecutar la instalación de dependencias
WORKDIR /var/www/html
RUN composer install --no-interaction --optimize-autoloader --no-dev

# Ajustar permisos para Apache
RUN chown -R www-data:www-data /var/www/html