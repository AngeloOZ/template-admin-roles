import FixedActionButtons from '@/components/common/fixed-action-buttons';
import InputError from '@/components/common/input-error';
import { Accordion, AccordionContent, AccordionItem, AccordionTrigger } from '@/components/ui/accordion';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useToast } from '@/contexts/AlertToastContext';
import { Role } from '@/features/roles/types';
import DashboardLayout from '@/layouts/dashboard/dashboard-layout';
import { validatePassword } from '@/utils/password-validator';
import { Head, router, useForm } from '@inertiajs/react';
import { Eye, EyeOff, UserRoundCog } from 'lucide-react';
import { useState } from 'react';
import { z } from 'zod';
import { DocumentType, User, UserType } from '../types';

interface UsersCreateProps {
    user?: User;
    roles: Role[];
    userTypes: UserType[];
    action: 'create' | 'update';
    documentTypes: DocumentType[];
}

interface UsersCreateFormData {
    firstName: string;
    lastName: string;
    email: string;
    password: string;
    userType: string;
    rol: string;
    phone: string;
    documentType: string;
    documentNumber: string;
    profilePhotoUrl: string;
    status: string;
    clientId?: string;
}

export default function UsersCreate({ userTypes, documentTypes, roles, action, user }: UsersCreateProps) {
    const { showToast } = useToast();
    const [showPassword, setShowPassword] = useState(false);

    const textButton = action === 'create' ? 'Crear Usuario' : 'Guardar Cambios';
    const processingText = 'Guardando...';

    const passwordValidation =
        action === 'create'
            ? z
                  .string()
                  .min(1, 'La contraseña es obligatoria')
                  .refine(
                      (password) => validatePassword(password).isValid,
                      'La contraseña debe contener al menos 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial (@$!%*?&_-)'
                  )
            : z
                  .string()
                  .optional()
                  .refine(
                      (password) => !password || validatePassword(password).isValid,
                      'La contraseña debe contener al menos 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial (@$!%*?&_-)'
                  );

    const userSchema = z.object({
        firstName: z.string().min(1, 'El nombre es obligatorio'),
        lastName: z.string().min(1, 'El apellido es obligatorio'),
        email: z.email({ message: 'El correo electrónico no es válido' }),
        password:
            action === 'create'
                ? z.string().min(6, 'La contraseña debe tener al menos 6 caracteres')
                : z.string().optional(),
        userType: z.string().min(1, 'Seleccione un tipo de usuario'),
        rol: z.string().min(1, 'Seleccione un rol'),
        phone: z.string().min(1, 'El teléfono es obligatorio'),
        documentType: z.string().min(1, 'Seleccione un tipo de documento'),
        documentNumber: z.string().min(1, 'El número de documento es obligatorio'),
        profilePhotoUrl: z.string().optional(),
        status: z.string().min(1, 'El estado es obligatorio'),
        clientId: z.string().optional(),
    });

    const { data, setData, post, put, errors, setError, clearErrors, processing } = useForm<UsersCreateFormData>({
        firstName: user?.firstName || '',
        lastName: user?.lastName || '',
        email: user?.email || '',
        password: '',
        userType: user?.userType || 'default',
        rol: Array.isArray(user?.role) ? (user?.role[0]?.name ?? '') : (user?.role?.name ?? ''),
        phone: user?.phone || '',
        documentType: user?.documentType || '',
        documentNumber: user?.documentNumber || '',
        profilePhotoUrl: user?.profilePhotoUrl || '',
        status: user?.status || 'active',
        clientId: '',
    });

    const handleSubmit = () => {
        clearErrors();
        const result = userSchema.safeParse(data);
        if (!result.success) {
            result.error.issues.forEach((err) => {
                const field = err.path[0] as keyof UsersCreateFormData;
                setError(field, err.message);
            });
            return;
        }

        const options = {
            onSuccess: () =>
                showToast({
                    type: 'success',
                    title: action === 'create' ? 'Usuario creado' : 'Usuario actualizado',
                    description: `El usuario ha sido ${action === 'create' ? 'creado' : 'actualizado'} exitosamente.`,
                }),
            onError: (error: any) => {
                const message =
                    error.message[0] ||
                    `Ha ocurrido un error al ${action === 'create' ? 'crear' : 'actualizar'} el usuario.`;
                console.error(error);
                showToast({
                    type: 'error',
                    title: `Error al ${action === 'create' ? 'crear' : 'actualizar'} usuario`,
                    description: message,
                });
            },
        };

        if (action === 'update' && user) {
            put(route('users.update', { id: user.id }), options);
        } else {
            post(route('users.store'), options);
        }
    };

    return (
        <>
            <Head title={`${action === 'create' ? 'Crear' : 'Actualizar'} Usuario`} />
            <DashboardLayout title="Usuario">
                <div className="custom-card p-9">
                    <div className="mb-6 flex justify-between">
                        <section className="flex items-center gap-3">
                            <UserRoundCog className="size-5 text-primary" />
                            <h2 className="text-lg font-semibold">{`${action === 'create' ? 'Crear' : 'Editar'} usuario`}</h2>
                        </section>
                        {action === 'update' && (
                            <p className="text-base text-neutral-600">
                                <strong className="text-primary">*Nota: </strong>
                                No se podrá modificar el correo o identificación si está en estado Activo.
                            </p>
                        )}
                    </div>

                    <form className="relative" autoComplete="off">
                        <input type="hidden" name="noautocomplete" autoComplete="off" style={{ display: 'none' }} />
                        <input type="hidden" name="password" autoComplete="new-password" />

                        <Accordion type="multiple" defaultValue={['user-data', 'user-account']}>
                            <AccordionItem className="" value="user-data">
                                <AccordionTrigger classNameIcon="text-primary size-6" className="cursor-pointer">
                                    <Badge className="rounded-full px-8 py-1.5 text-base" variant="secondary">
                                        Información
                                    </Badge>
                                </AccordionTrigger>
                                <AccordionContent>
                                    <div className="grid grid-cols-1 gap-4 py-2 md:grid-cols-3">
                                        <div>
                                            <label
                                                htmlFor="firstName"
                                                className="mb-1 block text-sm font-medium text-gray-700"
                                            >
                                                Nombre*
                                            </label>
                                            <Input
                                                id="firstName"
                                                name="noautocomplete-firstName"
                                                autoComplete="off"
                                                type="text"
                                                value={data.firstName}
                                                onChange={(e) => setData('firstName', e.target.value)}
                                                className="w-full"
                                                placeholder="Juan"
                                            />
                                            <InputError message={errors.firstName} />
                                        </div>

                                        <div>
                                            <label
                                                htmlFor="lastName"
                                                className="mb-1 block text-sm font-medium text-gray-700"
                                            >
                                                Apellido*
                                            </label>
                                            <Input
                                                id="lastName"
                                                name="noautocomplete-lastName"
                                                autoComplete="off"
                                                type="text"
                                                value={data.lastName}
                                                onChange={(e) => setData('lastName', e.target.value)}
                                                className="w-full"
                                                placeholder="Pérez"
                                            />
                                            <InputError message={errors.lastName} />
                                        </div>

                                        <div>
                                            <label
                                                htmlFor="email"
                                                className="mb-1 block text-sm font-medium text-gray-700"
                                            >
                                                Correo electrónico*
                                            </label>
                                            <Input
                                                disabled={user?.status === 'active'}
                                                id="email"
                                                name="noautocomplete-email"
                                                autoComplete="off"
                                                type="email"
                                                value={data.email}
                                                onChange={(e) => setData('email', e.target.value)}
                                                className="w-full"
                                                placeholder="juan@example.com"
                                            />
                                            <InputError message={errors.email} />
                                        </div>

                                        <div>
                                            <label
                                                htmlFor="documentType"
                                                className="mb-1 block text-sm font-medium text-gray-700"
                                            >
                                                Tipo de Documento
                                            </label>
                                            <Select
                                                disabled={user?.status === 'active'}
                                                name="noautocomplete-documentType"
                                                value={data.documentType}
                                                onValueChange={(value) => setData('documentType', value)}
                                            >
                                                <SelectTrigger className="rounded-full">
                                                    <SelectValue placeholder="Selecciona un tipo" />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    {documentTypes.map((type) => (
                                                        <SelectItem key={type.value} value={type.value}>
                                                            {type.label}
                                                        </SelectItem>
                                                    ))}
                                                </SelectContent>
                                            </Select>
                                            <InputError message={errors.documentType} />
                                        </div>

                                        <div>
                                            <label
                                                htmlFor="documentNumber"
                                                className="mb-1 block text-sm font-medium text-gray-700"
                                            >
                                                Número de Documento
                                            </label>
                                            <Input
                                                disabled={user?.status === 'active'}
                                                id="documentNumber"
                                                name="noautocomplete-documentNumber"
                                                autoComplete="off"
                                                type="text"
                                                value={data.documentNumber}
                                                onChange={(e) => setData('documentNumber', e.target.value)}
                                                className="w-full"
                                                placeholder="1234567890"
                                            />
                                            <InputError message={errors.documentNumber} />
                                        </div>

                                        <div>
                                            <label
                                                htmlFor="roles"
                                                className="mb-1 block text-sm font-medium text-gray-700"
                                            >
                                                Rol asignado*
                                            </label>
                                            <Select
                                                name="noautocomplete-rol"
                                                value={data.rol}
                                                onValueChange={(value) => setData('rol', value)}
                                            >
                                                <SelectTrigger className="rounded-full">
                                                    <SelectValue placeholder="Selecciona un rol" />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    {roles.map((role) => (
                                                        <SelectItem key={role.id} value={role.name}>
                                                            {role.displayName}
                                                        </SelectItem>
                                                    ))}
                                                </SelectContent>
                                            </Select>
                                            <InputError message={errors.rol} />
                                        </div>

                                        <div>
                                            <label
                                                htmlFor="password"
                                                className="mb-1 block text-sm font-medium text-gray-700"
                                            >
                                                Contraseña inicial*
                                            </label>
                                            <div className="relative">
                                                <Input
                                                    id="password"
                                                    name="noautocomplete-password"
                                                    autoComplete="new-password"
                                                    type={showPassword ? 'text' : 'password'}
                                                    value={data.password}
                                                    onChange={(e) => setData('password', e.target.value)}
                                                    className="w-full"
                                                    placeholder="tu contraseña"
                                                />
                                                <button
                                                    type="button"
                                                    onClick={() => setShowPassword((p) => !p)}
                                                    className="absolute top-1/2 right-3 -translate-y-1/2 text-muted-foreground hover:text-foreground"
                                                >
                                                    {showPassword ? (
                                                        <EyeOff className="h-5 w-5" />
                                                    ) : (
                                                        <Eye className="h-5 w-5" />
                                                    )}
                                                </button>
                                            </div>
                                            <InputError message={errors.password} />
                                        </div>

                                        <div>
                                            <label
                                                htmlFor="status"
                                                className="mb-1 block text-sm font-medium text-gray-700"
                                            >
                                                Estado
                                            </label>
                                            <Select
                                                name="noautocomplete-status"
                                                value={data.status}
                                                onValueChange={(value) => setData('status', value)}
                                            >
                                                <SelectTrigger className="rounded-full">
                                                    <SelectValue placeholder="Selecciona un estado" />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    <SelectItem value="active">Activo</SelectItem>
                                                    <SelectItem value="inactive">Inactivo</SelectItem>
                                                </SelectContent>
                                            </Select>
                                            <InputError message={errors.status} />
                                        </div>

                                        <div>
                                            <label
                                                htmlFor="phone"
                                                className="mb-1 block text-sm font-medium text-gray-700"
                                            >
                                                Telefono
                                            </label>
                                            <Input
                                                id="phone"
                                                name="noautocomplete-phone"
                                                autoComplete="off"
                                                type="tel"
                                                value={data.phone}
                                                onChange={(e) => setData('phone', e.target.value)}
                                                className="w-full"
                                                placeholder="0987654321"
                                            />
                                            <InputError message={errors.phone} />
                                        </div>
                                    </div>
                                </AccordionContent>
                            </AccordionItem>
                        </Accordion>
                    </form>
                </div>
                <FixedActionButtons
                    className="fixed right-0 bottom-6 left-0 mx-auto"
                    cancelText="Cancelar"
                    actionText={textButton}
                    processingText={processingText}
                    processing={processing}
                    onCancel={() => router.visit(route('users.index'))}
                    onAction={handleSubmit}
                    disabled={processing}
                />
            </DashboardLayout>
        </>
    );
}
