# OT-AssetGuard
[![CI Tests](https://github.com/Erikgmzc/ot-assetguard/actions/workflows/tests.yml/badge.svg)](https://github.com/Erikgmzc/ot-assetguard/actions/workflows/tests.yml)

OT-AssetGuard es una aplicación web para gestionar el inventario de activos industriales y las incidencias asociadas a entornos OT (Operational Technology).

Permite consultar PLC, switches, firewalls, HMI y servidores; registrar incidencias; controlar cambios mediante registros de auditoría y separar permisos entre administradores y técnicos.

## Tabla de contenidos

- [Características](#características)
- [Tecnologías](#tecnologías)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Usuarios de prueba](#usuarios-de-prueba)
- [Ejecución de pruebas](#ejecución-de-pruebas)
- [Capturas](#capturas)
- [Seguridad](#seguridad)
- [Estructura principal](#estructura-principal)

## Características

- Inventario de activos industriales.
- Gestión de estados: operativo, mantenimiento, crítico y baja.
- Registro y actualización de incidencias.
- Clasificación de incidencias por severidad.
- Control de acceso por roles:
  - `admin`: administración de activos y consulta de auditoría.
  - `tecnico`: consulta de activos y gestión de incidencias.
- Registro automático de acciones relevantes en logs de auditoría.
- Exportación del inventario a CSV con UTF-8.
- Interfaz disponible en español e inglés.
- Búsqueda y filtrado de activos desde el navegador.
- Cabeceras HTTP destinadas a mejorar la seguridad de la aplicación.

## Tecnologías

| Componente | Tecnología |
| --- | --- |
| Backend | PHP 8.3+ y Laravel 13 |
| Base de datos | SQLite |
| Frontend | Blade, Tailwind CSS y JavaScript |
| Autenticación | Laravel Breeze |
| Pruebas | PHPUnit |
| Gestión de paquetes | Composer y npm |

## Requisitos

Instala previamente:

- PHP 8.3 o superior.
- Composer.
- Node.js y npm.
- Extensiones PHP habituales de Laravel, entre ellas:
  - `pdo_sqlite`
  - `mbstring`
  - `openssl`
  - `fileinfo`

Comprueba las versiones disponibles:

```bash
php --version
composer --version
node --version
npm --version
```

## Instalación

Desde una terminal, situado en la carpeta del proyecto:

### 1. Instalar las dependencias

```bash
composer install
npm install
```

### 2. Crear el archivo de entorno

En Linux o macOS:

```bash
cp .env.example .env
```

En Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 3. Configurar la aplicación

```bash
php artisan key:generate
```

El proyecto utiliza SQLite. Asegúrate de que existe el archivo:

```text
database/database.sqlite
```

Si no existe, créalo antes de ejecutar las migraciones.

En Windows PowerShell:

```powershell
New-Item database/database.sqlite -ItemType File -Force
```

En Linux o macOS:

```bash
touch database/database.sqlite
```

### 4. Ejecutar las migraciones y cargar datos

```bash
php artisan migrate --seed
```

### 5. Compilar los recursos frontend

Para generar los archivos finales:

```bash
npm run build
```

Para desarrollo, con recarga automática:

```bash
npm run dev
```

### 6. Iniciar el servidor

En otra terminal:

```bash
php artisan serve
```

Abre en el navegador:

```text
http://127.0.0.1:8000
```

## Usuarios de prueba

Las credenciales siguientes se crean al ejecutar `php artisan migrate --seed`.

| Rol | Nombre | Correo electrónico | Contraseña |
| --- | --- | --- | --- |
| Administrador | Administrador OT | `admin@otguard.local` | `password123` |
| Técnico | Técnico de Planta | `tecnico@otguard.local` | `password123` |

## Ejecución de pruebas

Ejecuta toda la suite:

```bash
php artisan test
```

Ejecuta únicamente las pruebas de seguridad y control de roles:

```bash
php artisan test --filter=SecurityAndRbacTest
```

Las pruebas cubren, entre otros aspectos:

- Presencia de cabeceras de seguridad.
- Prohibición de rutas administrativas para usuarios con rol `tecnico`.
- Validación de direcciones IPv4.
- Impedimento de direcciones IP duplicadas.
- Registro de acciones de auditoría.
- Exportación correcta del inventario CSV.

## Capturas

### Dashboard

![Dashboard](docs/screenshots/dashboard.png)

### Inventario de activos

![Inventario de activos](docs/screenshots/assets.png)

### Logs de auditoría

![Logs de auditoría](docs/screenshots/audit-logs.png)

## Seguridad

La aplicación incorpora las siguientes medidas:

- Autenticación mediante Laravel Breeze.
- Control de acceso basado en roles (RBAC).
- Middleware propio para restringir rutas administrativas.
- Validación de datos en el servidor.
- Validación de direcciones IPv4.
- Protección frente a asignación masiva mediante atributos `fillable`.
- Uso de Eloquent ORM para consultas a la base de datos.
- Protección CSRF incluida en las peticiones del framework.
- Registro de auditoría de acciones críticas.
- Cabeceras de seguridad HTTP, como `X-Frame-Options`, `X-Content-Type-Options` y `Referrer-Policy`.

## Estructura principal

```text
app/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   └── Requests/
└── Models/

database/
├── migrations/
├── seeders/
└── database.sqlite

resources/
├── css/
├── js/
└── views/

routes/
└── web.php

tests/
└── Feature/

docs/
└── screenshots/
```
