<?php

namespace Modules\Users\Infrastructure\Eloquent\Repositories;

use App\Constants\RoleNames;
use Modules\Shared\Infrastructure\Eloquent\Repositories\EloquentRepositoryAbstract;
use Modules\Users\Domain\Contracts\Repositories\UsersRepository;
use Modules\Users\Domain\Entities\UsersEntity;
use Modules\Users\Infrastructure\Eloquent\Mappers\UsersMapper;
use Modules\Users\Infrastructure\Eloquent\Models\User;
use Spatie\Permission\Models\Role;
use InvalidArgumentException;

class EloquentUsersRepository extends EloquentRepositoryAbstract implements UsersRepository
{

    public function entity()
    {
        return User::class;
    }

    public function mapper()
    {
        return UsersMapper::class;
    }

    public function all(array $relations = []): array
    {
        $users = $this->entity::query()
            ->with(['roles', ...$relations])
            ->whereDoesntHave('roles', function ($query) {
                $query->where('name', RoleNames::SUPER_ADMINISTRATOR);
            })
            ->get();

        return collect($this->mapper->toEntities($users))
            ->map(fn($entity) => $entity->toArray())
            ->toArray();
    }

    public function getById(int $id): UsersEntity
    {
        $model = User::query()
            ->with('roles')
            ->findOrFail($id);

        return UsersMapper::toEntity($model);
    }

    /**
     * Crear usuario desde array de datos validados
     */
    public function create(array $data): UsersEntity
    {
        // Extract and preserve role for separate handling
        $rol = $data['rol'] ?? null;
        unset($data['rol']);

        $model = $this->entity::create($data);
        // assign role if provided
        if (!empty($rol)) {
            $this->syncModelRole($model, $rol);
        }
        return $this->mapper->toEntity($model);
    }

    /**
     * Actualizar usuario desde array de datos validados
     */
    public function update(int $id, array $data): UsersEntity
    {
        $model = $this->entity::findOrFail($id);
        $rol = $data['rol'] ?? null;
        unset($data['rol']);

        $model->update($data);

        if (!empty($rol)) {
            $this->syncModelRole($model, $rol);
        }
        return $this->mapper->toEntity($model);
    }

    public function delete(int $id): bool
    {
        $user = $this->entity::findOrFail($id);
        
        // Eliminar el usuario
        return $user->delete();
    }

    /**
     * Buscar usuario por email
     */
    public function findByEmail(string $email): ?UsersEntity
    {
        $model = User::query()
            ->where('email', $email)
            ->first();

        return $model ? UsersMapper::toEntity($model) : null;
    }

    /**
     * Sync role(s) on the Eloquent user model.
     * Accepts a role name string or array of role names.
     * @throws InvalidArgumentException if role(s) not found
     */
    private function syncModelRole($model, $rol): void
    {
        if (empty($rol)) {
            return;
        }

        // If multiple roles provided as array or comma separated string
        $roles = is_array($rol) ? $rol : array_map('trim', explode(',', (string) $rol));
        $roles = array_filter(array_map('trim', $roles)); // clean empty strings

        if (empty($roles)) {
            return;
        }

        // Validate that all roles exist before attempting to sync
        $validRoles = Role::whereIn('name', $roles)->pluck('name')->toArray();
        $invalidRoles = array_diff($roles, $validRoles);

        if (!empty($invalidRoles)) {
            throw new InvalidArgumentException(
                'Los siguientes roles no existen: ' . implode(', ', $invalidRoles)
            );
        }

        // Use Spatie's syncRoles - directly sync to ensure it's committed
        $model->syncRoles($roles);
        // Force refresh to ensure relation is loaded
        $model->load('roles');
    }
}
