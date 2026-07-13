# Seguridad de tokens

Este proyecto usa un Page Access Token de Meta Graph API para leer las 3 ultimas publicaciones de Facebook. El token real no debe quedar visible en codigo, vistas, logs, consola publica, archivos JS ni documentacion.

## Encriptar vs enmascarar

Encriptar significa transformar el token real con `Crypt::encryptString()` para guardarlo protegido en `.env`. Laravel puede desencriptarlo internamente con la misma `APP_KEY`.

Enmascarar significa mostrar solo una vista parcial para diagnostico, por ejemplo:

```text
EAAV************9AbC
```

El token enmascarado no sirve para conectarse a Meta; solo confirma que existe un valor sin revelar el secreto completo.

## Obtener el Page Access Token

1. En Meta for Developers, usa una app con permisos suficientes para leer publicaciones de la pagina.
2. Genera un Page Access Token para la pagina oficial.
3. Confirma que el Page ID sea:

```env
FACEBOOK_PAGE_ID=100352439267767
FACEBOOK_GRAPH_VERSION=v25.0
```

## Encriptar el token

Ejecuta el comando desde Laravel:

```powershell
cd C:\xampp\htdocs\muni_calca\laravel_app
php artisan token:encrypt facebook
```

El comando pedira el token real por consola en modo oculto cuando el terminal lo permita. Luego imprimira solo el valor encriptado.

## Guardar en .env

Pega el resultado en `.env` con este formato:

```env
FACEBOOK_ACCESS_TOKEN_ENCRYPTED="TOKEN_ENCRIPTADO"
```

No pegues el token real en `.env`, codigo, README, capturas, issues, logs ni archivos publicos.

## Probar la conexion

Despues de actualizar `.env`, limpia cache y prueba:

```powershell
php artisan config:clear
php artisan cache:clear
php artisan optimize:clear
php artisan facebook:test-feed
```

La salida debe mostrar:

```text
Encrypted token found: YES
Token decrypted: YES
Token preview: EAAV************9AbC
HTTP Status: 200
Posts received: 3
```

El token completo nunca debe aparecer.

## Advertencias

No subas `.env` al repositorio.

No cambies `APP_KEY` despues de encriptar tokens. Si `APP_KEY` cambia, Laravel no podra desencriptar los tokens existentes y tendras que volver a ejecutar `php artisan token:encrypt facebook`.

Si un token real fue expuesto, revocalo o regeneralo en Meta y vuelve a guardar una version encriptada nueva.
