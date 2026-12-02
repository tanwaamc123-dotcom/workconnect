FROM php:8.3-apache

# The official php image already bundles curl, mbstring, openssl and pdo_sqlite,
# so only PostgreSQL and GD need to be built here.
RUN apt-get update \
    && apt-get install -y --no-install-recommends curl libpq-dev postgresql-client libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_pgsql gd \
    && a2enmod rewrite headers expires deflate \
    && rm -rf /var/lib/apt/lists/*

# Fail the build early (with a clear message) if a required extension is missing.
RUN php -r 'foreach (["pdo_pgsql","pdo_sqlite","mbstring","curl","gd","openssl"] as $e) { if (!extension_loaded($e)) { fwrite(STDERR, "Missing PHP extension: $e\n"); exit(1); } } echo "PHP extensions OK\n";'

WORKDIR /var/www/html
COPY . .
RUN mkdir -p storage/private/uploads storage/private/mail storage/private/logs storage/private/backups tmp \
    && chown -R www-data:www-data storage tmp \
    && chmod -R 750 storage tmp

EXPOSE 80
HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
    CMD curl -fsS "http://127.0.0.1/?page=health-live" >/dev/null || exit 1
CMD ["apache2-foreground"]
