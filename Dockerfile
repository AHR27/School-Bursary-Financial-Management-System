# Use PHP 8.2 with PHP-FPM
FROM php:8.2-fpm

# Install system packages required by PHP and Nginx
RUN apt-get update && apt-get install -y \
    nginx \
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
COPY . /var/www/html

# Install PHP dependencies
RUN composer install \
    --no-interaction \
    --prefer-dist \
    --no-dev \
    --no-progress
    
RUN composer dump-autoload --optimize

# Create storage directory and assign permissions
RUN mkdir -p /var/www/html/storage/receipts \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/public \
    && chmod -R 750 /var/www/html/storage

# Copy the custom Nginx configuration
# (We will create this file in Step 2)
COPY docker/nginx.conf /etc/nginx/sites-available/default

# Create a startup script to run both Nginx and PHP-FPM
RUN echo '#!/bin/sh\n\
php-fpm -D\n\
nginx -g "daemon off;"\n\
' > /usr/local/bin/start.sh && chmod +x /usr/local/bin/start.sh

# Expose port 80 for Railway (Nginx will listen here)
EXPOSE 80

RUN chown -R www-data:www-data /var/www/html

# Run the startup script
CMD ["/usr/local/bin/start.sh"]