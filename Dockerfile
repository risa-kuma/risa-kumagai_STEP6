FROM php:8.2-apache

# index.php なしでトップ URL を表示する（/ → contact.php）
RUN printf '%s\n' \
  '<Directory /var/www/html>' \
  '    DirectoryIndex contact.php' \
  '    AllowOverride All' \
  '    Require all granted' \
  '</Directory>' \
  > /etc/apache2/conf-available/00-contact-form.conf \
  && a2enconf 00-contact-form

WORKDIR /var/www/html

COPY . /var/www/html/

EXPOSE 80
