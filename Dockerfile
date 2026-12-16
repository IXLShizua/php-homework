FROM php:8.4-cli

# Расширение для работы с MySQL.
RUN docker-php-ext-install pdo_mysql

WORKDIR /app
COPY . /app

CMD ["php", "-S", "0.0.0.0:8000", "-t", "/app/public"]
