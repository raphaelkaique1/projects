FROM php:8.6.0-fpm AS app

COPY --from=composer/composer:2.11.3-bin /composer /usr/bin/composer

WORKDIR /var/www

RUN apt-get update && \
    apt-get install -y --no-install-recommends \
        git \
        zip \
        unzip \
        libonig-dev \
        libpq-dev \
    && docker-php-ext-install -j"$(nproc)" \
        mbstring \
        pdo \
        pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*