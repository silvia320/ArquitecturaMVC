# CRUD PHP

Proyecto base en PHP 8.1+ con PDO, PostgreSQL y arquitectura simple basada en SOLID.

## Requisitos

- PHP 8.1 o superior.
- PostgreSQL.
- Extensiones PHP `pdo` y `pdo_pgsql`.
- Apache con `mod_rewrite` habilitado.

## Video CRUD y aplicacion MVC
<video src="./video.mp4" controls width="100%">
</video>

## Capas

- `Controllers`: reciben las peticiones HTTP.
- `Services`: validaciones y reglas de negocio.
- `Repositories`: acceso a datos mediante PDO.
- `Entities`: objetos que representan los registros.
- `Views`: HTML.
- `Core`: utilidades generales.

## Seguridad

- No subir `.env` a Git.
- No publicar archivos internos.
- Mantener `APP_DEBUG=false` en producción.
- Los generadores se ejecutan únicamente por consola.
- En producción, configurar `public/` como directorio público del servidor.

## Rutas

Por convención:

`/recurso/accion/id`

Ejemplo:

`/products/edit/3`
