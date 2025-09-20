FROM php:7.2-fpm-alpine

#ENV COMPOSER_ALLOW_SUPERUSER=1 \
#    PATH="/root/.composer/vendor/bin:$PATH"

RUN apk update && apk add --no-cache \
        supervisor \
        nginx \
        freetype-dev \
        libjpeg-turbo-dev \
        libpng-dev \
        libxml2-dev \
        unzip \
        git \
        icu-dev \
        libzip-dev \
        oniguruma-dev \
    && docker-php-ext-install -j$(nproc) iconv \
    && docker-php-ext-configure gd --with-freetype-dir=/usr/include/ --with-jpeg-dir=/usr/include/ \
    && docker-php-ext-install -j$(nproc) gd zip mysqli pdo pdo_mysql soap \
    && docker-php-ext-enable gd
# Instalar composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/bin --filename=composer

RUN mkdir -p /run/nginx /var/www/html
RUN mkdir -p /var/log/php_fpm
RUN mkdir -p /var/log/nginx
RUN mkdir -p /var/log/supervisor
RUN mkdir -p /run/supervisor /var/log/supervisor && \
    chmod -R 777 /run/supervisor /var/log/supervisor

#COPY ./nginx.conf /etc/nginx/nginx.conf
#COPY ./php-fpm.conf /etc/php81/php-fpm.conf || true
COPY ./.config/supervisord.conf /etc/supervisord.conf
COPY ./.config/nws.conf /etc/nginx/conf.d/default.conf
COPY ./ /var/www/html   

#RUN rm /etc/nginx/http.d/default.conf && chown -R www-data:www-data ../html/

WORKDIR /var/www/html

#RUN composer install
EXPOSE 80

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisord.conf"]
#CMD [ "tail", "-f", "/dev/null" ]