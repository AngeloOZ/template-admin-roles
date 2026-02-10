# Módulo de Permisos - Documentación Completa v3.0

> **Última actualización**: 21/01/2026  
> **Arquitectura**: Hexagonal (Clean Architecture + DDD)  
> **Propósito**: Gestión de roles, permisos y módulos del sistema

---

## 📋 Tabla de Contenidos

1. [🎯 Guías Rápidas](#-guías-rápidas)
2. [Arquitectura General](#-arquitectura-general)
3. [Estructura del Módulo](#-estructura-del-módulo)
4. [Entidades del Dominio](#-entidades-del-dominio)
5. [Mappers](#-mappers)
6. [Repositorios](#-repositorios)
7. [Servicios de Aplicación](#-servicios-de-aplicación)
8. [Controladores HTTP](#-controladores-http)
9. [Custom Requests (Validaciones)](#-custom-requests-validaciones)
10. [Rutas](#-rutas)
11. [Integración Frontend](#-integración-frontend)
12. [Flujo Completo de Consulta](#-flujo-completo-de-consulta)
13. [Checklist para Nuevas Features](#-checklist-para-nuevas-features)
14. [Errores Comunes y Soluciones](#-errores-comunes-y-soluciones)

---

## 🎯 Guías Rápidas

### 📚 Documentación de Procesos

| Proceso | Documentación |
|---------|---------------|
| **Crear y Sincronizar Roles** | [ROLES-CRUD-GUIDE.md](./ROLES-CRUD-GUIDE.md) |
| **Sistema Completo de Roles** | [SISTEMA-ROLES-COMPLETO.md](./SISTEMA-ROLES-COMPLETO.md) |

---

## 🏗 Arquitectura General

Este módulo sigue la **Arquitectura Hexagonal** con tres capas principales:

```
Permissions/
├── Domain/              # Lógica de negocio pura (sin dependencias)
│   ├── Entities/        # Objetos de dominio
│   └── Contracts/       # Interfaces (Puertos)
├── Application/         # Casos de uso (Servicios)
│   └── Services/        # Single Action Services
└── Infrastructure/      # Implementaciones técnicas (Adaptadores)
    ├── Eloquent/        # ORM, Mappers, Modelos
    │   ├── Models/
    │   ├── Mappers/
    │   └── Repositories/
    └── Http/            # Controladores y Requests
        ├── Controllers/
        └── Requests/
```

### Principios Clave

- **Single Responsibility**: Cada clase tiene una única razón para cambiar
- **Dependency Inversion**: Las dependencias apuntan hacia abstracciones (interfaces)
- **Single Action**: Controladores y Servicios tienen un solo método público
- **Mappers**: Conversión bidireccional entre Models y Entities

---

## 📂 Estructura del Módulo

```
Permissions/
├── Application/
│   └── Services/
│       └── RolesGetService.php              # Servicio para obtener roles
├── Domain/
│   ├── Contracts/
│   │   └── Repositories/
│   │       ├── PermissionsRepository.php     # Interfaz del repositorio de permisos
│   │       └── RolesRepository.php           # Interfaz del repositorio de roles
│   └── Entities/
│       ├── ModuleEntity.php                  # Entidad de módulos del sistema
│       ├── PermissionsEntity.php             # Entidad de permisos
│       └── RolesEntity.php                   # Entidad de roles
├── Infrastructure/
│   ├── Eloquent/
│   │   ├── Mappers/
│   │   │   ├── ModuleMapper.php              # Convierte Module ↔ ModuleEntity
│   │   │   ├── PermissionsMapper.php         # Convierte Permission ↔ PermissionsEntity
│   │   │   └── RolesMapper.php               # Convierte Role ↔ RolesEntity
│   │   ├── Models/
│   │   │   ├── Module.php                    # Modelo Eloquent de módulos
│   │   │   ├── Permission.php                # Modelo Eloquent de permisos
│   │   │   └── Role.php                      # Modelo Eloquent de roles
│   │   └── Repositories/
│   │       ├── EloquentPermissionsRepository.php
│   │       └── EloquentRolesRepository.php   # Implementación del repositorio
│   └── Http/
│       ├── Controllers/
│       │   ├── PermissionsController.php
│       │   ├── PermissionsStoreController.php
│       │   └── roles/
│       │       └── RolesController.php       # Controlador Single Action
│       └── Requests/
│           ├── PermissionsStoreRequest.php   # Validaciones para crear permisos
│           └── RolesStoreRequest.php         # (Ejemplo para crear roles)
└── Routes/
    └── permissions.php                        # Rutas del módulo
```

---

## 🎯 Entidades del Dominio

Las entidades son **objetos de dominio puros** que representan conceptos de negocio. No tienen dependencias de frameworks.

### RolesEntity.php

**Ubicación**: `modules/Permissions/Domain/Entities/RolesEntity.php`

```php
<?php

namespace Modules\Permissions\Domain\Entities;

use Modules\Shared\Domain\Traits\ArrayConvertibleTrait;

class RolesEntity
{
    use ArrayConvertibleTrait;

    public function __construct(
        private ?int $id = null,
        private ?string $name = null,
        private ?string $guardName = null,
        private ?string $description = null,
        private ?string $type = null,
        private ?array $permissions = [],        // Array de PermissionsEntity convertidas
        private ?string $createdAt = null,       // Formato: 'd/m/Y H:i' (ej: 21/01/2026 14:30)
        private ?string $updatedAt = null,       // Formato: 'd/m/Y H:i'
        private ?string $deletedAt = null,       // Formato: 'd/m/Y H:i'
    ) {}

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function getGuardName(): ?string { return $this->guardName; }
    public function getDescription(): ?string { return $this->description; }
    public function getType(): ?string { return $this->type; }
    public function getPermissions(): ?array { return $this->permissions; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
    public function getUpdatedAt(): ?string { return $this->updatedAt; }
    public function getDeletedAt(): ?string { return $this->deletedAt; }

    // Setters
    public function setId(?int $id): void { $this->id = $id; }
    public function setName(?string $name): void { $this->name = $name; }
    public function setGuardName(?string $guardName): void { $this->guardName = $guardName; }
    public function setDescription(?string $description): void { $this->description = $description; }
    public function setType(?string $type): void { $this->type = $type; }
    public function setPermissions(?array $permissions): void { $this->permissions = $permissions; }
    public function setCreatedAt(?string $createdAt): void { $this->createdAt = $createdAt; }
    public function setUpdatedAt(?string $updatedAt): void { $this->updatedAt = $updatedAt; }
    public function setDeletedAt(?string $deletedAt): void { $this->deletedAt = $deletedAt; }
}
```

**Características Clave:**
- ✅ **ArrayConvertibleTrait**: Permite convertir la entidad a array con `toArray()`
- ✅ **Promoted Properties**: Constructor con propiedades declaradas directamente
- ✅ **Fechas Formateadas**: Las fechas están en formato español `dd/mm/yyyy HH:mm`
- ✅ **Relación con Permisos**: `$permissions` es un array de PermissionsEntity ya convertidas a arrays

---

### PermissionsEntity.php

**Ubicación**: `modules/Permissions/Domain/Entities/PermissionsEntity.php`

```php
<?php

namespace Modules\Permissions\Domain\Entities;

use Modules\Shared\Domain\Traits\ArrayConvertibleTrait;

class PermissionsEntity
{
    use ArrayConvertibleTrait;

    public function __construct(
        private ?int $id = null,
        private ?string $name = null,
        private ?string $guardName = null,
        private ?string $type = null,
        private ?string $description = null,
        private ?int $moduleId = null,           // FK al módulo
        private ?int $permissionId = null,       // FK al permiso padre (jerarquía)
        private ?array $attributes = null,       // JSON metadata
        private ?array $module = null,           // ModuleEntity convertida a array
        private ?string $createdAt = null,       // Formato: 'd/m/Y H:i'
        private ?string $updatedAt = null,       // Formato: 'd/m/Y H:i'
    ) {}

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function getGuardName(): ?string { return $this->guardName; }
    public function getType(): ?string { return $this->type; }
    public function getDescription(): ?string { return $this->description; }
    public function getModuleId(): ?int { return $this->moduleId; }
    public function getPermissionId(): ?int { return $this->permissionId; }
    public function getAttributes(): ?array { return $this->attributes; }
    public function getModule(): ?array { return $this->module; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
    public function getUpdatedAt(): ?string { return $this->updatedAt; }

    // Setters (omitidos por brevedad - igual patrón que RolesEntity)
}
```

**Características Clave:**
- ✅ **Jerarquía de Permisos**: `permissionId` permite permisos anidados
- ✅ **Relación con Módulo**: `module` contiene la información del módulo completo
- ✅ **Attributes JSON**: Campo flexible para metadata adicional

---

### ModuleEntity.php

**Ubicación**: `modules/Permissions/Domain/Entities/ModuleEntity.php`

```php
<?php

namespace Modules\Permissions\Domain\Entities;

use Modules\Shared\Domain\Traits\ArrayConvertibleTrait;

class ModuleEntity
{
    use ArrayConvertibleTrait;

    public function __construct(
        private ?int $id = null,
        private ?string $name = null,
        private ?string $slug = null,
        private ?string $description = null,
        private ?string $icon = null,
        private ?int $order = null,              // Orden de visualización
        private ?bool $status = null,            // Activo/Inactivo
        private ?string $createdAt = null,       // Formato: 'd/m/Y H:i'
        private ?string $updatedAt = null,       // Formato: 'd/m/Y H:i'
    ) {}

    // Getters y Setters (mismo patrón)
}
```

---

## 🔄 Mappers

Los **Mappers** son responsables de la conversión bidireccional entre **Eloquent Models** y **Domain Entities**.

### RolesMapper.php

**Ubicación**: `modules/Permissions/Infrastructure/Eloquent/Mappers/RolesMapper.php`

```php
<?php

namespace Modules\Permissions\Infrastructure\Eloquent\Mappers;

use Modules\Permissions\Domain\Entities\RolesEntity;
use Modules\Permissions\Infrastructure\Eloquent\Models\Role;
use Modules\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class RolesMapper extends ModelMapperAbstract
{
    /**
     * Convert a Role model to RolesEntity
     *
     * @param Role $model
     * @return RolesEntity
     */
    public static function toEntity($model): RolesEntity
    {
        // 1. Verificar si la relación fue cargada (eager loading)
        $permissions = null;
        if ($model->relationLoaded('permissions') && $model->permissions) {
            // 2. Usar PermissionsMapper para convertir la colección
            $permissions = PermissionsMapper::toEntities($model->permissions);
        }

        return new RolesEntity(
            id: $model->id,
            name: $model->name,
            guardName: $model->guard_name,
            description: $model->description,
            type: $model->type,
            permissions: $permissions,
            // 3. IMPORTANTE: Formatear fechas en español (dd/mm/yyyy HH:mm)
            createdAt: $model->created_at?->format('d/m/Y H:i'),
            updatedAt: $model->updated_at?->format('d/m/Y H:i'),
            deletedAt: $model->deleted_at?->format('d/m/Y H:i'),
        );
    }

    /**
     * Convert RolesEntity to array for database operations
     *
     * @param $entity - SIN TIPO (requerimiento del ModelMapperInterface)
     * @return array
     */
    public static function toFillableArray($entity): array
    {
        if (!$entity instanceof RolesEntity) {
            throw new \InvalidArgumentException('Expected RolesEntity object.');
        }

        // 4. Solo campos que van a la BD (sin relaciones ni timestamps)
        return array_filter([
            'name' => $entity->getName(),
            'guard_name' => $entity->getGuardName(),
            'description' => $entity->getDescription(),
            'type' => $entity->getType(),
        ], fn($value) => $value !== null);
    }
}
```

**Puntos Críticos:**

1. **`relationLoaded()`**: Verifica si la relación fue cargada con `with()` o `load()`
2. **`toEntities()`**: Método heredado que convierte colecciones
3. **Formateo de Fechas**: `format('d/m/Y H:i')` en lugar de `toISOString()`
4. **Parámetro sin tipo**: `toFillableArray($entity)` NO debe tener tipo por compatibilidad con `ModelMapperInterface`

---

### PermissionsMapper.php

**Ubicación**: `modules/Permissions/Infrastructure/Eloquent/Mappers/PermissionsMapper.php`

```php
<?php

namespace Modules\Permissions\Infrastructure\Eloquent\Mappers;

use Modules\Permissions\Domain\Entities\PermissionsEntity;
use Modules\Permissions\Infrastructure\Eloquent\Models\Permission;
use Modules\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class PermissionsMapper extends ModelMapperAbstract
{
    public static function toEntity($model): PermissionsEntity
    {
        // 1. Validar y decodificar JSON attributes si es string
        $attributes = $model->attributes;
        if (is_string($attributes)) {
            $attributes = json_decode($attributes, true);
        }

        // 2. Mapear module usando ModuleMapper si está cargado
        $module = null;
        if ($model->relationLoaded('module') && $model->module) {
            $module = ModuleMapper::toEntity($model->module)->toArray();
        }

        return new PermissionsEntity(
            id: $model->id,
            name: $model->name,
            guardName: $model->guard_name,
            type: $model->type,
            description: $model->description,
            moduleId: $model->module_id,
            permissionId: $model->permission_id,
            attributes: $attributes,
            module: $module,
            createdAt: $model->created_at?->format('d/m/Y H:i'),
            updatedAt: $model->updated_at?->format('d/m/Y H:i'),
        );
    }

    public static function toFillableArray($entity): array
    {
        return array_filter([
            'name' => $entity->getName(),
            'guard_name' => $entity->getGuardName(),
            'type' => $entity->getType(),
            'description' => $entity->getDescription(),
            'module_id' => $entity->getModuleId(),
            'permission_id' => $entity->getPermissionId(),
            'attributes' => $entity->getAttributes(),
        ], fn($value) => $value !== null);
    }
}
```

**Puntos Críticos:**

1. **Validación de JSON**: `is_string($attributes)` antes de decodificar
2. **Conversión anidada**: `ModuleMapper::toEntity()->toArray()` convierte el módulo a array
3. **Eager Loading**: Siempre verificar `relationLoaded()` antes de acceder a relaciones

---

### ModuleMapper.php

**Ubicación**: `modules/Permissions/Infrastructure/Eloquent/Mappers/ModuleMapper.php`

```php
<?php

namespace Modules\Permissions\Infrastructure\Eloquent\Mappers;

use Modules\Permissions\Domain\Entities\ModuleEntity;
use Modules\Permissions\Infrastructure\Eloquent\Models\Module;
use Modules\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class ModuleMapper extends ModelMapperAbstract
{
    public static function toEntity($model): ModuleEntity
    {
        return new ModuleEntity(
            id: $model->id,
            name: $model->name,
            slug: $model->slug,
            description: $model->description,
            icon: $model->icon,
            order: $model->order,
            status: $model->status,
            createdAt: $model->created_at?->format('d/m/Y H:i'),
            updatedAt: $model->updated_at?->format('d/m/Y H:i'),
        );
    }

    public static function toFillableArray($entity): array
    {
        return array_filter([
            'name' => $entity->getName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'icon' => $entity->getIcon(),
            'order' => $entity->getOrder(),
            'status' => $entity->getStatus(),
        ], fn($value) => $value !== null);
    }
}
```

---

## 🗄️ Repositorios

### RolesRepository (Interfaz)

**Ubicación**: `modules/Permissions/Domain/Contracts/Repositories/RolesRepository.php`

```php
<?php

namespace Modules\Permissions\Domain\Contracts\Repositories;

use Modules\Shared\Domain\Contracts\Repositories\RepositoryInterface;
use Modules\Shared\Infrastructure\Eloquent\Criteria\CriteriaInterface;

interface RolesRepository extends RepositoryInterface, CriteriaInterface
{
    /**
     * Get all roles excluding super_admin
     */
    public function getAllRoles(): array;

    /**
     * Get roles with permissions relationship loaded
     */
    public function getRolesWithPermissions(): array;
}
```

---

### EloquentRolesRepository (Implementación)

**Ubicación**: `modules/Permissions/Infrastructure/Eloquent/Repositories/EloquentRolesRepository.php`

```php
<?php

namespace Modules\Permissions\Infrastructure\Eloquent\Repositories;

use Modules\Permissions\Infrastructure\Eloquent\Models\Role;
use Modules\Permissions\Infrastructure\Eloquent\Mappers\RolesMapper;
use Modules\Permissions\Domain\Contracts\Repositories\RolesRepository;
use Modules\Shared\Infrastructure\Eloquent\Repositories\EloquentRepositoryAbstract;

class EloquentRolesRepository extends EloquentRepositoryAbstract implements RolesRepository
{
    public function entity()
    {
        return Role::class;
    }

    public function mapper()
    {
        return RolesMapper::class;
    }

    /**
     * Get all roles with permissions excluding super_admin
     *
     * @return array - Array de RolesEntity convertidas
     */
    public function getRolesWithPermissions(): array
    {
        $roles = $this->entity
            // 1. EAGER LOADING anidado (previene N+1 queries)
            ->with('permissions', 'permissions.module')
            // 2. Excluir Super Administrator
            ->where('name', '!=', 'Super Administrator')
            ->orderBy('name')
            ->get();

        // 3. Convertir colección de modelos a array de entidades
        return $this->mapper->toEntities($roles);
    }

    public function getAllRoles(): array
    {
        $roles = $this->entity
            ->where('name', '!=', 'Super Administrator')
            ->orderBy('name')
            ->get();

        return $this->mapper->toEntities($roles);
    }
}
```

**Puntos Críticos:**

1. **Eager Loading Anidado**: `->with('permissions', 'permissions.module')`
   - Carga permisos del rol
   - Carga módulos de cada permiso
   - **Previene N+1 queries**

2. **Exclusión de Super Admin**: Siempre excluir en consultas de usuario

3. **toEntities()**: Método heredado que itera y llama a `toEntity()` por cada modelo

---

## ⚙️ Servicios de Aplicación

Los servicios orquestan la lógica de negocio. Siguen el patrón **Single Action** con método `execute()`.

### RolesGetService.php

**Ubicación**: `modules/Permissions/Application/Services/RolesGetService.php`

```php
<?php

namespace Modules\Permissions\Application\Services;

use Modules\Permissions\Domain\Contracts\Repositories\RolesRepository;

class RolesGetService
{
    public function __construct(
        protected RolesRepository $repository
    ) {}

    /**
     * Get all roles excluding super_admin
     *
     * @return array - Array de arrays (entities convertidas con toArray())
     */
    public function execute(): array
    {
        // 1. Obtener entidades del repositorio
        $data = $this->repository->getRolesWithPermissions();

        // 2. Convertir cada entidad a array para Inertia
        return array_map(function ($role) {
            return $role->toArray();
        }, $data);
    }
}
```

**Características:**
- ✅ **Inyección de Dependencias**: Recibe la interfaz (no la implementación)
- ✅ **Single Action**: Un solo método público `execute()`
- ✅ **Conversión a Array**: Usa `toArray()` del `ArrayConvertibleTrait`

---

## 🎮 Controladores HTTP

Los controladores son el punto de entrada HTTP. Siguen el patrón **Single Action Controller** con método `__invoke()`.

### RolesController.php

**Ubicación**: `modules/Permissions/Infrastructure/Http/Controllers/roles/RolesController.php`

```php
<?php

namespace Modules\Permissions\Infrastructure\Http\Controllers\roles;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Modules\Permissions\Application\Services\RolesGetService;

class RolesController extends Controller
{
    public function __construct(
        protected RolesGetService $rolesGetService
    ) {}

    /**
     * Render roles index page with data
     *
     * @param Request $request
     * @return \Inertia\Response
     */
    public function __invoke(Request $request)
    {
        // 1. Ejecutar servicio
        $roles = $this->rolesGetService->execute();

        // 2. Retornar vista Inertia con datos
        return Inertia::render('roles/index', [
            'roles' => $roles,
        ]);
    }
}
```

**Características:**
- ✅ **Single Action**: Solo método `__invoke()`
- ✅ **Inyección de Servicio**: Recibe el servicio, no el repositorio directamente
- ✅ **Inertia Response**: Renderiza componente React con props

---

## ✅ Custom Requests (Validaciones)

Los **Custom Requests** son clases que extienden `FormRequest` y centralizan las reglas de validación.

### Ejemplo: PermissionsStoreRequest.php

**Ubicación**: `modules/Permissions/Infrastructure/Http/Requests/PermissionsStoreRequest.php`

```php
<?php

namespace Modules\Permissions\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PermissionsStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio',
            'name.max' => 'El nombre no puede tener más de 255 caracteres',
        ];
    }
}
```

---

### Ejemplo Avanzado: RolesStoreRequest.php (Basado en Auth/LoginRequest)

**Ubicación**: `modules/Permissions/Infrastructure/Http/Requests/RolesStoreRequest.php` (CREAR)

```php
<?php

namespace Modules\Permissions\Infrastructure\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class RolesStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Implementar lógica de autorización si es necesario
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'guard_name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'type' => ['required', 'string', 'in:system,operational,client,carrier'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del rol es obligatorio',
            'name.unique' => 'Ya existe un rol con ese nombre',
            'name.max' => 'El nombre no puede tener más de 255 caracteres',
            'type.required' => 'El tipo de rol es obligatorio',
            'type.in' => 'El tipo debe ser: system, operational, client o carrier',
            'permissions.array' => 'Los permisos deben ser un array',
            'permissions.*.integer' => 'Cada permiso debe ser un ID válido',
            'permissions.*.exists' => 'Uno o más permisos no existen',
        ];
    }

    /**
     * Handle a failed validation attempt (igual que LoginRequest)
     */
    protected function failedValidation(Validator $validator)
    {
        $errores = collect($validator->errors())
            ->undot()
            ->toArray();

        throw new HttpResponseException(response()
            ->json([
                'status' => 422,
                'message' => 'Hubo un error de validación',
                'errors' =>  $errores
            ], 422));
    }
}
```

**Características:**
- ✅ **Validación de Unicidad**: `unique:roles,name`
- ✅ **Enum Validation**: `in:system,operational,client,carrier`
- ✅ **Array de Permisos**: Valida que sean IDs existentes
- ✅ **Manejo de Errores**: JSON estructurado igual que Auth module

---

### Ejemplo: RolesUpdateRequest.php

```php
<?php

namespace Modules\Permissions\Infrastructure\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class RolesUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $roleId = $this->route('id'); // Asumiendo ruta como /roles/{id}

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')->ignore($roleId)
            ],
            'guard_name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'type' => ['required', 'string', 'in:system,operational,client,carrier'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del rol es obligatorio',
            'name.unique' => 'Ya existe otro rol con ese nombre',
            'type.required' => 'El tipo de rol es obligatorio',
            'type.in' => 'El tipo debe ser: system, operational, client o carrier',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errores = collect($validator->errors())
            ->undot()
            ->toArray();

        throw new HttpResponseException(response()
            ->json([
                'status' => 422,
                'message' => 'Hubo un error de validación',
                'errors' =>  $errores
            ], 422));
    }
}
```

**Diferencia Clave:**
- ✅ **Unique Ignore**: `Rule::unique('roles', 'name')->ignore($roleId)` - Permite actualizar sin conflicto con el mismo nombre

---

## 🛣️ Rutas

**Ubicación**: `modules/Permissions/Routes/permissions.php`

```php
<?php

use Illuminate\Support\Facades\Route;
use Modules\Permissions\Infrastructure\Http\Controllers\roles\RolesController;

Route::middleware(['web', 'auth'])->group(function () {
    // Roles
    Route::get('/roles', RolesController::class)->name('roles.index');
    
    // Ejemplos de rutas adicionales (a implementar):
    // Route::post('/roles', RolesStoreController::class)->name('roles.store');
    // Route::put('/roles/{id}', RolesUpdateController::class)->name('roles.update');
    // Route::delete('/roles/{id}', RolesDeleteController::class)->name('roles.destroy');
});
```

---

## 🎨 Integración Frontend

### TypeScript Types

**Ubicación**: `resources/js/features/roles/types/index.ts`

```typescript
export interface Module {
  id: number;
  name: string;
  slug: string;
  description: string | null;
  icon: string | null;
  order: number;
  status: boolean;
  createdAt: string;  // Formato: "21/01/2026 14:30"
  updatedAt: string;
}

export interface Permission {
  id: number;
  name: string;
  guardName: string;
  type: string;
  description: string | null;
  moduleId: number | null;
  permissionId: number | null;
  attributes: Record<string, any> | null;
  module: Module | null;
  createdAt: string;
  updatedAt: string;
}

export interface Role {
  id: number;
  name: string;
  guardName: string;
  description: string | null;
  type: string;
  permissions: Permission[];
  createdAt: string;
  updatedAt: string;
  deletedAt: string | null;
}

export interface RolesPageProps {
  roles: Role[];
}
```

### Uso en Componente React

```tsx
import { RolesPageProps } from '@/features/roles/types';

export default function RolesIndex({ roles }: RolesPageProps) {
  return (
    <div>
      {roles.map((role) => (
        <div key={role.id}>
          <h2>{role.name}</h2>
          <p>{role.description}</p>
          <p>Creado: {role.createdAt}</p> {/* Ya formateado: 21/01/2026 14:30 */}
          
          <h3>Permisos:</h3>
          <ul>
            {role.permissions?.map((permission) => (
              <li key={permission.id}>
                {permission.name}
                {permission.module && ` (${permission.module.name})`}
              </li>
            ))}
          </ul>
        </div>
      ))}
    </div>
  );
}
```

---

## 🔄 Flujo Completo de Consulta (GET Roles)

```
1. Usuario visita /roles
   ↓
2. Laravel Router → permissions.php
   ↓
3. RolesController::__invoke()
   │
   ├─→ Inyecta RolesGetService
   │
   └─→ $roles = $rolesGetService->execute()
       ↓
4. RolesGetService::execute()
   │
   ├─→ Inyecta RolesRepository (interface)
   │
   └─→ $data = $repository->getRolesWithPermissions()
       ↓
5. EloquentRolesRepository::getRolesWithPermissions()
   │
   ├─→ Query: Role::with('permissions', 'permissions.module')
   │           ->where('name', '!=', 'Super Administrator')
   │           ->get()
   │
   └─→ $this->mapper->toEntities($roles)
       ↓
6. RolesMapper::toEntities() [método heredado]
   │
   └─→ Itera colección y llama toEntity() por cada Role
       ↓
7. RolesMapper::toEntity($model)
   │
   ├─→ Verifica relationLoaded('permissions')
   │
   ├─→ Si hay permisos: PermissionsMapper::toEntities($model->permissions)
   │   │
   │   └─→ PermissionsMapper::toEntity($permissionModel)
   │       │
   │       ├─→ Decodifica JSON attributes
   │       │
   │       ├─→ Verifica relationLoaded('module')
   │       │
   │       └─→ Si hay módulo: ModuleMapper::toEntity($model->module)->toArray()
   │
   ├─→ Formatea fechas: ->format('d/m/Y H:i')
   │
   └─→ Retorna RolesEntity con permissions como array
       ↓
8. RolesGetService::execute()
   │
   └─→ array_map(fn($role) => $role->toArray(), $data)
       │
       └─→ ArrayConvertibleTrait::toArray() - Convierte entities a arrays
       ↓
9. RolesController::__invoke()
   │
   └─→ Inertia::render('roles/index', ['roles' => $roles])
       ↓
10. Frontend React recibe props tipadas (RolesPageProps)
    │
    └─→ Renderiza tabla/lista con datos formateados
```

---

## 📝 Checklist para Nuevas Features

### Para implementar CREATE de Roles

- [ ] **1. Custom Request**
  ```bash
  # Crear archivo
  modules/Permissions/Infrastructure/Http/Requests/RolesStoreRequest.php
  ```
  - [ ] Extender `FormRequest`
  - [ ] Implementar `rules()` con validaciones
  - [ ] Implementar `messages()` personalizados
  - [ ] Implementar `failedValidation()` para JSON response

- [ ] **2. Servicio de Aplicación**
  ```bash
  # Crear archivo
  modules/Permissions/Application/Services/RolesStoreService.php
  ```
  - [ ] Constructor con `RolesRepository`
  - [ ] Método `execute(RolesStoreRequest $request): array`
  - [ ] Convertir request data a RolesEntity
  - [ ] Llamar `$repository->create($entity)`
  - [ ] Asignar permisos si existen (`syncPermissions()`)
  - [ ] Retornar entidad creada como array

- [ ] **3. Repositorio**
  - [ ] Agregar método `create()` en interfaz `RolesRepository`
  - [ ] Implementar en `EloquentRolesRepository`
  - [ ] Usar `$this->mapper->toFillableArray($entity)` para datos
  - [ ] Retornar entidad creada convertida

- [ ] **4. Controlador**
  ```bash
  # Crear archivo
  modules/Permissions/Infrastructure/Http/Controllers/roles/RolesStoreController.php
  ```
  - [ ] Inyectar `RolesStoreService`
  - [ ] Método `__invoke(RolesStoreRequest $request)`
  - [ ] Ejecutar servicio
  - [ ] Retornar JSON response o redirect

- [ ] **5. Ruta**
  ```php
  Route::post('/roles', RolesStoreController::class)->name('roles.store');
  ```

- [ ] **6. Frontend**
  - [ ] Crear formulario con validación
  - [ ] Implementar submit con Inertia/Axios
  - [ ] Manejar errores de validación
  - [ ] Actualizar lista tras crear

---

### Para implementar UPDATE de Roles

- [ ] **1. Custom Request** → `RolesUpdateRequest.php`
  - [ ] `Rule::unique('roles', 'name')->ignore($roleId)`

- [ ] **2. Servicio** → `RolesUpdateService.php`
  - [ ] Buscar rol por ID
  - [ ] Actualizar propiedades
  - [ ] Sincronizar permisos
  - [ ] Retornar actualizado

- [ ] **3. Repositorio**
  - [ ] `update(int $id, RolesEntity $entity): RolesEntity`

- [ ] **4. Controlador** → `RolesUpdateController.php`

- [ ] **5. Ruta**
  ```php
  Route::put('/roles/{id}', RolesUpdateController::class)->name('roles.update');
  ```

---

### Para implementar DELETE de Roles

- [ ] **1. Servicio** → `RolesDeleteService.php`
  - [ ] Verificar que no haya usuarios con el rol
  - [ ] Soft delete o hard delete

- [ ] **2. Repositorio**
  - [ ] `delete(int $id): bool`

- [ ] **3. Controlador** → `RolesDeleteController.php`

- [ ] **4. Ruta**
  ```php
  Route::delete('/roles/{id}', RolesDeleteController::class)->name('roles.destroy');
  ```

---

## ⚠️ Errores Comunes y Soluciones

### Error 1: "Call to a member function toArray() on null"

**Causa**: No se cargó la relación con eager loading

**Solución**:
```php
// ❌ INCORRECTO
$roles = Role::all();
// $role->permissions será null

// ✅ CORRECTO
$roles = Role::with('permissions')->get();
```

---

### Error 2: "Type error: Argument #1 must be of type RolesEntity"

**Causa**: `toFillableArray($entity)` tiene tipo en el parámetro

**Solución**:
```php
// ❌ INCORRECTO
public static function toFillableArray(RolesEntity $entity): array

// ✅ CORRECTO
public static function toFillableArray($entity): array
{
    if (!$entity instanceof RolesEntity) {
        throw new \InvalidArgumentException('Expected RolesEntity object.');
    }
    // ...
}
```

---

### Error 3: "Trying to access array offset on value of type string" (JSON attributes)

**Causa**: Campo JSON viene como string sin decodificar

**Solución**:
```php
// ✅ En PermissionsMapper::toEntity()
$attributes = $model->attributes;
if (is_string($attributes)) {
    $attributes = json_decode($attributes, true);
}
```

---

### Error 4: "N+1 Query Problem"

**Causa**: No usar eager loading para relaciones anidadas

**Solución**:
```php
// ❌ INCORRECTO (genera N+1 queries)
$roles = Role::with('permissions')->get();
// Luego en mapper: $permission->module (hace query por cada permiso)

// ✅ CORRECTO (1 query total)
$roles = Role::with('permissions', 'permissions.module')->get();
```

---

### Error 5: Fechas en formato ISO en lugar de dd/mm/yyyy

**Causa**: Usar `toISOString()` en lugar de `format()`

**Solución**:
```php
// ❌ INCORRECTO
createdAt: $model->created_at?->toISOString()
// Resultado: "2026-01-21T14:30:00.000000Z"

// ✅ CORRECTO
createdAt: $model->created_at?->format('d/m/Y H:i')
// Resultado: "21/01/2026 14:30"
```

---

### Error 6: "Super Administrator aparece en listado"

**Causa**: No filtrar en el query

**Solución**:
```php
// ✅ Siempre agregar en repositorio
->where('name', '!=', 'Super Administrator')
```

---

## 🎓 Conceptos Avanzados

### ArrayConvertibleTrait

Este trait en `modules/Shared/Domain/Traits/ArrayConvertibleTrait.php` permite:

```php
$entity->toArray(); // Convierte todas las propiedades a array
```

Internamente usa **Reflection** para acceder a propiedades privadas y convertirlas.

---

### ToEntitiesTrait

Ubicado en `modules/Shared/Infrastructure/Eloquent/Mappers/ToEntitiesTrait.php`:

```php
public static function toEntities($collection): array
{
    return $collection->map(function ($model) {
        return static::toEntity($model)->toArray();
    })->toArray();
}
```

**Flujo:**
1. Itera colección de modelos
2. Llama `toEntity()` por cada uno → RolesEntity
3. Llama `->toArray()` → Array PHP
4. Retorna array de arrays

---

### Inyección de Dependencias

Laravel resuelve automáticamente las dependencias:

```php
// En RolesController
public function __construct(
    protected RolesGetService $rolesGetService // ← Resuelto automáticamente
) {}

// En RolesGetService
public function __construct(
    protected RolesRepository $repository // ← Resuelto automáticamente
) {}
```

**Binding** (si es necesario) en `app/Providers/AppServiceProvider.php`:

```php
$this->app->bind(
    \Modules\Permissions\Domain\Contracts\Repositories\RolesRepository::class,
    \Modules\Permissions\Infrastructure\Eloquent\Repositories\EloquentRolesRepository::class
);
```

---

## 📚 Referencias

- **Arquitectura Hexagonal**: https://netflixtechblog.com/ready-for-changes-with-hexagonal-architecture-b315ec967749
- **DDD Entities**: https://martinfowler.com/bliki/EvansClassification.html
- **Laravel Form Requests**: https://laravel.com/docs/validation#form-request-validation
- **Inertia.js**: https://inertiajs.com/
- **Spatie Laravel Permission**: https://spatie.be/docs/laravel-permission

---

## 🔄 Historial de Versiones

### v3.0.0 (21/01/2026) - **VERSIÓN ACTUAL**
- ✅ Documentación completa actualizada para agentes IA
- ✅ Agregados ejemplos de Custom Requests basados en Auth module
- ✅ Incluido flujo completo con eager loading anidado
- ✅ Documentadas conversiones de fechas (formato español)
- ✅ Agregados ejemplos de RolesStoreRequest y RolesUpdateRequest
- ✅ Sección de errores comunes expandida
- ✅ Checklist para CRUD completo

### v2.0.0 (Anterior)
- Agregada integración de ModuleEntity
- Documentación de PermissionsMapper con JSON validation

### v1.0.0 (Inicial)
- Estructura básica del módulo
- RolesEntity, RolesMapper, RolesRepository

---

## 🤖 Notas para Agentes IA

Al ayudar a implementar features en este módulo:

1. **SIEMPRE seguir el flujo**: Entity → Mapper → Repository → Service → Controller → Request
2. **NUNCA omitir validaciones**: Usar Custom Requests para TODA validación de entrada
3. **SIEMPRE usar eager loading**: Prevenir N+1 queries
4. **FECHAS siempre formateadas**: `format('d/m/Y H:i')` en todos los mappers
5. **Excluir Super Administrator**: En todas las consultas de roles
6. **Parámetro sin tipo**: `toFillableArray($entity)` sin tipo declarado
7. **Verificar relaciones**: `relationLoaded()` antes de acceder
8. **JSON validation**: Decodificar strings JSON en mappers
9. **Single Action**: Controladores y Servicios con un solo método público
10. **Type-safe Frontend**: Crear interfaces TypeScript matching entities

---

**Fin de la documentación v3.0.0** 🎉
