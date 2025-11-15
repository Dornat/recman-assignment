FROM php:8.3-cli

WORKDIR /var/www/html

COPY . .

COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

RUN apt-get update && apt-get install -y unzip
RUN docker-php-ext-install pdo pdo_mysql
RUN /usr/local/bin/composer install

CMD [ "php", "-S", "0.0.0.0:8000", "-t", "public" ]