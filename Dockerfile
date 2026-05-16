FROM php:8.2-apache

# Enable Apache rewrite module for future routing needs.
RUN a2enmod rewrite

WORKDIR /var/www/html

# Copy application files into Apache document root.
COPY . /var/www/html

# Use a non-default listen port internally to keep intent explicit.
EXPOSE 8080
RUN sed -ri 's/Listen 80/Listen 8080/' /etc/apache2/ports.conf \
    && sed -ri 's/:80>/:8080>/' /etc/apache2/sites-available/000-default.conf

CMD ["apache2-foreground"]
