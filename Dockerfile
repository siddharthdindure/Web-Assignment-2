
FROM php:8.2-apache

# Set working directory
WORKDIR /var/www/html

# Copy website files
COPY . /var/www/html/

# Configure Apache for Render
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf

# Set permissions
RUN chown -R www-data:www-data /var/www/html

# Expose Render port
EXPOSE 10000

# Start Apache
CMD ["apache2-foreground"]
