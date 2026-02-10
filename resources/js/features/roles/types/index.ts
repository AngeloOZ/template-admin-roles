/**
 * Tipos TypeScript basados en las Entities del módulo Permissions
 *
 * Estos tipos reflejan exactamente la estructura de datos que retorna el backend
 * a través de RolesEntity, PermissionsEntity y ModuleEntity
 */

/**
 * ModuleEntity - Representa un módulo del sistema
 * Basado en: modules/Permissions/Domain/Entities/ModuleEntity.php
 */
export interface Module {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    icon: string | null;
    order: number | null;
    status: boolean | null;
    createdAt: string | null;
    updatedAt: string | null;
}

/**
 * PermissionsEntity - Representa un permiso del sistema
 * Basado en: modules/Permissions/Domain/Entities/PermissionsEntity.php
 */
export interface Permission {
    id: number;
    name: string;
    guardName: string | null;
    type: string | null; // 'modulo' | 'submodulo' | 'accion'
    description: string | null;
    moduleId: number | null;
    permissionId: number | null; // FK para jerarquía (padre)
    attributes: {
        href?: string;
        icon?: string;
        selectable?: boolean;
        order?: number;
    } | null;
    module: Module | null; // Módulo completo si se cargó la relación
    createdAt: string | null;
    updatedAt: string | null;
}

/**
 * RolesEntity - Representa un rol del sistema
 * Basado en: modules/Permissions/Domain/Entities/RolesEntity.php
 */
export interface Role {
    id: number;
    name: string;
    displayName: string | null;
    guardName: string | null;
    description: string | null;
    type: string | null; // 'system' | 'operational' | 'client' | 'carrier'
    permissions: Permission[] | null; // Array de permisos con sus módulos
    createdAt: string | null;
    updatedAt: string | null;
    deletedAt: string | null;
}

/**
 * ModuleWithPermissions - Módulo con sus permisos anidados
 * Basado en: EloquentPermissionsRepository::getAllWithModules()
 *
 * Esta es la estructura exacta que retorna el servicio
 * PermissionsGetAllWithModulesService::execute()
 */
export interface ModuleWithPermissions extends Module {
    permissions: Permission[];
}
