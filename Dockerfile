# Reproducible SIMKAMA fixed-htdocs runtime for isolated Railway testing.
FROM php:8.4-apache AS package
WORKDIR /src
COPY . .
RUN find reconstruction -type f -name '*.php' -print0 | xargs -0 -n1 php -l \
 && php reconstruction/rb03-30/tests/sql_splitter.php \
 && bash reconstruction/rb03-29/build_package.sh \
 && bash reconstruction/rb03-29/tests/verify_clean_package.sh

FROM php:8.4-apache
RUN set -eux; \
    docker-php-ext-install mysqli pdo_mysql mbstring; \
    a2enmod rewrite headers; \
    rm -rf /var/www/html/*
COPY --from=package /src/dist/rb03-29/htdocs/ /var/www/html/
RUN chown -R www-data:www-data /var/www/html
EXPOSE 80
HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
  CMD php -r '$c=@file_get_contents("http://127.0.0.1/"); exit($c!==false && str_contains($c,"SIMKAMA") ? 0 : 1);'
