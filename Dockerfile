FROM php:8.3-apache

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends wget; \
    rm -rf /var/lib/apt/lists/*; \
    docker-php-ext-install mysqli opcache; \
    a2enmod rewrite headers; \
    a2dissite 000-default; \
    sed -i 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf; \
    sed -i '/Listen 443/d' /etc/apache2/ports.conf

ENV APACHE_RUN_DIR=/tmp/apache2 \
    APACHE_PID_FILE=/tmp/apache2/apache2.pid \
    APACHE_LOCK_DIR=/tmp/apache2 \
    CI_ENV=production

COPY docker/apache.conf /etc/apache2/sites-enabled/siliwangi.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-siliwangi.ini
COPY docker/seed.sql docker/db-seed.php /opt/siliwangi/
COPY docker/entrypoint.sh /usr/local/bin/siliwangi-entrypoint
COPY docker/demo-reset /usr/local/bin/demo-reset

WORKDIR /var/www/html
COPY index.php healthz ./
COPY application ./application
COPY system ./system
COPY css ./css
COPY js ./js
COPY fonts ./fonts
COPY images ./images

# Uploaded project images live on the /tmp tmpfs; the repo images are the pristine seed.
RUN set -eux; \
    mkdir -p /opt/siliwangi/uploads; \
    mv images/projects /opt/siliwangi/uploads/projects; \
    ln -s /tmp/uploads/projects images/projects; \
    find /var/www/html -name Thumbs.db -delete; \
    chown -R root:root /var/www/html /opt/siliwangi; \
    chmod -R a+rX /var/www/html /opt/siliwangi

ARG GIT_SHA=unknown
LABEL org.opencontainers.image.revision=$GIT_SHA \
      org.opencontainers.image.source=https://github.com/hryer/SiliwangiDev

USER www-data
EXPOSE 8080
HEALTHCHECK --interval=30s --timeout=5s --start-period=20s CMD wget -q --spider http://127.0.0.1:8080/healthz || exit 1
ENTRYPOINT ["siliwangi-entrypoint"]
CMD ["apache2-foreground"]
