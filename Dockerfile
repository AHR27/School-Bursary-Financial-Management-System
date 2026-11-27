# Use PHP 8.2 with PHP-FPM
FROM php:8.2-fpm

# Install system packages required by PHP
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    && docker-php-ext-install pdo pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Copy Composer from the official Composer image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set application working directory
WORKDIR /var/www/html

# Copy project files
COPY . .

# Install PHP dependencies
RUN composer install \
    --no-interaction \
    --prefer-dist \
    --no-dev \
    --no-progress

# Create storage directory and assign permissions
RUN mkdir -p /var/www/html/storage/receipts \
    && chown -R www-data:www-data /var/www/html/storage \
    && chmod -R 750 /var/www/html/storage

# Expose PHP-FPM port internally
EXPOSE 9000

# Start PHP-FPM
CMD ["php-fpm"]