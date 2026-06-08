# ConectaLocal

ConectaLocal es una plataforma web en Laravel para conectar personas que ofrecen y solicitan servicios dentro de una comunidad local.

## Modulos incluidos

- Autenticacion: registro, inicio de sesion y cierre de sesion.
- Roles y permisos con Spatie Permission: administrador, proveedor y solicitante.
- Gestion de perfiles: telefono, barrio, biografia y habilidades.
- Publicacion de servicios: crear, editar, eliminar y pausar ofertas.
- Busqueda y filtrado por categoria.
- Solicitudes de servicios entre usuarios.
- Calificaciones y comentarios sobre servicios finalizados.
- Historial de servicios realizados o solicitados.
- Panel administrativo con resumen de usuarios, servicios, solicitudes y calificaciones.

## Instalacion

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Para probar rapidamente con SQLite, cambia en `.env`:

```env
DB_CONNECTION=sqlite
```

La arquitectura del documento propone MySQL. Para usarlo, crea una base de datos llamada `conectalocal` y conserva la configuracion de `.env.example`.

## Cuentas demo

Todas usan la contraseña `password`.

- Administrador: `admin@conectalocal.test`
- Proveedor: `proveedor@conectalocal.test`
- Solicitante: `solicitante@conectalocal.test`

## Spatie Permission

El seeder crea los permisos:

- `gestionar usuarios`
- `publicar servicios`
- `solicitar servicios`
- `calificar servicios`
- `ver historial`

Y los asigna a los roles `administrador`, `proveedor` y `solicitante`.
