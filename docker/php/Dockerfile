# Start from an image that already has PHP 8.4 and Apache installed.
FROM php:8.4-apache

# Update the package list and install tools and PHP libraries needed by the app.
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    # Enable PHP features commonly used by web applications and databases.
    && docker-php-ext-install \
        pdo_mysql \
        mysqli \
        mbstring \
        bcmath \
        intl \
        zip \
    # Enable Apache URL rewriting, such as clean URLs.
    && a2enmod rewrite \
    # Remove downloaded package lists to keep the image smaller.
    && rm -rf /var/lib/apt/lists/*

# Copy Composer from an official Composer image into this image.
# Composer is used to install PHP packages and project dependencies.
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Copy the custom PHP settings into the container.
COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini

# Copy the Apache virtual-host configuration into the container.
COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf

# Set this folder as the main working folder for the container.
WORKDIR /var/www/html

# Document that Apache listens on port 80 inside the container.
EXPOSE 80
