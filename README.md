# PawFlow (AliCan)

PawFlow es una aplicación web para gestionar una peluquería canina. Combina una web pública de AliCan con un portal para clientes y un panel interno para el personal. La interfaz se construye con Laravel, Blade y Vite.

## Funcionalidades

- **Web pública:** página de inicio, información de contacto y blog con consejos de cuidado. Las entradas del blog se definen en el código; no hay un editor de contenidos.
- **Portal de clientes:** registro, acceso, gestión de mascotas y reserva, consulta, modificación o cancelación de citas propias.
- **Panel del personal:** agenda y gestión de citas, fichas de mascotas, clientes, servicios, usuarios y roles, según los permisos.
- **Disponibilidad de citas:** propone intervalos de media hora y comprueba la duración de los servicios y los solapamientos por empleado.
- **Cuenta del personal:** perfil, cambio y recuperación de contraseña, cierre de sesión y verificación de correo.
- **Fotos de mascotas:** almacenamiento en el disco público de Laravel.

## Roles y permisos

| Perfil | Permisos principales |
|---|---|
| **Administrador** | Acceso al panel; gestión de citas, mascotas, clientes, servicios, usuarios y roles. Puede eliminar citas. |
| **Recepcionista** | Gestión de clientes y mascotas; creación y edición de citas; consulta de la agenda y cambio de estado. No puede eliminar citas ni gestionar servicios, usuarios o roles. |
| **Empleado** | Consulta de la agenda y de las fichas de mascotas; puede cambiar el estado de las citas. No puede gestionar clientes ni crear, editar o eliminar citas o mascotas. |
| **Cliente** | Cuenta separada del personal. Solo consulta y administra sus mascotas y sus propias citas. |

Los nombres de rol almacenados deben coincidir con `Administrador`, `Recepcionista` y `Empleado`. Los permisos del personal se aplican mediante policies y middleware; las operaciones del cliente se restringen al cliente autenticado.

## Flujo de citas

1. El cliente registra una mascota si todavía no tiene ninguna.
2. Al solicitar una cita, elige una mascota propia, uno o varios servicios, un miembro del personal, una fecha y una hora.
3. La aplicación calcula la duración sumando la de los servicios seleccionados; si no suma al menos 30 minutos, utiliza 30 minutos.
4. Los inicios disponibles se ofrecen cada 30 minutos, de 09:00 a 20:30. Se excluyen los intervalos que se solapan con otra cita del mismo empleado y fecha; las citas canceladas no bloquean horarios.
5. No se permiten fechas pasadas ni horas ya transcurridas en el día actual. El estado inicial es `pending`.
6. El cliente puede modificar o cancelar únicamente citas `pending` futuras. Cancelar cambia el estado a `canceled`; no elimina el registro.
7. El personal puede cambiar el estado a `pending`, `completed` o `canceled`.

La comprobación de disponibilidad se repite al guardar la reserva para evitar aceptar una hora que haya dejado de estar disponible desde que se mostró el formulario.

## Rutas principales

| Área | Rutas |
|---|---|
| Web pública | `GET /`, `GET /blog`, `GET /contacts` |
| Acceso del personal | `GET/POST /login`, `POST /logout` |
| Registro de clientes | `GET/POST /register` |
| Panel interno | `GET /dashboard` (requiere personal autenticado y correo verificado) |
| Agenda interna | `/appointments` y acciones de recurso; `GET /appointments/availability` devuelve disponibilidad en JSON |
| Gestión interna | Recursos `/pets`, `/clients`, `/services`, `/users` y `/roles`; protegidos por autenticación y permisos |
| Perfil del personal | `/profile`, además de las rutas de contraseña y verificación de correo |
| Portal del cliente | `/cliente/dashboard`, `/cliente/mascotas` y `/cliente/citas` |
| Disponibilidad del cliente | `GET /cliente/citas/disponibilidad` devuelve disponibilidad en JSON |
| Acceso del cliente | `POST /cliente/login` y `POST /cliente/logout` |

El portal del cliente usa el guard `client`; el personal usa `web`. El registro público crea una cuenta de cliente y abre su sesión. La ruta `GET /cliente/login` actualmente redirige a `/login`; el envío de credenciales de cliente se atiende en `POST /cliente/login`.

Para consultar la lista completa, incluidos nombres y métodos HTTP:

```bash
php artisan route:list
```

## Modelo de datos

| Entidad | Relaciones y datos principales |
|---|---|
| **Role** | Un rol puede estar asignado a varios usuarios del personal. |
| **User** | Cuenta del personal; pertenece a un rol y puede tener citas asignadas. |
| **Client** | Cuenta de cliente; tiene mascotas y citas. |
| **Pet** | Pertenece a un cliente y puede aparecer en varias citas. Guarda raza, edad, peso, género, alergias, observaciones y una ruta opcional de foto. |
| **Service** | Servicio con nombre, tipo, precio y duración en minutos. |
| **Appointment** | Fecha, hora, estado y referencias a cliente, mascota y usuario del personal; se relaciona con uno o varios servicios mediante `appointment_service`. |

La relación entre cita y empleado permite un `user_id` nulo en la base de datos. Los formularios de reserva actuales solicitan un empleado. Las claves foráneas de mascotas y citas eliminan sus registros dependientes cuando se elimina el cliente correspondiente.

## Tecnologías y requisitos

- PHP **8.3 o superior**
- Composer
- Node.js y npm
- Laravel **13** (`laravel/framework ^13.8`)
- Blade, Vite, Tailwind CSS y Alpine.js
- SQLite de forma predeterminada; la configuración de Laravel también contempla MySQL, MariaDB, PostgreSQL y SQL Server

## Instalación local

Desde la raíz del proyecto, en PowerShell:

```powershell
composer install
npm install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

La configuración inicial usa SQLite y `database/database.sqlite`. Para usar otra base de datos, configura las variables `DB_*` en `.env` y crea previamente la base de datos. No publiques `.env` ni `APP_KEY`.

Para desarrollo con recarga de recursos, ejecuta `npm run dev` en otra terminal. También se puede iniciar el conjunto configurado por Composer:

```bash
composer run dev
```

Este comando ejecuta el servidor de Laravel, el listener de colas, los logs de desarrollo y Vite. El seeder crea los roles iniciales y un usuario administrador de desarrollo. Revisa `database/seeders/UserSeeder.php`: cambia o elimina las credenciales de ejemplo antes de desplegar la aplicación. `php artisan migrate:fresh --seed` reconstruye la base de datos y **borra sus datos**; úsalo solo en entornos desechables.

### Fotos de mascotas

Las fotos subidas por clientes se guardan en `storage/app/public/pets`. El enlace `public/storage` se crea con `php artisan storage:link`. El formulario de cliente admite imágenes de hasta aproximadamente 2 MB.

## Pruebas y compilación

```bash
php artisan test
npm run build
```

Las pruebas de características cubren autenticación, permisos por rol, gestión de mascotas, disponibilidad y reservas de clientes, perfil, dashboard y contenido del blog.

## Estructura del proyecto

```text
app/
  Http/Controllers/       Controladores públicos, del personal, clientes y autenticación
  Http/Middleware/        Middleware de roles
  Models/                 Modelos Eloquent y relaciones
  Policies/               Autorización de recursos
  Services/                Cálculo de disponibilidad de citas
database/
  migrations/             Esquema y cambios de base de datos
  seeders/                Roles y datos iniciales
resources/
  views/                  Plantillas Blade, separadas por área
  css/ js/                Recursos de frontend
routes/
  web.php                 Rutas web y del portal de clientes
  auth.php                Rutas de autenticación del personal
tests/
  Feature/ Unit/          Pruebas automatizadas
```

## Configuración operativa

Las variables de entorno se documentan en `.env.example`. Entre las opciones relevantes están la conexión de base de datos (`DB_*`), el almacenamiento (`FILESYSTEM_DISK`), sesiones, caché y colas. El correo local usa el driver `log`; para enviar correo real hay que configurar el mailer. La aplicación registra la ruta de salud `/up`.
