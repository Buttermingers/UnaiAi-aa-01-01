#Docker Hub-eko PHP + Apache-ko irudi ofiziala oinarrizko irudi giza erabili

FROM php:8.2-apache

# Web aplikazioaren fitxagiak kontenedore barruan kopiatu

COPY . /var/www/html

# Apache  web-zerbitzariak erabiltzen duen portuaren informazioa erakutsi

EXPOSE 80


