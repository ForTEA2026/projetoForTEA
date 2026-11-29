FROM php:8.2-apache
COPY . /var/www/html/
RUN mkdir -p /var/www/html/uploads/trajetoria \
&& chown -R www-data:www-data /var/www/html/uploads \
&& chmod -R 775 /var/www/html/uploads
RUN docker-php-ext-install mysqli pdo pdo_mysql
EXPOSE 80