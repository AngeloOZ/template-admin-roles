# 🔑 Sistema de Roles - Proceso Completo Creado

## ✅ Resumen de Generación

Se ha creado un **sistema completo de CRUD para roles** con **sincronización inteligente de permisos** siguiendo la arquitectura hexagonal del proyecto.

### Archivos Generados (9 archivos)

```
📦 Permissions Module
├── 📂 Application/Services/
│   ├── RolesStoreService.php          ✨ Crear rol
│   └── RolesUpdateService.php         ✨ Sincronizar permisos
│
├── 📂 Infrastructure/Http/
│   ├── Controllers/roles/
│   │   ├── RolesStoreController.php   ✨ POST /api/roles
│   │   └── RolesUpdateController.php  ✨ PUT /api/roles/{id}/permissions
│   │
│   └── Requests/
│       ├── RolesStoreRequest.php      ✨ Validación para crear
│       └── RolesUpdateRequest.php     ✨ Validación para sincronizar
│
├── 📂 Infrastructure/Eloquent/Repositories/
│   └── EloquentRolesRepository.php    ✨ Método save() + syncPermissions()
│
├── 📂 Domain/Contracts/Repositories/
│   └── RolesRepository.php            ✨ Métodos save() + syncPermissions()
│
├── 📂 Routes/Api/
│   └── permissions.php                ✨ Rutas del módulo actualizadas
│
└── ROLES-CRUD-GUIDE.md               ✨ Documentación completa
```

---

## 🚀 Endpoints Disponibles

### 1️⃣ Crear Rol
```bash
POST /api/roles
Content-Type: application/json

{
  "name": "Editor",
  "description": "Rol para editores",
  "guard_name": "api",
  "type": "custom"
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Rol creado correctamente",
  "data": {
    "id": 5,
    "name": "Editor",
    "description": "Rol para editores",
    "guard_name": "api",
    "type": "custom",
    "created_at": "21/01/2026 10:30"
  }
}
```

---

### 2️⃣ Sincronizar Permisos
```bash
PUT /api/roles/{id}/permissions
Content-Type: application/json

{
  "permission_ids": [1, 3, 5, 7, 9]
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Permisos sincronizados correctamente",
  "data": {
    "id": 5,
    "name": "Editor",
    "permissions": [
      { "id": 1, "name": "view_posts" },
      { "id": 3, "name": "edit_posts" },
      { "id": 5, "name": "delete_posts" },
      { "id": 7, "name": "view_users" },
      { "id": 9, "name": "edit_users" }
    ]
  }
}
```

---

## 🔄 Cómo Funciona la Sincronización

El sistema usa el método **`sync()`** de Spatie/Permission que:

✅ **Agrega** permisos nuevos  
✅ **Elimina** los que no están en el array  
✅ **Mantiene** los que ya existen

### Ejemplo:

**Estado Inicial:**
```
Rol "Editor" tiene permisos: [1, 3, 5]
```

**Se Envía:**
```json
{
  "permission_ids": [1, 5, 7, 9]
}
```

**Resultado Final:**
```
- ID 1: SE MANTIENE ✓ (estaba, sigue estando)
- ID 3: SE ELIMINA  ✗ (estaba, no en el nuevo array)
- ID 5: SE MANTIENE ✓ (estaba, sigue estando)
- ID 7: SE AGREGA   ✓ (nuevo)
- ID 9: SE AGREGA   ✓ (nuevo)

Permisos finales: [1, 5, 7, 9]
```

---

## 📋 Validaciones Aplicadas

### RolesStoreRequest (Crear Rol)
```php
'name'        => 'required|string|max:255|unique:roles,name'
'description' => 'nullable|string|max:1000'
'guard_name'  => 'required|string|in:web,api'
'type'        => 'required|string|in:system,custom'
```

### RolesUpdateRequest (Sincronizar Permisos)
```php
'permission_ids'   => 'required|array|min:1'
'permission_ids.*' => 'required|integer|exists:permissions,id'
```

---

## 🏗️ Arquitectura Aplicada

```
┌─────────────────────────────────────────────────┐
│                   PRESENTATION LAYER             │
│  ┌─────────────────────────────────────────┐   │
│  │     RolesStoreController (POST)         │   │
│  │  RolesUpdateController (PUT /:id/perms) │   │
│  └─────────────────────────────────────────┘   │
└────────────────┬────────────────────────────────┘
                 │
┌────────────────┴────────────────────────────────┐
│              APPLICATION LAYER                   │
│  ┌─────────────────────────────────────────┐   │
│  │    RolesStoreService (execute)          │   │
│  │  RolesUpdateService (execute)           │   │
│  └─────────────────────────────────────────┘   │
└────────────────┬────────────────────────────────┘
                 │
┌────────────────┴────────────────────────────────┐
│              DOMAIN LAYER                        │
│  ┌─────────────────────────────────────────┐   │
│  │    RolesRepository (Interface)          │   │
│  │    RolesEntity                          │   │
│  └─────────────────────────────────────────┘   │
└────────────────┬────────────────────────────────┘
                 │
┌────────────────┴────────────────────────────────┐
│            INFRASTRUCTURE LAYER                  │
│  ┌─────────────────────────────────────────┐   │
│  │  EloquentRolesRepository (implementa)   │   │
│  │  RolesMapper                            │   │
│  │  Role Model (Eloquent)                  │   │
│  │  RolesStoreRequest (validación)         │   │
│  │  RolesUpdateRequest (validación)        │   │
│  └─────────────────────────────────────────┘   │
└─────────────────────────────────────────────────┘
```

---

## 📚 Métodos Principales

### RolesStoreService
```php
public function execute(RolesEntity $entity): array
// Crea un rol y retorna su representación en array
```

### RolesUpdateService
```php
public function execute(int $roleId, array $permissionIds): array
// Sincroniza permisos del rol y retorna rol actualizado
```

### EloquentRolesRepository
```php
public function save($entity)
// Guarda una RolesEntity en BD

public function syncPermissions(int $roleId, array $permissionIds)
// Sincroniza permisos inteligentemente
```

---

## 🔒 Roles Protegidos

Los siguientes roles **NO pueden ser editados ni eliminados**:
- ❌ `Super Administrator`
- ❌ `Administrator`

Intenta sincronizar permisos de estos roles resultará en un error.

---

## 📦 Próximos Pasos (Si lo Requieres)

- [ ] Crear controlador para **obtener roles** (GET /api/roles)
- [ ] Crear controlador para **obtener un rol** (GET /api/roles/{id})
- [ ] Crear controlador para **actualizar rol** (PUT /api/roles/{id})
- [ ] Crear controlador para **eliminar rol** (DELETE /api/roles/{id})
- [ ] Agregar tests unitarios y de integración

---

## 🧪 Cómo Probar

### 1. Crear un rol
```bash
curl -X POST http://localhost:9100/api/roles \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Moderator",
    "description": "Rol para moderadores",
    "guard_name": "api",
    "type": "custom"
  }'
```

### 2. Sincronizar permisos (reemplaza {id} con el ID del rol)
```bash
curl -X PUT http://localhost:9100/api/roles/{id}/permissions \
  -H "Content-Type: application/json" \
  -d '{
    "permission_ids": [1, 2, 3, 4, 5]
  }'
```

---

## 📖 Documentación Completa

Ver [ROLES-CRUD-GUIDE.md](./ROLES-CRUD-GUIDE.md) para:
- ✅ Ejemplos detallados de request/response
- ✅ Casos de uso prácticos
- ✅ Explicación del flujo de sincronización
- ✅ Validaciones aplicadas
- ✅ Arquitectura en detalle

---

## ✨ Características Implementadas

✅ **Single Action Pattern** - Métodos `execute()` en Services y `__invoke()` en Controllers  
✅ **Custom Requests** - Validaciones específicas para cada operación  
✅ **Sincronización Inteligente** - Agrega, elimina y mantiene permisos  
✅ **Mapper Pattern** - Conversión Entity ↔ Model  
✅ **Eager Loading** - Carga optimizada de relaciones  
✅ **Error Handling** - Validaciones y excepciones claras  
✅ **Formato de Fechas** - 'd/m/Y H:i' (estándar del proyecto)  
✅ **Documentación** - Guía completa de uso

---

## 🎯 Diferencia con Sistemas Simples

| Aspecto | Sistema Generado | Sistema Simple |
|--------|-----------------|----------------|
| **Arquitectura** | Hexagonal (Clean) | MVC Básico |
| **Separación de Responsabilidades** | ✅ Sí | ❌ No |
| **Testabilidad** | ✅ Alta | ❌ Baja |
| **Reutilización de Código** | ✅ Excelente | ❌ Pobre |
| **Mantenibilidad** | ✅ Fácil | ❌ Difícil |
| **Escalabilidad** | ✅ Profesional | ❌ Limitada |
| **Sincronización de Permisos** | ✅ Inteligente | ❌ Reemplazo Simple |

---

✨ **Sistema listo para usar. Copia, pega y adapta a tus necesidades.**
