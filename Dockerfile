# syntax=docker/dockerfile:1
FROM php:8.2-apache

ARG IMAGE_VERSION=1.0.0

LABEL org.opencontainers.image.title="tp-docker-php" \
      org.opencontainers.image.description="Application pédagogique PHP Apache" \
      org.opencontainers.image.version="${IMAGE_VERSION}"

ENV IMAGE_VERSION=${IMAGE_VERSION}

WORKDIR /var/www/html
COPY index.php info.php health.php ./
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

HEALTHCHECK --interval=20s --timeout=3s --start-period=10s --retries=3 \
  CMD curl -fsS http://localhost/health.php || exit 1
