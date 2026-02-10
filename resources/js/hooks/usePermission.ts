// import { SharedData } from '@/types/inertia'
import { SharedData } from '@/types';
import { usePage } from '@inertiajs/react';

export function usePermission() {
    const { auth } = usePage<SharedData>().props;
    /**
     * Check if user has a permission or any of multiple permissions
     */
    const can = (permission: string | string[]): boolean => {
        if (!auth) return false;

        if (Array.isArray(permission)) {
            return permission.some((p) => auth.permissions.includes(p));
        }

        return auth.permissions.includes(permission);
    };

    /**
     * Check if user has all specified permissions
     */
    const canAll = (permissions: string[]): boolean => {
        if (!auth?.permissions) return false;
        return permissions.every((p) => auth.permissions.includes(p));
    };

    /**
     * Check if user has a specific role
     */
    const hasRole = (role: string | string[]): boolean => {
        if (!auth?.roles) return false;

        if (Array.isArray(role)) {
            return role.some((r) => auth.roles.includes(r));
        }

        return auth.roles.includes(role);
    };

    /**
     * Check if user is super admin
     */
    const isSuperAdmin = (): boolean => {
        return hasRole('super-administrator');
    };

    return {
        can,
        canAll,
        hasRole,
        isSuperAdmin,
        permissions: auth?.permissions || [],
        roles: auth?.roles || [],
    };
}
