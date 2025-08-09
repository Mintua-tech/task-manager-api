# FROM php:8.2-cli

# WORKDIR /var/www

# COPY . .

# RUN apt-get update && apt-get install -y sqlite3 libsqlite3-dev && \
#     docker-php-ext-install pdo pdo_sqlite

# EXPOSE 8000

# CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]

FROM php:8.2-cli

RUN apt-get update && apt-get install -y sqlite3 libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite

WORKDIR /app

COPY . /app

CMD ["php", "-S", "0.0.0.0:8000", "-t", "app/public"]

