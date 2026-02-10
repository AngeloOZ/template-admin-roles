import FixedActionButtons from '@/components/common/fixed-action-buttons';
import InputError from '@/components/common/input-error';
import { Input } from '@/components/ui/input';
import { useToast } from '@/contexts/AlertToastContext';
import { SubmoduleAccordion } from '@/features/roles/components';
import DashboardLayout from '@/layouts/dashboard/dashboard-layout';
import { router, useForm } from '@inertiajs/react';
import { ClipboardList, ClipboardPlus } from 'lucide-react';
import { useState } from 'react';
import { ModuleWithPermissions, Permission, Role } from '../types';

type RoleForm = {
    displayName: string;
    description: string;
    permissions: string[];
    type: string;
    guard_name: string;
};

interface RolesCreatePageProps {
    modules: ModuleWithPermissions[];
    role?: Role;
    action: 'create' | 'edit';
}

export default function RolesPage({ modules, role, action }: RolesCreatePageProps) {
    const { showToast } = useToast();

    const firstSubmoduleId = modules[0]?.permissions.find((p) => p.type === 'submodulo')?.id;
    const [expandedModules, setExpandedModules] = useState<Set<number>>(
        new Set(firstSubmoduleId ? [firstSubmoduleId] : [])
    );

    const buttonText = action === 'create' ? 'Crear rol' : 'Actualizar rol';
    const buttonTextProcessing = action === 'create' ? 'Creando...' : 'Actualizando...';

    const toggleModule = (moduleId: number) => {
        const newExpanded = new Set(expandedModules);
        if (newExpanded.has(moduleId)) {
            newExpanded.delete(moduleId);
        } else {
            newExpanded.add(moduleId);
        }
        setExpandedModules(newExpanded);
    };

    const { data, setData, post, processing, errors, reset, clearErrors, put } = useForm<RoleForm>({
        displayName: role?.displayName || '',
        description: role?.description || '',
        permissions: role?.permissions?.map((p) => p.name) || [],
        type: 'custom',
        guard_name: 'web',
    });

    const handlePermissionChange = (permissionName: string, checked: boolean, moduleId: number) => {
        const module = modules.find((m) => m.id === moduleId);
        if (!module) return;

        let updatedPermissions = [...data.permissions];
        const permission = module.permissions.find((p) => p.name === permissionName);
        if (!permission) return;

        if (checked) {
            updatedPermissions = addPermissionWithParents(updatedPermissions, permission, module);
        } else {
            updatedPermissions = removePermissionWithCleanup(updatedPermissions, permission, module);
        }

        setData('permissions', updatedPermissions);
    };

    /**
     * Agregar permiso con sus padres automáticamente
     */
    const addPermissionWithParents = (
        permissions: string[],
        permission: Permission,
        module: ModuleWithPermissions
    ): string[] => {
        const updated = [...permissions];

        // Agregar el permiso
        if (!updated.includes(permission.name)) {
            updated.push(permission.name);
        }

        // Si es acción, agregar submódulo padre
        if (permission.type === 'accion' && permission.permissionId) {
            const submodule = module.permissions.find((p) => p.id === permission.permissionId);
            if (submodule && !updated.includes(submodule.name)) {
                updated.push(submodule.name);
            }
        }

        // Agregar módulo padre
        const modulePermission = module.permissions.find((p) => p.type === 'modulo');
        if (modulePermission && !updated.includes(modulePermission.name)) {
            updated.push(modulePermission.name);
        }

        return updated;
    };

    /**
     * Remover permiso y limpiar padres si ya no tienen hijos
     */
    const removePermissionWithCleanup = (
        permissions: string[],
        permission: Permission,
        module: ModuleWithPermissions
    ): string[] => {
        let updated = permissions.filter((name) => name !== permission.name);

        // Si es acción, verificar si quedan más acciones del submódulo
        if (permission.type === 'accion' && permission.permissionId) {
            const submodule = module.permissions.find((p) => p.id === permission.permissionId);
            if (submodule) {
                const otherActions = module.permissions.filter(
                    (p) =>
                        p.type === 'accion' &&
                        p.permissionId === submodule.id &&
                        p.name !== permission.name &&
                        updated.includes(p.name)
                );

                // Si no hay más acciones, remover submódulo
                if (otherActions.length === 0) {
                    updated = updated.filter((name) => name !== submodule.name);
                }
            }
        }

        // Verificar si quedan submódulos del módulo
        const remainingSubmodules = module.permissions.filter(
            (p) => p.type === 'submodulo' && updated.includes(p.name)
        );

        // Si no hay más submódulos, remover módulo
        if (remainingSubmodules.length === 0) {
            const modulePermission = module.permissions.find((p) => p.type === 'modulo');
            if (modulePermission) {
                updated = updated.filter((name) => name !== modulePermission.name);
            }
        }

        return updated;
    };

    /**
     * Mostrar toast de éxito
     */
    const showSuccessToast = (message: string) => {
        showToast({
            type: 'success',
            title: message,
            description: `El rol ha sido ${action === 'create' ? 'creado' : 'actualizado'} exitosamente.`,
        });
    };

    /**
     * Mostrar toast de error
     */
    const showErrorToast = (error: any) => {
        showToast({
            type: 'error',
            title: `Error al ${action === 'create' ? 'crear' : 'actualizar'} rol`,
            description:
                error.message || `Ha ocurrido un error al ${action === 'create' ? 'crear' : 'actualizar'} el rol.`,
        });
    };

    /**
     * Enviar formulario
     */
    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();

        const options = {
            onSuccess: () => showSuccessToast(action === 'create' ? 'Rol creado' : 'Rol actualizado'),
            onError: (error: any) => showErrorToast(error),
        };

        if (action === 'edit' && role) {
            put(route('roles.update', { id: role.id }), options);
        } else {
            post(route('roles.store'), options);
        }
    };

    return (
        <DashboardLayout title="Roles">
            <div className="space-y-6">
                <div className="custom-card p-9">
                    <div className="mb-6 flex items-center gap-3">
                        <ClipboardPlus className="size-5 text-primary" />
                        <h2 className="text-lg font-semibold">Crear rol</h2>
                    </div>

                    <div className="mb-6 grid grid-cols-2 gap-4">
                        <div>
                            <label className="mb-2 block text-sm font-medium text-foreground">Nombre del rol*</label>
                            <Input
                                placeholder="Ingresar"
                                className="h-10 focus-visible:ring-1 focus-visible:ring-primary/20"
                                value={data.displayName}
                                onChange={(e) => setData('displayName', e.target.value)}
                            />
                            <InputError message={errors.displayName} className="mt-2" />
                        </div>
                        <div>
                            <label className="mb-2 block text-sm font-medium text-foreground">
                                Descripción del rol*
                            </label>
                            <Input
                                placeholder="Ingresar"
                                className="h-10 focus-visible:ring-1 focus-visible:ring-primary/20"
                                value={data.description}
                                onChange={(e) => setData('description', e.target.value)}
                            />
                            <InputError message={errors.description} className="mt-2" />
                        </div>
                    </div>
                </div>

                <div className="custom-card p-9 pb-0">
                    <div className="mb-6 flex items-center gap-3">
                        <ClipboardList className="h-5 w-5 text-primary" />
                        <h2 className="text-lg font-semibold">Permisos del rol</h2>
                    </div>

                    {/* Acordeón de submódulos agrupados */}
                    <div className="space-y-3">
                        {modules.map((module) => {
                            // Agrupar permisos por submódulo
                            const submodules = module.permissions.filter((p) => p.type === 'submodulo');

                            return (
                                <div key={module.id} className="space-y-3">
                                    {/* Submódulos */}
                                    {submodules.map((submodule) => {
                                        // Obtener solo las acciones de este submódulo
                                        const actions = module.permissions.filter(
                                            (p) =>
                                                p.type === 'accion' &&
                                                p.permissionId === submodule.id &&
                                                p.attributes?.selectable === true
                                        );

                                        return (
                                            <SubmoduleAccordion
                                                key={submodule.id}
                                                submoduleName={submodule.description!}
                                                submoduleIcon={submodule.attributes?.icon || 'circle'}
                                                actions={actions}
                                                expanded={expandedModules.has(submodule.id)}
                                                selectedPermissions={data.permissions}
                                                moduleId={module.id}
                                                onToggle={() => toggleModule(submodule.id)}
                                                onPermissionChange={handlePermissionChange}
                                            />
                                        );
                                    })}
                                </div>
                            );
                        })}
                    </div>
                    <InputError message={errors.permissions} className="mt-4" />

                    {/* Espacio para los botones fijos */}
                    <div className="h-20"></div>
                </div>
            </div>

            <FixedActionButtons
                className="fixed bottom-6"
                cancelText="Cancelar"
                actionText={buttonText}
                processingText={buttonTextProcessing}
                processing={processing}
                onCancel={() => router.visit(route('roles.index'))}
                onAction={handleSubmit}
                disabled={processing}
            />
        </DashboardLayout>
    );
}
