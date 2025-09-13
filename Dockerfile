FROM php:8.1-apache

# Enable mysqli extension for database connection
RUN docker-php-ext-install mysqli

# Copy web files into container
COPY ./web/ /var/www/html/

EXPOSE 80
