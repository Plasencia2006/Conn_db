# Imagen base con PHP y Apache
FROM php:8.2-apache

# Instalar extensiones necesarias (mysqli y pdo_mysql)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copiar los archivos de tu proyecto a la carpeta de Apache
COPY . /var/www/html/

# Dar permisos correctos
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Exponer el puerto 80 (Render lo usará automáticamente)
EXPOSE 80

# Apache arranca automáticamente con la imagen php:apache
