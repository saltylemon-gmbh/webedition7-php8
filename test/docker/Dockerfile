ARG PHP_VERSION=8.5
FROM php:${PHP_VERSION}-apache

# Debian bullseye (base of the PHP 7.4 image) has been moved to archive.debian.org
RUN if grep -q bullseye /etc/os-release; then \
      echo "deb http://archive.debian.org/debian bullseye main" > /etc/apt/sources.list; \
      echo "deb http://archive.debian.org/debian-security bullseye-security main" >> /etc/apt/sources.list; \
      rm -f /etc/apt/sources.list.d/*; \
    fi

RUN apt-get update && apt-get install -y --no-install-recommends \
      libpng-dev libjpeg62-turbo-dev libfreetype6-dev libwebp-dev libzip-dev libicu-dev libxml2-dev libcurl4-openssl-dev \
    && docker-php-ext-configure gd --with-jpeg --with-freetype --with-webp \
    && docker-php-ext-install -j$(nproc) mysqli gd zip intl exif \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY php.ini /usr/local/etc/php/conf.d/zz-webedition.ini
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && touch /var/log/php_errors.log && chown www-data /var/log/php_errors.log
