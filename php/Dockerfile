FROM php:8.5-cli

WORKDIR /srv/app

RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"
COPY ./php/docker-php-custom.ini "$PHP_INI_DIR/conf.d/"

RUN --mount=type=bind,from=ghcr.io/php/pie:bin,source=/pie,target=/usr/local/bin/pie \
    set -eux; \
    apt update; \
    apt install -y git zip; \
    git config --global --add safe.directory /srv/app; \
    pie install php-ds/ext-ds:^1.8

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY . /srv/app/
COPY --chmod=755 php/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN composer install

ENTRYPOINT ["entrypoint.sh"]
