FROM php:8.5-fpm

WORKDIR /var/www/html

RUN apt-get update \
    && apt-get install -y --no-install-recommends gosu git unzip libicu-dev libzip-dev libpq-dev $PHPIZE_DEPS \
    && docker-php-ext-install intl pdo_pgsql zip \
    && pecl install pcov \
    && docker-php-ext-enable pcov \
    && apt-get purge -y --auto-remove $PHPIZE_DEPS \
    && rm -rf /var/lib/apt/lists/* /tmp/pear

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY php.ini /usr/local/etc/php/conf.d/aci.ini

# Master runs as root; pool workers run as `dev` (host UID/GID via entrypoint).
RUN sed -i \
    -e 's/^user = www-data/user = dev/' \
    -e 's/^group = www-data/group = dev/' \
    /usr/local/etc/php-fpm.d/www.conf

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["php-fpm"]
