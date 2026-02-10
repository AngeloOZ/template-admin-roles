/**
 * Helper para usar Ziggy route() con autocompletado
 *
 * @example
 * // Uso básico
 * route('roles.index')  // '/roles'
 *
 * // Con parámetros
 * route('roles.edit', { id: 5 })  // '/roles/5/edit'
 * route('roles.show', [5])  // '/roles/5'
 *
 * // URL absoluta
 * route('roles.index', {}, true)  // 'http://localhost/roles'
 */

// Nombres de rutas disponibles (actualiza según tus rutas)
export type RouteName =
    // Auth
    | 'login'
    | 'register'
    | 'logout'

    // Dashboard
    | 'dashboard'

    // Roles
    | 'roles.index'
    | 'roles.create'
    | 'roles.store'
    | 'roles.show'
    | 'roles.edit'
    | 'roles.update'
    | 'roles.destroy'
    | 'roles.sync-permissions'

    // Permissions
    | 'permissions.index'
    | 'permissions.store'

    // Users
    | 'admin.users.index'
    | 'admin.users.show'
    | 'admin.users.store'
    | 'admin.users.update'
    | 'admin.users.destroy';

export {};
