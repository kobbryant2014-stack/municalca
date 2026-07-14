# Portal de la Municipalidad Provincial de Calca

Portal institucional responsive construido con Laravel 12, Blade, Bootstrap 5, Vite y MySQL/MariaDB. Incluye contenido público, turismo, noticias, documentos, transparencia, formulario de contacto, panel por roles y orientación ciudadana mediante catálogo TUPA.

## Requisitos

- PHP 8.2 o superior con `bcmath`, `curl`, `fileinfo`, `gd`, `intl`, `mbstring`, `pdo_mysql`, `openssl`, `xml` y `zip`.
- Composer 2.
- Node.js 20 o superior y npm.
- MySQL 8 o MariaDB 10.6 o superior.

El código Laravel está en `laravel_app/`. La raíz contiene el adaptador para instalaciones cPanel donde el document root no puede apuntar directamente a `laravel_app/public`.

## Desarrollo

En PowerShell:

```powershell
cd C:\xampp\htdocs\muni_calca\laravel_app
composer install
Copy-Item .env.example .env
C:\xampp\php\php.exe artisan key:generate
```

Configura `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env`. Luego ejecuta:

```powershell
C:\xampp\php\php.exe artisan migrate --seed
C:\xampp\php\php.exe artisan storage:link
npm install
npm run build
C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000
```

El portal quedará disponible en `http://127.0.0.1:8000`. Para desarrollar CSS o JavaScript con recarga automática, ejecuta `npm run dev` en otra terminal.

## Calidad

```powershell
C:\xampp\php\php.exe artisan test
npm run build
composer audit --locked
npm audit
C:\xampp\php\php.exe artisan system:health
```

Para regenerar las imágenes WebP optimizadas desde los originales:

```powershell
cd C:\xampp\htdocs\muni_calca
C:\xampp\php\php.exe tools\optimize-images.php
```

## Configuración sensible

- Nunca se versionan `.env`, tokens, contraseñas, logs, cachés, backups, `vendor`, `node_modules` ni compilados locales.
- Las contraseñas iniciales solo se crean si se definen mediante variables `MUNICIPAL_ADMIN_PASSWORD` y `MUNICIPAL_EDITOR_PASSWORD`.
- El token de Facebook se cifra con `php artisan token:encrypt facebook`; el valor plano no se guarda.
- En producción se parte de `laravel_app/.env.production.example`, se genera una `APP_KEY` única y se activa HTTPS.

## Operación

- `php artisan system:health`: comprueba base de datos, permisos de escritura y espacio libre.
- `php artisan system:prune`: aplica las retenciones de sesiones, contactos leídos, conversaciones, consultas del chatbot, caché y trabajos fallidos.
- `php artisan schedule:run`: debe ejecutarse cada minuto mediante cron.
- Los logs de producción usan archivos diarios y retención configurable.

Consulta [DEPLOYMENT.md](DEPLOYMENT.md) para el procedimiento VPS y rollback, [SECURITY.md](SECURITY.md) para seguridad y `laravel_app/docs/` para Facebook, cPanel y Boneyard.
