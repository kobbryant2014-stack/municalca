# Boneyard Skeleton Loading Integration

## Objetivo

Integrar `boneyard-js` en el frontend Laravel/Blade de la Municipalidad Provincial de Calca para mostrar skeletons profesionales en estados de carga reales, sin migrar el proyecto a React, Vue u otro framework.

## Arquitectura

- Stack conservado: Laravel 12, Blade, Vite, Bootstrap 5, CSS propio y JavaScript vanilla.
- Dependencia instalada: `boneyard-js`.
- Entrada principal: `resources/js/app.js`.
- Adaptador vanilla: `resources/js/boneyard-loading.js`.
- Bones generados: `resources/js/bones/*.bones.json`.
- Registry importado una sola vez desde `resources/js/app.js`.

El adaptador usa:

- `snapshotBones` para exponer `window.__BONEYARD_SNAPSHOT` durante capturas CLI.
- `renderBones` para renderizar bones estáticos durante estados `loading`.
- `import.meta.glob('./bones/*.bones.json')` para consumir los bones generados sin duplicar imports manuales.

## Componentes Integrados

- `chatbot-messages`: skeleton del panel de mensajes mientras Axios espera la respuesta del chatbot.
- `content-card-media`: skeleton de imágenes lazy/remotas en tarjetas de home, noticias y turismo.

No se agregaron skeletons a encabezados, menús, footer ni contenido server-side que aparece completo al renderizar. Las pantallas admin se mantienen sin skeleton cliente porque están protegidas y renderizan datos desde el servidor sin fetch/Axios en el navegador.

## Comandos

Instalar dependencias:

```bash
npm install
```

Compilar producción:

```bash
npm run build
```

Generar bones con Laravel sirviendo en `127.0.0.1:8000`:

```bash
php artisan serve --host=127.0.0.1 --port=8000
npm run bones:force
```

Scripts disponibles:

```bash
npm run bones:build
npm run bones:force
npm run bones:watch
```

## Configuración

Archivo: `boneyard.config.json`

- `out`: `resources/js/bones`
- `breakpoints`: `375`, `768`, `1280`
- `wait`: `900`
- `skeletons`: rutas guiadas para `chatbot-messages` y `content-card-media`

Las claves visuales se guardan bajo `vanillaRuntime` y se aplican desde CSS/JS del proyecto. No se usan claves runtime top-level como `color` o `animate` porque la CLI de `boneyard-js@1.9.0` genera un registry con adaptador de framework cuando las detecta, y este proyecto no usa React/Vue.

## Estados

Chatbot:

- `loading`: se muestra `chatbot-messages`, `aria-busy="true"` y se deshabilita el input.
- `success`: se oculta el skeleton y se agrega el mensaje recibido.
- `error`: se oculta el skeleton y se muestra un mensaje alternativo.
- `empty`: el panel inicia vacío hasta que se abre y se muestra el mensaje inicial.

Imágenes:

- `loading`: se muestra `content-card-media` hasta `load` o `error`.
- `success`: se oculta el loader.
- `error`: se oculta el loader y queda disponible el `alt` del contenido real.

## Rutas Protegidas

No se guardan cookies, tokens ni credenciales. Las rutas admin no se capturan porque requieren autenticación y no tienen carga cliente real. Si más adelante se agregan widgets admin con fetch/Axios, crear fixtures ficticios y agregarlos a `boneyard.config.json`.

## Regeneración

Ejecutar `npm run bones:force` cuando cambien:

- el HTML/CSS del chatbot;
- dimensiones de tarjetas de noticias/turismo;
- breakpoints;
- paleta visual del skeleton;
- estructura de fixtures en `components/boneyard-fixtures.blade.php`.

Después de regenerar, ejecutar:

```bash
npm run build
php artisan test
```

## Producción

Los `.bones.json` y `registry.js` son archivos estáticos. La captura solo ocurre cuando la CLI define `window.__BONEYARD_BUILD`; en producción no se ejecutan snapshots ni se guardan datos.

## Problemas Comunes

- `0 bones`: revisar que los fixtures no tengan `display:none` durante `window.__BONEYARD_BUILD`.
- Playwright no instalado: ejecutar `npm run bones:force` con permisos para instalar Chromium.
- Warning `"use client"` en registry: la CLI puede añadirlo por autodetección de React. En este stack Blade se puede remover del registry generado si aparece.
- No aparece skeleton de imagen: verificar que el wrapper tenga `data-boneyard-media` y un hijo con `data-boneyard-loader`.
