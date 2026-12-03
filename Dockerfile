FROM php:8.3-apache

# โค้ดเว็บ (ไฟล์ที่ไม่ต้องการถูกตัดออกด้วย .dockerignore)
COPY . /var/www/html/

# Render กำหนดพอร์ตผ่านตัวแปร PORT (ค่าเริ่มต้น 10000) — ให้ Apache ฟังพอร์ตนั้น
ENV PORT=10000
RUN sed -ri 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -ri 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf \
 && echo 'ServerName localhost' > /etc/apache2/conf-available/servername.conf \
 && a2enconf servername \
 && chown -R www-data:www-data /var/www/html

EXPOSE 10000
