FROM php:8.3-fpm

WORKDIR /app

# Instala dependências
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    sqlite3 \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_sqlite

# Instala Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copia projeto
COPY . .

# Instala dependências Laravel
RUN composer install --no-interaction --prefer-dist

# Permissões
RUN chown -R www-data:www-data /app/storage /app/bootstrap/cache

EXPOSE 8000
