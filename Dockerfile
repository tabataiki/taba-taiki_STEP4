FROM php:8.4.21RC1-apache-trixie
COPY src/ /var/www/html/



COPY src/practice.php /var/www/html/


COPY src/ /var/www/html/