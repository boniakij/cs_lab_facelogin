FROM php:8.2-apache

# Install MariaDB server/client and PHP MySQL extension.
RUN apt-get update \
    && apt-get install -y --no-install-recommends mariadb-server mariadb-client \
    && docker-php-ext-install mysqli \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache rewrite module for future routing needs.
RUN a2enmod rewrite

WORKDIR /var/www/html

# Copy application files into Apache document root.
COPY . /var/www/html

# Startup script launches MariaDB, initializes schema, then starts Apache.
COPY docker/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

# Use a non-default listen port internally to keep intent explicit.
EXPOSE 8080
RUN sed -ri 's/Listen 80/Listen 8080/' /etc/apache2/ports.conf \
    && sed -ri 's/:80>/:8080>/' /etc/apache2/sites-available/000-default.conf

CMD ["/usr/local/bin/start.sh"]
