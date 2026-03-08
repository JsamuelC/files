# ─────────────────────────────────────────
# Imagen base: PHP 8.2 con Apache
# ─────────────────────────────────────────
FROM php:8.2-apache

# Instalar extensión PDO para MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Habilitar mod_rewrite de Apache
RUN a2enmod rewrite

# Configurar directorio de trabajo
WORKDIR /var/www/html

# Copiar código fuente
COPY src/ /var/www/html/

# Permisos correctos
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Exponer puerto 80
EXPOSE 80
