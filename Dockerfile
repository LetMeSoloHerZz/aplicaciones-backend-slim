# ============================================================
# Imagen de produccion (PHP 8.3 + Apache)
#   docker build -t aplicaciones-slim .
#   docker run -p 8080:80 --env-file .env aplicaciones-slim
# En Render el puerto llega por la variable PORT.
# ============================================================

# --- Etapa 1: dependencias de Composer (sin paquetes de desarrollo) ---
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress --no-scripts

# --- Etapa 2: aplicacion ---
FROM php:8.3-apache

# Extension PDO MySQL (MySQL / TiDB Cloud) y mod_rewrite (public/.htaccess)
RUN docker-php-ext-install pdo pdo_mysql \
    && a2enmod rewrite

# php.ini de produccion: no muestra errores en pantalla
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Apache escucha en $PORT (80 por defecto; Render define otro)
ENV PORT=80
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
COPY . /var/www/html/
COPY --from=vendor /app/vendor /var/www/html/vendor

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
