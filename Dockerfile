FROM php:8.3-fpm

# Instalar dependencias del sistema y herramientas
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    # Instalar extensiones PHP necesarias para Laravel
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip\
    && pecl install redis \ 
    && docker-php-ext-enable redis \ 
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

EXPOSE 9000

CMD ["php-fpm"]