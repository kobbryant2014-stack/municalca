# Despliegue en VPS

El despliegue recomendado usa Nginx, PHP-FPM, MySQL/MariaDB y versiones inmutables con un enlace simbólico `current`. Sustituye los valores entre `<...>` por datos reales del servidor; no los guardes en Git.

## 1. Paquetes

En Ubuntu/Debian instala Nginx, MySQL o MariaDB, Composer 2, Node.js 20+ y PHP 8.2+ con estas extensiones:

```bash
sudo apt update
sudo apt install nginx mysql-client php-fpm php-cli php-bcmath php-curl php-gd php-intl php-mbstring php-mysql php-opcache php-xml php-zip unzip
```

Crea un usuario de despliegue sin acceso root permanente y prepara:

```bash
sudo mkdir -p /var/www/municalca/releases /var/www/municalca/shared/storage
sudo chown -R <USUARIO_DESPLIEGUE>:www-data /var/www/municalca
```

## 2. Entorno compartido

```bash
cp laravel_app/.env.production.example /var/www/municalca/shared/.env
chmod 640 /var/www/municalca/shared/.env
```

Completa dominio, base de datos, correo y variables externas. Deja `APP_KEY` vacío solo hasta ejecutar `php artisan key:generate`. Usa `APP_DEBUG=false`, `APP_FORCE_HTTPS=true`, `SESSION_SECURE_COOKIE=true`, `LOG_CHANNEL=daily` y `LOG_LEVEL=warning`.

En el primer despliegue inicializa el almacenamiento compartido desde el repositorio:

```bash
cp -a laravel_app/storage/. /var/www/municalca/shared/storage/
chown -R <USUARIO_DESPLIEGUE>:www-data /var/www/municalca/shared
chmod -R ug+rwX /var/www/municalca/shared/storage
```

## 3. Publicar una versión

```bash
export RELEASE="$(date +%Y%m%d%H%M%S)"
git clone --depth 1 --branch main https://github.com/kobbryant2014-stack/municalca.git "/var/www/municalca/releases/$RELEASE"
cd "/var/www/municalca/releases/$RELEASE/laravel_app"
mv storage storage.release
ln -s /var/www/municalca/shared/storage storage
ln -s /var/www/municalca/shared/.env .env
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
npm ci --ignore-scripts
npm run build
php artisan storage:link
php artisan migrate --force
php artisan optimize
php artisan system:health
ln -sfn "/var/www/municalca/releases/$RELEASE" /var/www/municalca/current
sudo systemctl reload php8.2-fpm
sudo systemctl reload nginx
```

Después de verificar la versión, elimina `node_modules` de esa versión porque no se usa en ejecución. Conserva al menos las dos versiones anteriores para rollback.

En el primer servidor, antes de `migrate`, genera la clave una sola vez en el entorno compartido:

```bash
cd /var/www/municalca/releases/<RELEASE>/laravel_app
php artisan key:generate
```

No vuelvas a generar `APP_KEY`: invalidaría sesiones y valores cifrados.

## 4. Nginx

Configura el document root en `laravel_app/public`, nunca en la raíz del repositorio:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name <DOMINIO>;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name <DOMINIO>;
    root /var/www/municalca/current/laravel_app/public;
    index index.php;
    server_tokens off;
    client_max_body_size 12m;

    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css application/javascript application/json application/xml image/svg+xml;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_param DOCUMENT_ROOT $realpath_root;
        fastcgi_hide_header X-Powered-By;
    }

    location ~* \.(?:css|js|woff2)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        try_files $uri =404;
    }

    location ~* \.(?:avif|webp|png|jpe?g|svg|ico)$ {
        expires 30d;
        add_header Cache-Control "public";
        try_files $uri =404;
    }

    location ~ /\.(?!well-known) {
        deny all;
    }
}
```

Emite el certificado TLS solo después de que el dominio y DNS sean definitivos. Activa Brotli únicamente si el módulo está instalado. Mantén `SECURITY_HSTS_INCLUDE_SUBDOMAINS=false` hasta comprobar que todos los subdominios usan HTTPS.

## 5. PHP y scheduler

En el `php.ini` de producción:

```ini
expose_php = Off
display_errors = Off
log_errors = On
upload_max_filesize = 10M
post_max_size = 12M
memory_limit = 256M
opcache.enable = 1
opcache.validate_timestamps = 0
```

Ejecuta el scheduler cada minuto:

```cron
* * * * * cd /var/www/municalca/current/laravel_app && php artisan schedule:run >> /dev/null 2>&1
```

El scheduler refresca Facebook, comprueba salud y aplica la retención. Configura además un monitor externo ligero contra `https://<DOMINIO>/up`.

## 6. Backups y retención

- Guarda backups fuera de `public`, preferiblemente cifrados y en otro servidor o almacenamiento de objetos.
- Realiza backup diario de MySQL y de `shared/storage/app/public`.
- Conserva 7 copias diarias, 4 semanales y 3 mensuales, sujeto a la política institucional.
- Prueba una restauración en un entorno aislado al menos trimestralmente.
- No incluyas `.env`, tokens sin cifrar ni logs completos en paquetes compartidos.

## 7. Rollback

Si la verificación posterior falla, apunta `current` a la versión anterior y recarga servicios:

```bash
ln -sfn /var/www/municalca/releases/<RELEASE_ANTERIOR> /var/www/municalca/current
sudo systemctl reload php8.2-fpm
sudo systemctl reload nginx
```

No reviertas migraciones automáticamente si ya ingresaron datos. Las migraciones de esta versión son aditivas; evalúa el rollback de base de datos por separado y restaura el backup solo cuando sea necesario.

## 8. Verificación posterior

```bash
cd /var/www/municalca/current/laravel_app
php artisan about --only=environment
php artisan migrate:status
php artisan system:health
curl -I https://<DOMINIO>/up
curl -I https://<DOMINIO>/robots.txt
curl -I https://<DOMINIO>/sitemap.xml
```

Confirma manualmente login, logout, roles, contacto, carga de imágenes/PDF, navegación móvil, 404 y que no se muestran trazas con `APP_DEBUG=false`.
