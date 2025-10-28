FROM composer:2.6 as build

WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader

FROM php:8.2-alpine

# Install necessary PHP extensions
RUN docker-php-ext-install json

WORKDIR /app
COPY --from=build /app /app

# Create storage directories and set permissions
RUN mkdir -p storage/sessions && \
    chmod -R 755 storage/ && \
    chown -R www-data:www-data storage/

EXPOSE 8000

CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]