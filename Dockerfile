FROM php:8.3-fpm-alpine

ARG WWWUSER=1000
ARG WWWGROUP=1000

# Системные зависимости
RUN apk add --no-cache \
    bash git curl zip unzip icu-data-full oniguruma-dev icu-dev libzip-dev libpng-dev libjpeg-turbo-dev freetype-dev \
    libpq-dev $PHPIZE_DEPS \
 && docker-php-ext-configure intl \
 && docker-php-ext-install intl mbstring pdo pdo_mysql zip bcmath gd

# Opcache (на dev можно выключить, но пусть будет)
RUN docker-php-ext-install opcache

# Xdebug (опционально: раскомментируй если нужно)
# RUN pecl install xdebug && docker-php-ext-enable xdebug

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer


RUN apk add --no-cache nodejs npm


ARG WWWUSER=1000
ARG WWWGROUP=1000


RUN addgroup -S -g ${WWWGROUP} www 2>/dev/null || true \
 && adduser  -S -D -H -u ${WWWUSER} -G www www 2>/dev/null || true \
 && mkdir -p /var/www/html \
 && chown -R ${WWWUSER}:${WWWGROUP} /var/www/html

USER www
WORKDIR /var/www/html



COPY docker/php.ini /usr/local/etc/php/conf.d/php.ini
COPY docker/supervisor.conf /etc/supervisor/conf.d/supervisor.conf

USER www
WORKDIR /var/www/html

CMD ["php-fpm"]
