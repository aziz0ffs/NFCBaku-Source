FROM linkstackorg/linkstack@sha256:2920f70e15ae01a9d943cc90b96fc6198f6ac79260491deabf96103c42d49357

USER root
RUN sed -i 's/^Listen 80$/Listen 127.0.0.1:8091/' /etc/apache2/httpd.conf \
    && rm /etc/apache2/conf.d/ssl.conf \
    && printf '%s\n' 'memory_limit = 256M' 'upload_max_filesize = 8M' 'date.timezone = Asia/Baku' > /etc/php83/conf.d/40-nfcbaku.ini \
    && printf '%s\n' '<LocationMatch "^/(?:vendor|backups|database|storage|bootstrap|app|config|resources|routes)(?:/|$)|^/(?:artisan|composer[.](?:json|lock)|package(?:-lock)?[.]json|phpunit[.]xml|version[.]json|server[.]php)$">' 'Require all denied' '</LocationMatch>' > /etc/apache2/conf.d/deny-private.conf
USER 1000:1000
EXPOSE 8091
CMD ["httpd", "-D", "FOREGROUND"]
