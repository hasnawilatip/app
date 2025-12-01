# Docker configuration for Laravel deployment
FROM php:8.1-apache

# Set environment variables for Composer
ENV COMPOSER_ALLOW_SUPERUSER=1
ENV COMPOSER_NO_INTERACTION=1
ENV COMPOSER_PROCESS_TIMEOUT=600
ENV COMPOSER_MEMORY_LIMIT=-1

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    nodejs \
    npm \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Get latest Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Enable Apache rewrite module
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html

# Copy composer files first for better caching
COPY composer.json composer.lock ./

# Configure Composer for Docker environment
RUN composer config --global process-timeout 600 && \
    composer config --global disable-tls true && \
    composer config --global secure-http false && \
    composer config --global cache-read-only false

# Install PHP dependencies with retry mechanism
RUN composer clear-cache || true && \
    composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist --ignore-platform-reqs || \
    (echo "Retrying composer install..." && \
     composer install --no-dev --no-interaction --ignore-platform-reqs --prefer-dist) || \
    (echo "Final attempt with minimal options..." && \
     composer install --no-dev --no-interaction --ignore-platform-reqs)

# Copy application files
COPY . .

# Install Node dependencies and build assets
RUN npm ci --only=production --no-audit --no-fund || npm install --only=production --no-audit
RUN npm run build || npm run production || echo "Frontend build skipped"

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 storage bootstrap/cache

# Configure Apache DocumentRoot to Laravel's public folder
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Laravel optimization for production
RUN php artisan config:clear || true && \
    php artisan cache:clear || true && \
    php artisan view:clear || true && \
    php artisan route:clear || true

# Cache Laravel configurations
RUN php artisan config:cache || true && \
    php artisan route:cache || true && \
    php artisan view:cache || true

# Create storage directories if they don't exist
RUN mkdir -p storage/app/public storage/framework/{cache,sessions,testing,views} storage/logs

# Set final permissions
RUN chown -R www-data:www-data storage bootstrap/cache

# Expose port 80
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]
