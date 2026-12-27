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
    pdo_pgsql \
    pcntl \
    zip \
    opcache

RUN curl -fsSL https://pecl.php.net/get/redis-6.1.0.tgz -o /tmp/redis.tgz \
    && pecl install /tmp/redis.tgz \
    && docker-php-ext-enable redis \
    && rm /tmp/redis.tgz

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

ARG UID=1000
ARG GID=1000

RUN groupadd -g ${GID} app \
    && useradd -u ${UID} -g app -m app

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
