# Política de seguridad

## Versiones soportadas

La rama `main` es la versión mantenida. Las correcciones de seguridad se aplican primero en una rama de trabajo, pasan pruebas y revisión, y luego se integran a `main`.

## Reporte de vulnerabilidades

No publiques credenciales, datos personales ni detalles explotables en un issue público. Reporta el hallazgo por un canal privado al responsable de TI de la Municipalidad Provincial de Calca e incluye:

- Ruta o componente afectado.
- Impacto y condiciones necesarias para reproducirlo.
- Pasos mínimos de reproducción, sin datos reales.
- Propuesta de mitigación, si está disponible.

La entidad debe confirmar recepción, clasificar severidad y coordinar una fecha de corrección antes de divulgar el problema.

## Controles implementados

- ORM y consultas parametrizadas; no se construye SQL con entradas sin enlazar.
- Escape automático de Blade y creación segura de mensajes del chatbot mediante nodos de texto.
- CSRF en formularios web y peticiones Axios.
- Autenticación con sesión regenerada, hash de contraseña administrado por Laravel y roles `admin`/`editor`.
- Límites por identidad/IP para login, contacto y chatbot.
- CSP con nonce, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, protección de marcos y HSTS solo sobre HTTPS.
- Cookies `HttpOnly`, `SameSite` y, en producción, `Secure` y sesión cifrada.
- Cargas limitadas por tamaño, extensión, MIME real y dimensiones; nombres aleatorios y almacenamiento fuera del código público.
- Eliminación de archivos reemplazados para evitar crecimiento indefinido.
- Logs de accesos y cambios críticos con IP y agente de usuario en hash, sin contraseñas ni tokens.
- Errores 404/419/429/500/503 sin trazas, SQL, rutas internas ni variables de entorno.
- Política de retención configurable para datos operativos y personales.

## Reglas de secretos

- Genera `APP_KEY` directamente en cada servidor.
- Usa un usuario MySQL exclusivo con permisos solo sobre la base de la aplicación.
- No pases tokens como argumentos de consola; usa los comandos interactivos del proyecto.
- Rota inmediatamente cualquier secreto que haya aparecido en Git, logs, terminal compartida o una captura.
- Mantén `.env` con permisos `640`, propietario del usuario de despliegue y grupo de PHP-FPM.

## Verificación antes de publicar

```bash
composer audit --locked
npm audit
php artisan test
npm run build
php artisan system:health
git grep -n -I -E '(APP_KEY=base64:|DB_PASSWORD=.+|ACCESS_TOKEN=.+|PRIVATE KEY)'
```

Revisa manualmente los resultados del último comando: los ejemplos vacíos o marcadores documentales no son secretos.
