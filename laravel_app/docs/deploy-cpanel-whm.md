# Despliegue en WHM/cPanel

Datos confirmados:

```text
Dominio: municalca.gob.pe
Usuario cPanel: exviskcj
IP: 75.119.154.115
Servidor: WHM/cPanel en AlmaLinux 9.8
```

## Paquete recomendado

Usa el ZIP preparado para cPanel:

```text
C:\xampp\htdocs\muni_calca\cache\muni_calca_cpanel.zip
```

Este paquete contiene:

```text
laravel_app/
public_html/
```

No contiene `.env`, `vendor`, `node_modules`, `.git` ni logs.

## Donde subirlo

Sube el ZIP a:

```text
/home/exviskcj
```

No lo subas dentro de `public_html`.

Al descomprimir debe quedar:

```text
/home/exviskcj/laravel_app
/home/exviskcj/public_html
```

El `public_html/index.php` ya esta adaptado para cargar Laravel desde:

```text
/home/exviskcj/laravel_app
```

## Antes de reemplazar public_html

Si ya hay archivos en `public_html`, crea una copia:

```bash
cd /home/exviskcj
cp -a public_html public_html_backup_$(date +%F_%H%M)
```

## Configurar Laravel

En terminal:

```bash
cd /home/exviskcj/laravel_app
cp .env.production.example .env
```

Edita `.env` con:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://municalca.gob.pe
DB_DATABASE=TU_BASE_DE_DATOS
DB_USERNAME=TU_USUARIO_DB
DB_PASSWORD=TU_PASSWORD_DB
```

Si copias el `FACEBOOK_ACCESS_TOKEN_ENCRYPTED` de local, tambien copia el mismo `APP_KEY` local. Si generas un `APP_KEY` nuevo, vuelve a encriptar el token.

## Comandos

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan facebook:test-feed
```

## Permisos

```bash
chmod -R 775 storage bootstrap/cache
```

Si tienes acceso root:

```bash
chown -R exviskcj:exviskcj /home/exviskcj/laravel_app /home/exviskcj/public_html
```

## Verificacion

```bash
curl -I https://municalca.gob.pe
php artisan facebook:test-feed
```

Debe responder `200` y recibir 3 publicaciones.
