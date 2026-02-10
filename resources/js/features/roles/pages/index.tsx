import { Can } from '@/components/common/Can';
import { DataTable, type ColumnDef } from '@/components/data-table';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { useAlertModal } from '@/contexts/AlertModalContext';
import { useToast } from '@/contexts/AlertToastContext';
import { Role } from '@/features/roles/types';
import DashboardLayout from '@/layouts/dashboard/dashboard-layout';
import { SharedData } from '@/types';
import { router, usePage } from '@inertiajs/react';
import { Edit2, Plus, Search, Trash2 } from 'lucide-react';
import { useState } from 'react';

interface RolesPageProps {
    roles: Role[];
}

export default function RolesPage({ roles }: RolesPageProps) {
    const { props } = usePage<SharedData>();
    const { openModal } = useAlertModal();
    const { showToast } = useToast();
    const [search, setSearch] = useState('');

    const columns: ColumnDef<Role>[] = [
        {
            id: 'created_at',
            header: 'Creación',
            accessorKey: 'createdAt',
            className: 'font-medium capitalize',
        },
        {
            id: 'nombre',
            header: 'Rol',
            accessorKey: 'displayName',
            className: 'font-medium capitalize',
        },
        {
            id: 'descripcion',
            header: 'Descripción',
            accessorKey: 'description',
            className: 'text-muted-foreground max-w-[350px] text-truncate truncate',
        },
        {
            id: 'permisos',
            header: 'Módulos asignados',
            accessorKey: 'permisos',
            sortable: false,
            cell: (row) => (
                <div className="flex flex-wrap gap-1">
                    {row.permissions?.slice(0, 4).map((permission) => (
                        <Badge key={permission.id} variant="outline" className="bg-slate-50 text-xs">
                            {permission.description}
                        </Badge>
                    ))}
                    {row.permissions && row.permissions?.length > 4 && (
                        <Badge variant="outline" className="bg-slate-50 text-xs">
                            +{row.permissions.length - 4}
                        </Badge>
                    )}
                </div>
            ),
        },
        {
            id: 'acciones',
            header: 'Acciones',
            accessorKey: 'id',
            sortable: false,
            className: 'text-right',
            cell: (row) => (
                <div className="flex items-center justify-center gap-1">
                    <Can permission="roles.edit">
                        <Button
                            onClick={() => router.visit(route('roles.edit', { id: row.id }))}
                            variant="ghost"
                            size="icon"
                            className="h-8 w-8 rounded-lg text-primary hover:bg-primary/10"
                        >
                            <Edit2 className="size-4" />
                        </Button>
                    </Can>
                    <Can permission="roles.delete">
                        <Button
                            onClick={() => handleDeleteRole(row.id, row.name)}
                            variant="ghost"
                            size="icon"
                            className="h-8 w-8 rounded-lg text-destructive hover:bg-destructive/10"
                        >
                            <Trash2 className="size-4" />
                        </Button>
                    </Can>
                </div>
            ),
        },
    ];

    const handleDeleteRole = (roleId: number, roleName: string) => {
        openModal({
            icon: <Trash2 className="text-danger" />,
            title: 'Eliminar rol',
            description: `¿Estás seguro de que deseas eliminar el rol "${roleName}"? Esta acción no se puede deshacer.`,
            buttons: [
                {
                    label: 'Cancelar',
                    onClick: () => {},
                    variant: 'secondary',
                },
                {
                    label: 'Eliminar',
                    onClick: () => {
                        router.delete(route('roles.destroy', { id: roleId }), {
                            onSuccess: () => {
                                const message = props.flash.success || 'El rol ha sido eliminado exitosamente.';
                                showToast({
                                    title: 'Rol eliminado',
                                    description: message,
                                    type: 'success',
                                });
                            },
                            onError: (err) => {
                                const tempSms = err.message[0] || '';
                                const message =
                                    tempSms || props.flash.error || 'Ha ocurrido un error al eliminar el rol.';
                                showToast({
                                    title: 'Error al eliminar rol',
                                    description: message,
                                    type: 'error',
                                });
                            },
                        });
                    },
                    variant: 'primary',
                },
            ],
        });
    };

    return (
        <DashboardLayout title="Roles">
            <div className="space-y-6">
                <div className="custom-card flex items-center justify-between gap-4">
                    <div className="relative flex-1">
                        <Search className="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                        <Input
                            placeholder="Buscar por nombre, descripción o nivel"
                            className="h-11 rounded-full pl-10 focus-visible:ring-1 focus-visible:ring-primary/20"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                        />
                        <span className="absolute top-1/2 right-10 -translate-y-1/2 font-normal text-border">|</span>
                        <button
                            className="absolute top-1/2 right-3 -translate-y-1/2 rounded-md p-1.5 text-primary-300 transition-colors hover:bg-slate-200"
                            onClick={() => setSearch('')}
                        >
                            <Trash2 className="size-4" />
                        </button>
                    </div>

                    <Can permission="roles.create">
                        <Button
                            onClick={() => router.visit(route('roles.create'))}
                            className="w-44 gap-2 rounded-full bg-primary px-6 py-6 font-display font-bold text-white hover:bg-primary/90"
                        >
                            Crear rol
                            <Plus className="size-4" />
                        </Button>
                    </Can>
                </div>

                <div className="custom-card">
                    <DataTable
                        data={roles}
                        columns={columns}
                        searchTerm={search}
                        storageKey="roles-table"
                        itemsPerPage={10}
                        currentPage={1}
                    />
                </div>
            </div>
        </DashboardLayout>
    );
}
