# Template admin roles 


## Stack Tecnológico

**Backend**
- PHP 8.2+ / Laravel 12
- MySQL 8.0+
- Inertia.js 2 (bridge servidor → cliente)
- Spatie Laravel Permission — control de roles y permisos
- Spatie Laravel ActivityLog — auditoría de acciones
- Laravel Sanctum — autenticación por tokens
- Laravel Fortify — scaffolding de autenticación
- Maatwebsite Excel — importación/exportación de archivos
- Firebase Cloud Messaging — notificaciones push

**Frontend**
- React 19 + TypeScript 5.7
- Vite 7 — build tool
- Tailwind CSS 4 + DaisyUI 5
- Radix UI — componentes accesibles
- Zustand — manejo de estado global
- React Hook Form + Zod — formularios y validación
- Recharts — visualización de datos
- Google Maps API — servicios de geolocalización

## Arquitectura

El proyecto sigue una **arquitectura modular** inspirada en DDD y arquitectura hexagonal:

```
modules/
├── Auth/        # Autenticación con soporte OTP
├── Users/       # Gestión de usuarios
├── Roles/       # Administración de roles
└── Shared/      # Utilidades compartidas
```

Cada módulo está organizado en tres capas: `Domain → Application → Infrastructure`.

Consulta el directorio [`STARTUP-GUIDE/`](STARTUP-GUIDE/) para documentación detallada de la arquitectura.

## Requisitos

- PHP 8.2+
- Composer
- Node.js 20+
- MySQL 8.0+

## Instalación

```bash
# 1. Clonar el repositorio
git clone <repo-url>
cd auto-service-orders

# 2. Instalar dependencias
composer install
npm install

# 3. Configurar entorno
cp .env.example .env
php artisan key:generate

# 4. Configurar la base de datos en .env y ejecutar migraciones
php artisan migrate --seed

# 5. Iniciar el servidor de desarrollo
composer dev
```

El comando `composer dev` levanta Laravel y Vite de forma simultánea.

## Scripts disponibles

| Comando | Descripción |
|---|---|
| `composer dev` | Inicia Laravel + Vite en modo desarrollo |
| `npm run build` | Compila assets para producción |
| `php artisan test` | Ejecuta la suite de pruebas |
| `php artisan migrate` | Ejecuta las migraciones de base de datos |
| `./vendor/bin/pint` | Formatea el código PHP |
| `npm run lint` | Analiza el código con ESLint |

## Documentación

| Recurso | Descripción |
|---|---|
| [`STARTUP-GUIDE/`](STARTUP-GUIDE/) | Guías completas para desarrolladores |
| [`docs/`](docs/) | Documentación técnica del sistema |
| [`STARTUP-GUIDE/2-QUICK-START.md`](STARTUP-GUIDE/2-QUICK-START.md) | Inicio rápido en 10 minutos |
| [`STARTUP-GUIDE/3-ARQUITECTURA-COMPLETA.md`](STARTUP-GUIDE/3-ARQUITECTURA-COMPLETA.md) | Arquitectura del sistema |
| [`STARTUP-GUIDE/10-ROLES-PERMISOS-SISTEMA.md`](STARTUP-GUIDE/10-ROLES-PERMISOS-SISTEMA.md) | Sistema de roles y permisos |

## Roles del sistema

| Rol | Descripción |
|---|---|
| Super Admin | Acceso total al sistema |
| Admin | Gestión general de la plataforma |
| Editor | Operaciones de contenido |
| User | Acceso básico |

## Variables de entorno clave

```env
APP_NAME=autoservicios
APP_TIMEZONE=America/Guayaquil
APP_LOCALE=es

DB_CONNECTION=mysql
DB_DATABASE=autoservicios

AWS_BUCKET=autoservicios-entregas

GOOGLE_MAPS_API_KEY=
FIREBASE_CREDENTIALS=
```

Consulta [`.env.example`](.env.example) para la lista completa de variables.
