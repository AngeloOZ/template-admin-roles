import DashboardLayout from '@/layouts/dashboard/dashboard-layout';
import { cn } from '@/lib/utils';

import { Can } from '@/components/common/Can';
import { DataTable, type ColumnDef } from '@/components/data-table';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Switch } from '@/components/ui/switch';
import { useAlertModal } from '@/contexts/AlertModalContext';
import { useToast } from '@/contexts/AlertToastContext';
import { SharedData } from '@/types';
import { router, usePage } from '@inertiajs/react';
import axios from 'axios';
import { Edit2, Plus, Search, Trash2 } from 'lucide-react';
import { useState } from 'react';
import type { User } from '../types';

interface PageUserProps {
    users: User[];
}

export default function UsuariosPage({ users: initialUsers }: PageUserProps) {
    const [search, setSearch] = useState('');
    const { showToast } = useToast();
    const { openModal } = useAlertModal();
    const { props } = usePage<SharedData>();
    const [users, setUsers] = useState(initialUsers);
    const [loading, setLoading] = useState<number | null>(null);

    const toggleStatus = async (userId: number) => {
        setLoading(userId);
        try {
            const response = await axios.patch(`/api/usuarios/${userId}/toggle-status`);

            if (response.data.success) {
                setUsers(
                    users.map((user) => (user.id === userId ? { ...user, status: response.data.data.status } : user))
                );
                const statusText = response.data.data.status === 'active' ? 'Activado' : 'Desactivado';
                showToast({
                    type: 'success',
                    title: `Usuario ${statusText}`,
                    description: `El estado del usuario ha sido ${statusText.toLowerCase()} exitosamente.`,
                });
            }
        } catch (error) {
            showToast({
                type: 'error',
                title: 'Error al cambiar estado',
                description: 'Hubo un error al actualizar el estado del usuario.',
            });
        } finally {
            setLoading(null);
        }
    };

    const handleDeleteUser = (userId: number, userName: string) => {
        openModal({
            icon: <Trash2 className="text-danger" />,
            title: 'Eliminar usuario',
            description: `¿Estás seguro de que deseas eliminar el usuario "${userName}"? Esta acción no se puede deshacer.`,
            buttons: [
                {
                    label: 'Cancelar',
                    onClick: () => {},
                    variant: 'secondary',
                },
                {
                    label: 'Eliminar',
                    onClick: () => {
                        router.delete(route('users.delete', { id: userId }), {
                            onSuccess: () => {
                                const message = props.flash.success || 'El usuario ha sido eliminado exitosamente.';
                                showToast({
                                    title: 'Usuario eliminado',
                                    description: message,
                                    type: 'success',
                                });
                                router.visit(route('users.index'));
                            },
                            onError: (err) => {
                                const errorMessage =
                                    err.message?.[0] ||
                                    props.flash.error ||
                                    'Ha ocurrido un error al eliminar el usuario.';
                                showToast({
                                    title: 'Error al eliminar usuario',
                                    description: errorMessage,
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

    const columns: ColumnDef<User>[] = [
        {
            id: 'nombre',
            header: 'Nombres',
            accessorKey: 'fullName',
            className: 'font-medium',
        },
        {
            id: 'email',
            header: 'Correo electrónico',
            accessorKey: 'email',
            className: 'text-muted-foreground',
        },
        {
            id: 'rol',
            header: 'Rol',
            accessorKey: 'rol.displayName',
        },
        {
            id: 'telefono',
            header: 'Teléfono',
            accessorKey: 'phone',
        },
        {
            id: 'estado',
            header: 'Estado',
            accessorKey: 'estado',
            cell: (row) => (
                <div className="flex items-center gap-3">
                    <Switch
                        checked={row.status === 'active'}
                        onCheckedChange={() => toggleStatus(row.id)}
                        disabled={loading === row.id}
                        className="data-[state=checked]:bg-emerald-500"
                    />
                    <span
                        className={cn(
                            'text-sm font-medium',
                            row.status === 'active' ? 'text-emerald-600' : 'text-muted-foreground'
                        )}
                    >
                        {row.status === 'active' ? 'Activo' : 'Inactivo'}
                    </span>
                </div>
            ),
        },
        {
            id: 'fechaCreacion',
            header: 'Fecha de creación',
            accessorKey: 'createdAt',
        },
        {
            id: 'acciones',
            header: 'Acciones',
            accessorKey: 'acciones',
            cell: (row) => (
                <div className="flex gap-2">
                    <Can permission="users.edit">
                        <Button
                            variant="ghost"
                            className="rounded-md p-2 text-primary-300 transition-colors hover:bg-slate-200"
                            onClick={() => router.visit(route('users.edit', { id: row.id }))}
                        >
                            <Edit2 className="size-4" />
                        </Button>
                    </Can>
                    <Can permission="users.delete">
                        <Button
                            variant="ghost"
                            className="rounded-md p-2 text-red-500 transition-colors hover:bg-red-200"
                            onClick={() => handleDeleteUser(row.id, row.fullName!)}
                        >
                            <Trash2 className="size-4" />
                        </Button>
                    </Can>
                </div>
            ),
        },
    ];

    return (
        <DashboardLayout title="Usuarios">
            <div className="space-y-6">
                <div className="custom-card flex items-center justify-between gap-4">
                    <div className="relative flex-1">
                        <Search className="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                        <Input
                            placeholder="Buscar por nombre, correo electrónico o rol"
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

                    <Can permission="users.create">
                        <Button
                            onClick={() => router.visit(route('users.create'))}
                            className="w-44 gap-2 rounded-full bg-primary px-6 py-6 font-display font-bold text-white hover:bg-primary/90"
                        >
                            Crear usuario
                            <Plus className="size-4" />
                        </Button>
                    </Can>
                </div>

                <div className="custom-card">
                    <DataTable
                        data={users}
                        columns={columns}
                        searchTerm={search}
                        storageKey="users-table"
                        itemsPerPage={10}
                        currentPage={1}
                    />
                </div>
            </div>
        </DashboardLayout>
    );
}
