<?php

namespace Modules\Roles\Infrastructure\Eloquent\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Models\Role as SpatieRole;
use App\Constants\RoleNames;

class Role extends SpatieRole
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'guard_name',
        'display_name',
        'description',
        'type',
    ];

    /**
     * Roles protegidos que no se pueden eliminar ni editar
     */
    const PROTECTED_ROLES = [
        RoleNames::SUPER_ADMINISTRATOR,
        RoleNames::ADMINISTRATOR,
        RoleNames::TRANSPORTISTA,
    ];

    /**
     * Verificar si el rol está protegido
     */
    public function isProtected(): bool
    {
        return in_array($this->name, self::PROTECTED_ROLES);
    }

    /**
     * Verificar si el rol puede ser eliminado
     * No se puede eliminar si:
     * - Es un rol protegido
     * - Tiene usuarios asignados
     */
    public function canBeDeleted(): bool
    {
        if ($this->isProtected()) {
            return false;
        }

        return $this->users()->count() === 0;
    }

    /**
     * Verificar si el rol puede ser editado
     */
    public function canBeEdited(): bool
    {
        return !$this->isProtected();
    }

    /**
     * Scope: Roles no protegidos
     */
    public function scopeNotProtected($query)
    {
        return $query->whereNotIn('name', self::PROTECTED_ROLES);
    }

    /**
     * Scope: Roles por tipo
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Obtener el total de usuarios con este rol
     */
    public function getUsersCount(): int
    {
        return $this->users()->count();
    }

    /**
     * Obtener el total de permisos del rol
     */
    public function getPermissionsCount(): int
    {
        return $this->permissions()->count();
    }

    /**
     * Verificar si el rol tiene TODOS los permisos del sistema
     * Nombre cambiado para evitar conflicto con Spatie
     */
    public function hasAllSystemPermissions(): bool
    {
        $totalPermissions = Permission::count();
        return $this->permissions()->count() === $totalPermissions;
    }

    /**
     * Obtener el porcentaje de permisos que tiene el rol
     */
    public function getPermissionsPercentage(): float
    {
        $totalPermissions = Permission::count();
        if ($totalPermissions === 0) {
            return 0;
        }
        
        return round(($this->permissions()->count() / $totalPermissions) * 100, 2);
    }

    /**
     * Verificar si el rol es de tipo sistema
     */
    public function isSystemRole(): bool
    {
        return $this->type === 'system';
    }

    /**
     * Verificar si el rol es de tipo operacional
     */
    public function isOperationalRole(): bool
    {
        return $this->type === 'operational';
    }

    /**
     * Verificar si el rol es de tipo cliente
     */
    public function isClientRole(): bool
    {
        return $this->type === 'client';
    }

    /**
     * Verificar si el rol es de tipo transportista
     */
    public function isCarrierRole(): bool
    {
        return $this->type === 'carrier';
    }
}