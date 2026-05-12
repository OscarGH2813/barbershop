#!/bin/bash
set -e

echo "Esperando a que MySQL esté listo..."
until php -r "new PDO('mysql:host=${DB_HOST};port=${DB_PORT};dbname=${DB_DATABASE}', '${DB_USERNAME}', '${DB_PASSWORD}');" > /dev/null 2>&1; do
    echo "MySQL no disponible aún, reintentando en 3s..."
    sleep 3
done

echo "Ejecutando migraciones..."
php artisan migrate --force

echo "Ejecutando seeders..."
php artisan db:seed --force 2>/dev/null || true

echo "Limpiando cache de configuración..."
php artisan config:clear
php artisan cache:clear

echo "Arrancando servidor Laravel en 0.0.0.0:8000..."
exec php artisan serve --host=0.0.0.0 --port=8000
