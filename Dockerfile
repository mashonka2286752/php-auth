FROM php:8.0-apache

# Устанавливаем расширение для работы с MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Копируем файлы проекта в веб-сервер
COPY . /var/www/html/

# Разрешаем перезапись URL (полезно для дальнейшего развития)
RUN a2enmod rewrite

EXPOSE 80
