# syntax=docker/dockerfile:1

FROM php:8.4-fpm-bookworm AS php-builder

RUN apt-get update && apt-get install -y --no-install-recommends \
    $PHPIZE_DEPS \
    libpq-dev \
    libicu-dev \
    libzip-dev \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install -j"$(nproc)" \
    bcmath \
    intl \
    opcache \
    pcntl \
    pdo_pgsql \
    zip

ARG REDIS_EXT_VERSION=6.1.0
RUN curl -fsSL "https://pecl.php.net/get/redis-${REDIS_EXT_VERSION}.tgz" -o /tmp/redis.tgz \
    && pecl install /tmp/redis.tgz \
    && docker-php-ext-enable redis \
    && rm -f /tmp/redis.tgz


FROM php:8.4-fpm-bookworm AS php-runtime

RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libpq5 \
    libicu72 \
    libzip4 \
    && rm -rf /var/lib/apt/lists/*

COPY --from=php-builder /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=php-builder /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/
COPY --from=composer:2.11 /usr/bin/composer /usr/local/bin/composer

ARG UID=1000
ARG GID=1000

RUN groupadd --gid "${GID}" app \
    && useradd --uid "${UID}" --gid app --create-home --shell /bin/sh app \
    && mkdir -p /home/app/.composer/cache \
    && chown -R app:app /home/app

COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-app.ini
COPY docker/php/www.conf /usr/local/etc/php-fpm.d/www.conf

ENV COMPOSER_HOME=/home/app/.composer

USER app
WORKDIR /var/www/html

HEALTHCHECK --interval=10s --timeout=3s --start-period=10s --retries=3 \
    CMD php -r 'exit(@fsockopen("127.0.0.1", 9000, $errno, $errstr, 1) ? 0 : 1);'
