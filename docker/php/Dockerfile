FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    libicu-dev libzip-dev zip unzip git curl libpng-dev libonig-dev libxml2-dev \
  && docker-php-ext-install intl pdo_mysql zip opcache \
  && pecl install apcu && docker-php-ext-enable apcu \
  && rm -rf /var/lib/apt/lists/*

# Install Composer binary from official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Create non-root user to match common host UID (1000)
RUN useradd -u 1000 -m symfony || true
RUN chown -R symfony:www-data /var/www
USER symfony

CMD ["php-fpm"]
