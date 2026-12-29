#!/bin/bash
P="${PORT:-80}"
sed -i "s/^Listen 80$/Listen $P/" /etc/apache2/ports.conf
sed -i "s/:80>/:$P>/" /etc/apache2/sites-available/000-default.conf
grep -q "^ServerName" /etc/apache2/apache2.conf || echo "ServerName localhost" >> /etc/apache2/apache2.conf
mkdir -p /var/www/html/datos
chmod -R 777 /var/www/html/datos
echo "Apache en puerto $P"
apache2-foreground