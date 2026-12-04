# Inventario ACIEL — Laravel

Migración del sistema de inventario de ACIEL desde Node.js/Express + SQL Server a
**Laravel 13 + PHP 8.3 + MySQL**, conservando las URLs y la identidad visual del sistema
original.

## Características

- **Sin JavaScript en el navegador**: no se usa Vite, npm, Bootstrap JS, Chart.js,
  Livewire, Alpine ni Inertia.
- Frontend con **Blade + Bootstrap 5 (solo CSS)** y el tema ACIEL.
- Gráficas del dashboard generadas con CSS (`conic-gradient` y barras), sin librerías.
- Navegación y confirmaciones con `<details>` nativo de HTML.
- Autenticación contra **Active Directory / LDAP** mediante la extensión `ldap` de PHP.
- Acceso local de desarrollo opcional (`admin`, `operador`, `consulta`).
- Reportes en **Excel (`phpoffice/phpspreadsheet`)** y **PDF (`barryvdh/laravel-dompdf`)**.
- Tablas, columnas y modelos en español.
- Borrado lógico mediante la columna `activo`.

## Requisitos

- PHP 8.3 o superior con extensiones: `ldap`, `gd`, `intl`, `pdo_sqlite`, `pdo_mysql`,
  `zip`, `mbstring`, `openssl`.
- Composer 2.
- MySQL 8 (producción) o SQLite (desarrollo).

## Puesta en marcha

1. Crear la base de datos y el usuario en MySQL 8:

```sql
CREATE DATABASE sistema_inventarios
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER 'inventario'@'localhost' IDENTIFIED BY 'Inventario2026!';
GRANT ALL ON sistema_inventarios.* TO 'inventario'@'localhost';
FLUSH PRIVILEGES;
```

2. Configurar `.env` (ver `.env.example`) y ejecutar:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Abrir <http://127.0.0.1:8000>.

> Para desarrollo sin MySQL, cambie `DB_CONNECTION=sqlite` en `.env`, cree el archivo
> `database/database.sqlite` y ejecute de nuevo `php artisan migrate:fresh --seed`.

### Usuarios locales de desarrollo

| Usuario    | Contraseña | Perfil        |
|------------|------------|---------------|
| `admin`    | `admin123` | Administrador |
| `operador` | `admin123` | Operador      |
| `consulta` | `admin123` | Consulta      |

El acceso local solo está habilitado con `APP_ENV=local` y `AUTH_LOCAL_LOGIN=true`.
En producción se debe desactivar y configurar LDAP.

### Pruebas automatizadas

```bash
php artisan test
```

La suite `tests/Feature/InventarioTest.php` cubre autenticación, permisos por perfil,
catálogos, asignación/devolución, mantenimientos, reportes y la ausencia de JavaScript.

## Notas de MySQL

- Codificación `utf8mb4` / `utf8mb4_unicode_ci` para acentos y caracteres especiales.
- El esquema se recrea con `php artisan migrate:fresh --seed`.
- Tablas de infraestructura Laravel también en español: `sesiones`, `migraciones`,
  `trabajos`, `lotes_trabajos`, `trabajos_fallidos`.

## Configuración LDAP

Variables en `.env`:

```dotenv
LDAP_ENABLED=true
AUTH_LOCAL_LOGIN=false
LDAP_HOST=ldap.aciel.local
LDAP_PORT=389
LDAP_ENCRYPTION=
LDAP_BASE_DN="DC=aciel,DC=local"
LDAP_USERNAME="svc_inventario@aciel.local"
LDAP_PASSWORD="..."
LDAP_ACCOUNT_SUFFIX="@aciel.local"
LDAP_GROUP_ADMIN="INVENTARIO_ADMIN"
LDAP_GROUP_OPERADOR="INVENTARIO_OPERADOR"
LDAP_GROUP_CONSULTA="INVENTARIO_CONSULTA"
LDAP_DEFAULT_PERFIL=3
```

Perfiles: `1 = Administrador`, `2 = Operador`, `3 = Consulta`.

## Rutas principales

| Ruta | Descripción |
|------|-------------|
| `/login`, `/logout` | Autenticación |
| `/dashboard` | Indicadores y gráficas |
| `/areas`, `/cargos`, `/sedes`, `/proyectos`, `/tecnicos` | Catálogos organizacionales |
| `/catalogos/tipo_activo` | Tipos de activo (URL original conservada) |
| `/empleados` | Empleados |
| `/activos` | Inventario de activos y fotografías |
| `/asignaciones` | Asignaciones, devoluciones y actas |
| `/mantenimientos` | Mantenimientos preventivos/correctivos |
| `/usuarios` | Administración de perfiles (solo Administrador) |
| `/auditoria` | Bitácora de acciones (solo Administrador) |
| `/reportes` | Reportes Excel/PDF |

## Estructura

- `app/Http/Controllers` — lógica de los módulos.
- `app/Models` — modelos Eloquent.
- `app/Enums` — estados, tipos y perfiles.
- `app/Services` — LDAP y auditoría.
- `database/migrations` — esquema completo en español.
- `database/seeders` — catálogos y datos demo.
- `resources/views` — vistas Blade.
- `public/css` — tema ACIEL y componentes sin JavaScript.
- `public/vendor/bootstrap` — Bootstrap 5 solo CSS (local, sin CDN obligatorio).

## Pendientes

- Pruebas automatizadas (Pest) de los flujos principales.
- API/Sanctum si se requiere integración externa.
- Despliegue con nginx + PHP-FPM y HTTPS.
