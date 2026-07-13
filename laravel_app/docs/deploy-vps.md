# Despliegue en VPS

Esta guia asume un VPS Linux con Ubuntu, PHP 8.2 o superior, MySQL/MariaDB, Composer y Apache o Nginx.

## Ruta recomendada

Sube el proyecto a:

```bash
/var/www/muni_calca
```

El document root del dominio debe apuntar a:

```bash
/var/www/muni_calca/laravel_app/public
```

No apuntes el dominio a `laravel_app` ni a la raiz completa del proyecto.

## Archivos que no se suben

No subas:

```text
laravel_app/.env
laravel_app/node_modules
laravel_app/vendor
laravel_app/storage/logs/*.log
.git
```

En el servidor se crea un `.env` nuevo desde:

```bash
cp laravel_app/.env.production.example laravel_app/.env
```

## Comandos en el VPS

Desde `/var/www/muni_calca/laravel_app`:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan config:clear
php artisan cache:clear
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Si vas a usar el `FACEBOOK_ACCESS_TOKEN_ENCRYPTED` que ya tienes en tu computadora, copia tambien el mismo `APP_KEY` al `.env` del VPS. Si generas un `APP_KEY` nuevo en el VPS, debes volver a encriptar el token con:

```bash
php artisan token:encrypt facebook
```

Luego pega el resultado en:

```env
FACEBOOK_ACCESS_TOKEN_ENCRYPTED="TOKEN_ENCRIPTADO"
```

## Permisos

```bash
sudo chown -R www-data:www-data /var/www/muni_calca/laravel_app/storage /var/www/muni_calca/laravel_app/bootstrap/cache
sudo chmod -R 775 /var/www/muni_calca/laravel_app/storage /var/www/muni_calca/laravel_app/bootstrap/cache
```

## Apache

Activa rewrite:

```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

VirtualHost ejemplo:

```apache
<VirtualHost *:80>
    ServerName TU_DOMINIO.com
    ServerAlias www.TU_DOMINIO.com
    DocumentRoot /var/www/muni_calca/laravel_app/public

    <Directory /var/www/muni_calca/laravel_app/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/muni_calca_error.log
    CustomLog ${APACHE_LOG_DIR}/muni_calca_access.log combined
</VirtualHost>
```

## Nginx

Server block ejemplo:

```nginx
server {
    listen 80;
    server_name TU_DOMINIO.com www.TU_DOMINIO.com;
    root /var/www/muni_calca/laravel_app/public;

    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

## Verificaciones

```bash
php artisan about
php artisan facebook:test-feed
curl -I https://TU_DOMINIO.com
```

Debe responder `HTTP Status: 200` y recibir 3 publicaciones de Facebook.
