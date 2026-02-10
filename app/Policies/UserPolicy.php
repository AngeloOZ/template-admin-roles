<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine if the user can view any users.
     */
    public function viewAny(User $currentUser): bool
    {
        return $currentUser->can('users.view');
    }

    /**
     * Determine if the user can view the user.
     */
    public function view(User $currentUser, User $user): bool
    {
        return $currentUser->can('users.view');
    }

    /**
     * Determine if the user can create users.
     */
    public function create(User $currentUser): bool
    {
        return $currentUser->can('users.create');
    }

    /**
     * Determine if the user can update the user.
     */
    public function update(User $currentUser, User $user): bool
    {
        // A user can edit their own profile
        if ($currentUser->id === $user->id) {
            return true;
        }

        // Super admin cannot be edited except by another super admin
        if ($user->isSuperAdmin() && !$currentUser->isSuperAdmin()) {
            return false;
        }

        return $currentUser->can('users.edit');
    }

    /**
     * Determine if the user can delete the user.
     */
    public function delete(User $currentUser, User $user): bool
    {
        // Cannot delete themselves
        if ($currentUser->id === $user->id) {
            return false;
        }

        // Super admin cannot be deleted
        if ($user->isSuperAdmin()) {
            return false;
        }

        return $currentUser->can('users.delete');
    }

    /**
     * Determine if the user can restore the user.
     */
    public function restore(User $currentUser, User $user): bool
    {
        return $currentUser->can('users.restore');
    }

    /**
     * Determine if the user can permanently delete the user.
     */
    public function forceDelete(User $currentUser, User $user): bool
    {
        // Only super admin can force delete
        // And never can delete another super admin
        return $currentUser->isSuperAdmin() && !$user->isSuperAdmin();
    }

    /**
     * Determine if the user can assign roles to another user.
     */
    public function assignRole(User $currentUser, User $user): bool
    {
        // Cannot assign roles to super admin
        if ($user->isSuperAdmin() && !$currentUser->isSuperAdmin()) {
            return false;
        }

        return $currentUser->can('users.roles.assign');
    }

    /**
     * Determine if the user can remove roles from another user.
     */
    public function removeRole(User $currentUser, User $user): bool
    {
        // Cannot remove roles from super admin
        if ($user->isSuperAdmin() && !$currentUser->isSuperAdmin()) {
            return false;
        }

        return $currentUser->can('users.roles.assign');
    }
}
