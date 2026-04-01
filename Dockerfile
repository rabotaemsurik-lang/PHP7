FROM php:8.2-apache

# Встановлюємо розширення для роботи з MySQL через PDO
RUN docker-php-ext-install pdo pdo_mysql

# Копіюємо файли проекту (опціонально, бо у вас є volumes)
COPY . /var/www/html/

# Надаємо права (опціонально)
RUN chown -R www-data:www-data /var/www/html