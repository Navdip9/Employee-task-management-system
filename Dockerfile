# Use official PHP image with Apache
FROM php:8.2-apache

# Copy all website files to container
COPY . /var/www/html/

# Expose port 80
EXPOSE 80
