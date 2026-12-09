FROM wordpress:7.2-php8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends curl libicu-dev libzip-dev unzip \
    && docker-php-ext-install -j"$(nproc)" intl zip exif \
    && rm -rf /var/lib/apt/lists/*

COPY wp-content/plugins/woocommerce /usr/src/wordpress/wp-content/plugins/woocommerce
COPY wp-content/themes/arab-industrial /usr/src/wordpress/wp-content/themes/arab-industrial
COPY wp-content/mu-plugins /usr/src/wordpress/wp-content/mu-plugins

RUN mkdir -p /usr/src/wordpress/wp-content/languages/plugins /usr/src/wordpress/wp-content/uploads \
    && curl -fsSL https://downloads.wordpress.org/translation/core/7.2/ar.zip -o /tmp/wp-ar.zip \
    && unzip -oq /tmp/wp-ar.zip -d /usr/src/wordpress/wp-content/languages \
    && curl -fsSL https://downloads.wordpress.org/translation/plugin/woocommerce/11.3.1/ar.zip -o /tmp/wc-ar.zip \
    && unzip -oq /tmp/wc-ar.zip -d /usr/src/wordpress/wp-content/languages/plugins \
    && rm -f /tmp/wp-ar.zip /tmp/wc-ar.zip /usr/src/wordpress/wp-content/languages/*.po /usr/src/wordpress/wp-content/languages/plugins/*.po \
    && chown -R www-data:www-data /usr/src/wordpress/wp-content
