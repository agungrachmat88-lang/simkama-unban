FROM php:8.4-cli-bookworm

RUN docker-php-ext-install pdo_mysql \
    && php -m | grep -q pdo_mysql

WORKDIR /app
COPY . /app

ENV APP_ENV=testing
CMD ["php", "tests/railway_runner.php"]
