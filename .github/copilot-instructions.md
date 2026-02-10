# AI Coding Agent Instructions

This Laravel 12 + React application uses **Domain-Driven Design (DDD)** with hexagonal architecture. Understand these patterns before implementing features.

## Architecture Overview

The project is organized into **independent modules** under `modules/` (Auth, Roles, Shared, Users, and domain-specific modules). Each module follows a strict 3-layer architecture:

```
Module/
├── Domain/           # Business logic (NO Laravel dependencies)
│   ├── Entities/     # {Entity}Entity.php (data objects)
│   └── Contracts/    # Repositories/ {Entity}Repository.php (interfaces)
├── Application/      # Use cases & orchestration
│   └── Services/     # {Action}{Entity}Service.php (e.g., StoreUserService)
├── Infrastructure/   # Concrete implementations
│   ├── Eloquent/     # Models, Repositories, Migrations
│   │   ├── Models/      {Entity}.php (Eloquent model)
│   │   ├── Repositories/ Eloquent{Entity}Repository.php
│   │   ├── Mappers/     {Entity}Mapper.php (Entity ↔ Model conversion)
│   │   └── Migrations/
│   └── Http/         # Web layer (Controllers, Requests)
│       ├── Controllers/ {Entity}{Action}Controller.php (single-action)
│       └── Requests/    {Action}{Entity}Request.php (validation)
└── Routes/           # {module}.php & Api/{module}.php
```

## Critical Patterns & Naming

### 1. **Service Layer (Application/Services/)**
- **Pattern**: Single action per service with `__invoke()` method
- **Naming**: `{Action}{Entity}Service` (StoreUserService, UpdateUserService)
- **Dependency Injection**: Constructor accepts repositories and dependencies
- **Example Structure**:
  ```php
  class StoreUserService {
      public function __construct(private UserRepository $repository) {}
      public function __invoke(UserCreateData $data): User { ... }
  }
  ```

### 2. **Controllers (Infrastructure/Http/Controllers/)**
- **Pattern**: ONE action per controller, invoke the corresponding service
- **Naming**: `{Entity}{Action}Controller` (UserIndexController, UserStoreController)
- **Structure**: Inject Service in constructor, call it in standard HTTP method
- **Key Actions**: Index, Create, Store, Show, Edit, Update, Delete

### 3. **Repositories & Entities (Domain/)**
- **Interface Location**: `Domain/Contracts/Repositories/{Entity}Repository.php`
- **Implementation**: `Infrastructure/Eloquent/Repositories/Eloquent{Entity}Repository.php`
- **Entities**: Pure PHP objects in `Domain/Entities/{Entity}Entity.php` (business logic only)
- **Mappers**: Convert between Eloquent Models and Domain Entities (`Mappers/{Entity}Mapper.php`)

### 4. **Form Requests (Infrastructure/Http/Requests/)**
- **Naming**: `{Action}{Entity}Request` (StoreUserRequest, UpdateUserRequest)
- **Responsibility**: Validation rules only (authorization in policies/gates)
- **Usage**: Type hint in controller method for automatic injection

## Frontend (React + Inertia + Tailwind)

- **Location**: `resources/js/features/{module}/`
- **Structure**: 
  ```
  features/module/
  ├── pages/        # Full page components (Server-side rendered)
  ├── components/   # Reusable UI components
  ├── hooks/        # Custom React hooks
  └── types/        # TypeScript type definitions
  ```
- **Data Flow**: Laravel route → Inertia::render('Module/Page', $data) → React component receives props
- **Styling**: Tailwind CSS + DaisyUI components + Radix UI primitives
- **Forms**: React Hook Form + Zod validation

## Permission System (Spatie)

- **Type Safety**: Use Enums (ModuleType, PermissionType, RoleType)
- **Permissions**: Defined as `{module}_{action}` (e.g., `users_view`, `users_create`)
- **Checking**: `$user->can('permission_name')` in policies, gates, or middleware
- **Policies**: `app/Policies/{Entity}Policy.php` for complex authorization logic
- **Protected Roles**: `SUPER_ADMIN` role cannot be deleted/modified

## Development Workflow

### Server Setup
```bash
composer dev          # Runs Laravel (9100), Vite, Queue, & Pail concurrently
# OR separately:
php artisan serve     # Terminal 1
npm run dev          # Terminal 2
```

### Create New Module
```bash
php artisan make:module ModuleName --full
```
Then modify generated Service Providers to register repositories in container.

### Database
```bash
php artisan make:model "Modules\{Module}\Infrastructure\Eloquent\Models\{Entity}" --migration
php artisan migrate
php artisan db:seed --class={EntitySeeder}
```

### Testing
```bash
composer test         # Runs PHPUnit tests/
```
- **Feature Tests**: Test full request/response cycle with database
- **Unit Tests**: Test Services and business logic in isolation
- **Location**: `tests/Feature/` and `tests/Unit/`

## Key Integration Points

1. **Service Provider Registration**: Register Repository interfaces to implementations in Module's ServiceProvider
   - Bind in `register()`: `$this->app->bind(UserRepository::class, EloquentUserRepository::class)`
   
2. **Route Registration**: Import routes in `routes/web.php` or `routes/api.php`
   - Pattern: `require_once module_path('ModuleName/Routes/module.php')`
   
3. **Middleware & Gates**: Define in `app/Providers/AuthServiceProvider.php`
   - Register Policy mappings for authorization checks

4. **Inertia Props**: Services return domain entities; Controllers map to frontend-compatible arrays
   - Use Mappers to transform data between layers

## Common Mistakes to Avoid

❌ **Wrong**: Putting logic in Controllers (should be in Services)  
❌ **Wrong**: Domain/Entities depending on Laravel classes  
❌ **Wrong**: Services with multiple responsibilities  
❌ **Wrong**: Bypassing repositories to access Eloquent directly from Services  
✅ **Right**: Thin controllers that delegate to services, services orchestrate repositories

## File Search Tips

- Module files follow strict naming: search for `{Pattern}{Entity}` + filetype
- Use semantic search for cross-module patterns (e.g., "how are repositories abstracted?")
- Check `docs/MODULOS-ARQUITECTURA.md` and `STARTUP-GUIDE/` for detailed architecture
