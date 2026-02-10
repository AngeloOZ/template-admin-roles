import { Head, useForm } from '@inertiajs/react';

import { PasswordStrengthIndicator } from '@/components/auth/password-strength-indicator';
import InputError from '@/components/common/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import AuthLayout from '@/layouts/auth-layout';
import { ChevronRight, Eye, EyeOff } from 'lucide-react';
import { useState } from 'react';

interface ResetPasswordProps {
    email: string;
    status?: string;
}

export default function ResetPassword({ email, status }: ResetPasswordProps) {
    const [showPassword, setShowPassword] = useState(false);
    const [showConfirm, setShowConfirm] = useState(false);
    const { data, setData, post, processing, errors, reset } = useForm({
        password: '',
        password_confirmation: '',
        email,
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        post(route('auth.forgot.reset'), {
            onFinish: () => reset('password', 'password_confirmation'),
        });
    };

    return (
        <AuthLayout
            title="Nueva contraseña"
            description="La contraseña debe contener al menos 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial."
        >
            <Head title="Nueva contraseña" />

            {status && <div className="mb-4 text-center text-sm font-medium text-green-600">{status}</div>}

            <form onSubmit={submit} className="grid gap-6">
                <input type="hidden" name="email" value={email} />

                <div className="grid gap-2">
                    <Label htmlFor="password">Nueva contraseña</Label>
                    <div className="relative">
                        <Input
                            id="password"
                            type={showPassword ? 'text' : 'password'}
                            name="password"
                            autoComplete="new-password"
                            className="mt-1 block w-full"
                            autoFocus
                            placeholder="Contraseña"
                            value={data.password}
                            onChange={(e) => setData('password', e.target.value)}
                        />

                        <button
                            type="button"
                            onClick={() => setShowPassword((p) => !p)}
                            className="absolute top-1/2 right-3 -translate-y-1/2 text-muted-foreground hover:text-foreground"
                        >
                            {showPassword ? <EyeOff className="h-5 w-5" /> : <Eye className="h-5 w-5" />}
                        </button>
                    </div>
                    {data.password && <PasswordStrengthIndicator password={data.password} />}
                    <InputError message={errors.password} />
                </div>

                <div className="grid gap-2">
                    <Label htmlFor="password_confirmation">Repetir contraseña</Label>
                    <div className="relative">
                        <Input
                            id="password_confirmation"
                            type={showConfirm ? 'text' : 'password'}
                            name="password_confirmation"
                            autoComplete="new-password"
                            className="mt-1 block w-full"
                            placeholder="Repetir contraseña"
                            value={data.password_confirmation}
                            onChange={(e) => setData('password_confirmation', e.target.value)}
                        />

                        <button
                            type="button"
                            onClick={() => setShowConfirm((p) => !p)}
                            className="absolute top-1/2 right-3 -translate-y-1/2 text-muted-foreground hover:text-foreground"
                        >
                            {showConfirm ? <EyeOff className="h-5 w-5" /> : <Eye className="h-5 w-5" />}
                        </button>
                    </div>
                    <InputError message={errors.password_confirmation} className="mt-2" />
                </div>

                <Button type="submit" className="mt-4 w-full" disabled={processing} data-test="reset-password-button">
                    {processing && <Spinner />}
                    Crea una nueva contraseña <ChevronRight className="size-4" />
                </Button>
            </form>
        </AuthLayout>
    );
}
