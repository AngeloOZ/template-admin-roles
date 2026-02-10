import { usePermission } from '@/hooks/usePermission';
import { ReactNode } from 'react';

interface CanProps {
    /**
     * Permission name or array of permission names
     * If array, renders if user has ANY of the permissions (OR logic)
     */
    permission?: string | string[];
    /**
     * Role name or array of role names
     * If array, renders if user has ANY of the roles (OR logic)
     */
    role?: string | string[];
    /**
     * Render if user has ALL permissions/roles specified (AND logic)
     */
    requireAll?: boolean;
    /**
     * Fallback content when user doesn't have permission
     */
    fallback?: ReactNode;
    /**
     * Content to render when user has permission
     */
    children: ReactNode;
}

/**
 * Conditionally render content based on user permissions/roles
 *
 * @example
 * // Check permission (OR logic - user needs any of these)
 * <Can permission="users.create">
 *   <button>Create User</button>
 * </Can>
 *
 * // Check multiple permissions (OR logic)
 * <Can permission={['users.create', 'users.edit']}>
 *   <button>Create or Edit User</button>
 * </Can>
 *
 * // Check all permissions (AND logic)
 * <Can permission={['users.create', 'users.delete']} requireAll>
 *   <button>Full User Management</button>
 * </Can>
 *
 * // Check role
 * <Can role="admin">
 *   <button>Admin Action</button>
 * </Can>
 *
 * // Combine permission and role (AND logic)
 * <Can permission="users.edit" role="admin">
 *   <button>Edit User as Admin</button>
 * </Can>
 *
 * // With fallback
 * <Can permission="users.create" fallback={<p>No permission</p>}>
 *   <button>Create User</button>
 * </Can>
 */
export function Can({ permission, role, requireAll = false, fallback = null, children }: CanProps) {
    const { can, canAll, hasRole } = usePermission();

    // Check permissions
    if (permission) {
        const hasPermission = requireAll
            ? canAll(Array.isArray(permission) ? permission : [permission])
            : can(permission);

        if (!hasPermission) {
            return <>{fallback}</>;
        }
    }

    // Check roles
    if (role) {
        const hasRoleCheck = Array.isArray(role) ? role.some((r) => hasRole(r)) : hasRole(role);

        if (!hasRoleCheck) {
            return <>{fallback}</>;
        }
    }

    return <>{children}</>;
}
