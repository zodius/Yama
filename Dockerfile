FROM php:8.0.30-zts-bullseye

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y --no-install-recommends \
        git \
        unzip \
        ca-certificates \
        libzip-dev \
        zlib1g-dev \
        graphviz \
    && docker-php-ext-install zip \
    && rm -rf /var/lib/apt/lists/*

# vld 0.18.0 — opcode dumper
RUN pecl install vld-0.18.0 \
    && docker-php-ext-enable vld

# parallel — needs ZTS build (the base image is -zts)
RUN pecl install parallel \
    && docker-php-ext-enable parallel

# xdebug
RUN pecl install xdebug-3.1.6 \
    && docker-php-ext-enable xdebug

# composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Bigger memory + longer execution for static analysis
RUN { \
        echo 'memory_limit=4G'; \
        echo 'max_execution_time=0'; \
        echo 'error_reporting=E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED'; \
        echo 'xdebug.mode=off'; \
    } > /usr/local/etc/php/conf.d/yama.ini

WORKDIR /Yama/Yama_src
CMD ["bash"]
