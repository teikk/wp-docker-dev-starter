FROM nginx:stable-alpine3.24-slim AS nginx
COPY docker/nginx /etc/nginx/templates
WORKDIR /opt/app/public

FROM php:8.6-fpm-alpine3.25 AS php_base
ENV APP_ENV=production

RUN apk add --no-cache --update \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev  \
    curl-dev \
    oniguruma-dev; \
    docker-php-ext-install pdo pdo_mysql mysqli curl zip mbstring; \
    docker-php-ext-configure gd --with-freetype --with-jpeg && docker-php-ext-install gd

COPY docker/php/php.extra.ini /usr/local/etc/php/conf.d/php.extra-99.ini

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar; \
    php wp-cli.phar --info; \
    chmod +x wp-cli.phar; \
    mv wp-cli.phar /usr/local/bin/wp; \
    mv "$PHP_INI_DIR/php.ini-$APP_ENV" "$PHP_INI_DIR/php.ini"

RUN mkdir -p /opt/app/public
WORKDIR /opt/app/

FROM php_base AS php_dev
ARG UID=1337
ARG GID=1337

ENV APP_ENV=development

RUN addgroup -g ${GID} -S developer; \
    adduser -u ${UID} -S -D -G developer developer; \
    chown -R developer:developer /opt/app/public; \
    mv "$PHP_INI_DIR/php.ini-$APP_ENV" "$PHP_INI_DIR/php.ini"

USER developer

FROM php_base AS release
COPY ./ ./
RUN composer install --optimize-autoloader --no-dev  --prefer-dist --no-scripts --no-progress --no-suggest; \
    composer dump-autoload --classmap-authoritative --no-dev;
RUN mkdir /opt/app/deploy; \
    cp -r /opt/app/public /opt/app/deploy/public; \
    cp -r /opt/app/storage /opt/app/deploy/storage; \
    cp -r /opt/app/vendor /opt/app/deploy/vendor; \
    cp -r /opt/app/composer.json /opt/app/deploy/composer.json; \
    cp -r /opt/app/wp-cli.yml /opt/app/deploy/wp-cli.yml; \
    cp -r /opt/app/config.php /opt/app/deploy/config.php;
    
FROM php_base AS php_prod
COPY --from=release --chown=www-data:www-data /opt/app/deploy /opt/app
RUN chown -R www-data:www-data /opt/app
USER www-data

FROM nginx AS nginx_prod
COPY --from=release /opt/app/deploy /opt/app/