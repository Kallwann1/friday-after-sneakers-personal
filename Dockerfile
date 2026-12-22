FROM php:8.4-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    unzip \
    git \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    libsqlite3-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        gd \
        pdo_mysql \
        pdo_sqlite \
        mbstring \
        zip \
        bcmath \
        intl \
        opcache \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's/^Listen .*/Listen 7860/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:[0-9]*>/<VirtualHost *:7860>/' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's|ErrorLog .*|ErrorLog /dev/stderr|' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's|CustomLog .*|CustomLog /dev/stdout combined|' /etc/apache2/sites-available/000-default.conf \
    && printf 'ServerName localhost\n<Directory /var/www/html/public>\n\tAllowOverride All\n\tRequire all granted\n</Directory>\n' > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel \
    && printf '\nexport APACHE_RUN_DIR=/tmp/apache2\nexport APACHE_PID_FILE=/tmp/apache2/apache2.pid\nexport APACHE_LOCK_DIR=/tmp/apache2/lock\n' >> /etc/apache2/envvars

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist

COPY . .
RUN composer dump-autoload --optimize --no-dev --no-interaction \
    && php artisan package:discover --ansi \
    && mkdir -p storage/app/public/images storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && php artisan storage:link --force \
    && chmod -R 777 storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 7860

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
