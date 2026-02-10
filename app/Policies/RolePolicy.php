<?php

namespace App\Policies;

use Modules\Users\Infrastructure\Eloquent\Models\User;
use Modules\Roles\Infrastructure\Eloquent\Models\Role;
use App\Constants\RoleNames;

class RolePolicy
{
    /**
     * Determine if the user can view any roles.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('users.roles.view');
    }

    /**
     * Determine if the user can view the role.
     */
    public function view(User $user, Role $role): bool
    {
        return $user->can('users.roles.view');
    }

    /**
     * Determine if the user can create roles.
     */
    public function create(User $user): bool
    {
        return $user->can('users.roles.create');
    }

    /**
     * Determine if the user can update the role.
     */
    public function update(User $user, Role $role): bool
    {
        // Super admin role cannot be edited by anyone except super admin
        if ($role->name === RoleNames::SUPER_ADMINISTRATOR) {
            return $user->isSuperAdmin();
        }

        return $user->can('users.roles.edit');
    }

    /**
     * Determine if the user can delete the role.
     */
    public function delete(User $user, Role $role): bool
    {
        // Protect system roles - nadie puede eliminar roles protegidos
        if ($role->isProtected()) {
            return false;
        }

        // Cannot delete if has assigned users
        if (!$role->canBeDeleted()) {
            return false;
        }

        // Super admin o usuario con permiso específico pueden eliminar
        return $user->isSuperAdmin() || $user->can('users.roles.delete');
    }

    /**
     * Determine if the user can restore the role.
     */
    public function restore(User $user, Role $role): bool
    {
        return $user->can('users.roles.edit');
    }

    /**
     * Determine if the user can permanently delete the role.
     */
    public function forceDelete(User $user, Role $role): bool
    {
        // Only super admin can force delete
        return $user->isSuperAdmin() && !$role->isProtected();
    }

    /**
     * Determine if the user can assign permissions to the role.
     */
    public function assignPermissions(User $user, Role $role): bool
    {
        // Super admin role cannot be modified except by super admin
        if ($role->name === RoleNames::SUPER_ADMINISTRATOR) {
            return $user->isSuperAdmin();
        }

        return $user->can('users.permissions.assign');
    }
}
