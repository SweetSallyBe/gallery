FROM php:8.2-fpm
RUN apt-get update && apt-get install -y \
        libfreetype6-dev libjpeg62-turbo-dev libpng-dev libwebp-dev \
        libicu-dev libzip-dev git nano wget \
        zlib1g-dev libxml2-dev \
        vim curl debconf subversion  apt-transport-https apt-utils \
        build-essential locales acl mailutils wget nodejs zip unzip libicu-dev g++ \
        gnupg gnupg1 gnupg2 sudo ssh \
    && docker-php-ext-install -j$(nproc) iconv \
    && docker-php-ext-configure gd --with-freetype --with-jpeg -with-webp \
    && docker-php-ext-install -j$(nproc) gd \
    && docker-php-ext-configure intl \
    && docker-php-ext-install pdo mysqli pdo_mysql zip intl \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*;

RUN wget https://getcomposer.org/download/latest-stable/composer.phar \
    && mv composer.phar /usr/bin/composer && chmod +x /usr/bin/composer

RUN cd /usr/local/etc/php/conf.d/ && \
  echo 'memory_limit = 2G' >> /usr/local/etc/php/conf.d/docker-php-memlimit.ini

COPY . /var/www

WORKDIR /var/www

CMD ["apache2-foreground"]