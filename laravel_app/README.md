# Municipalidad Provincial de Calca

Portal institucional desarrollado con Laravel, MySQL/MariaDB, Blade y Bootstrap 5. La documentación operativa principal está en [`../README.md`](../README.md), [`../SECURITY.md`](../SECURITY.md) y [`../DEPLOYMENT.md`](../DEPLOYMENT.md).

## Requisitos

- PHP 8.2 o superior; PHP 8.3 es recomendado para producción.
- Composer.
- Node.js y npm.
- MySQL o MariaDB.

## Instalación

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Crear la base de datos `muni_calca` en MySQL/MariaDB y revisar las credenciales en `.env`.

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve --host=127.0.0.1 --port=8020
```

## Usuarios iniciales

El seeder solo crea usuarios si defines contraseñas explícitas en `.env`:

```env
MUNICIPAL_ADMIN_EMAIL=admin@municalca.gob.pe
MUNICIPAL_ADMIN_PASSWORD=
MUNICIPAL_EDITOR_EMAIL=editor@municalca.gob.pe
MUNICIPAL_EDITOR_PASSWORD=
```

El administrador puede gestionar todos los módulos y eliminar registros. El editor puede crear y editar noticias, comunicados y galería turística, sin permisos de eliminación ni configuración general.

## Facebook Graph API

La portada incluye la sección "Facebook Calca" para mostrar automáticamente las últimas 3 publicaciones oficiales.

1. Obtener un access token válido de Facebook Graph API para la página o perfil configurado.
2. Cifrar el token usando la llave `APP_KEY` del proyecto:

```bash
php artisan token:encrypt facebook
```

3. Copiar el resultado en `.env`:

```env
FACEBOOK_PAGE_ID=100352439267767
FACEBOOK_PROFILE_ID=100352439267767
FACEBOOK_SOURCE_TYPE=page
FACEBOOK_SOURCE_ID=100352439267767
FACEBOOK_GRAPH_VERSION=v25.0
FACEBOOK_ACCESS_TOKEN_ENCRYPTED="TOKEN_ENCRIPTADO"
FACEBOOK_CACHE_MINUTES=10
```

4. Limpiar caché de configuración:

```bash
php artisan config:clear
php artisan cache:clear
php artisan optimize:clear
php artisan facebook:clear-cache
php artisan facebook:test-feed
```

La portada consulta automáticamente las 3 publicaciones más recientes y las actualiza según `FACEBOOK_CACHE_MINUTES`. Si el token no está configurado o Facebook rechaza la solicitud, el sitio público conserva la carga de la página y muestra un aviso controlado con enlace al perfil oficial.

Mas detalle de seguridad: `docs/security-tokens.md`.

## Módulos incluidos

- Inicio con carrusel institucional.
- Municipalidad.
- Gerencias y oficinas.
- Turismo, atractivos y galería.
- Noticias.
- Comunicados con PDF opcional.
- Documentos normativos con filtros.
- Transparencia.
- Servicios al ciudadano.
- Contacto con formulario.
- Panel administrativo con roles.
