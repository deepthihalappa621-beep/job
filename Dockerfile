
# PHP with Apache
FROM php:8.2-apache

# Install MySQL database extensions
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Enable Apache rewrite module
RUN a2enmod rewrite

# Set project directory
WORKDIR /var/www/html

# Copy all project files into Apache
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html

# Apache port
EXPOSE 80
