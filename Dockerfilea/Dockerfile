# syntax=docker/dockerfile:1
FROM php:7.2-fpm

#RUN usermod -u 1000 www-data
#RUN groupmod -g 1000 www-data

RUN apt-get update && apt-get install -y \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libpng-dev \
        libxml2-dev \
    && docker-php-ext-install -j$(nproc) iconv \
    && docker-php-ext-configure gd --with-freetype-dir=/usr/include/ --with-jpeg-dir=/usr/include/ \
    && docker-php-ext-install -j$(nproc) gd zip mysqli pdo pdo_mysql soap \
    && docker-php-ext-enable gd