FROM wordpress:7.2-php8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev libzip-dev \
    && docker-php-ext-install -j"$(nproc)" intl zip exif \
    && rm -rf /var/lib/apt/lists/*

COPY wp-content/plugins/woocommerce /usr/src/wordpress/wp-content/plugins/woocommerce
COPY wp-content/themes/arab-industrial /usr/src/wordpress/wp-content/themes/arab-industrial
COPY wp-content/mu-plugins /usr/src/wordpress/wp-content/mu-plugins

RUN mkdir -p /usr/src/wordpress/wp-content/uploads \
    && chown -R www-data:www-data /usr/src/wordpress/wp-content
