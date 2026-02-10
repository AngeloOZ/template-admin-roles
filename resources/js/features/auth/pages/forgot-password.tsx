import InputError from '@/components/common/input-error';
import TextLink from '@/components/common/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/auth-layout';

import { Head, useForm } from '@inertiajs/react';
import { ChevronRight, LoaderCircle } from 'lucide-react';

export default function ForgotPassword({ status }: { status?: string }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        email: '',
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        post(route('auth.forgot.send'), {
            onFinish: () => reset('email'),
        });
    };

    return (
        <AuthLayout
            title="Olvidé mi contraseña"
            description="¡No te preocupes! Por favor, ingresa tu correo y te enviaremos un código de recuperación"
        >
            <Head title="Olvidé mi contraseña" />

            {status && <div className="mb-4 text-center text-sm font-medium text-green-600">{status}</div>}

            <div className="space-y-6">
                <form onSubmit={submit} className="space-y-6">
                    <div className="grid gap-2">
                        <Label htmlFor="email">Correo electrónico</Label>
                        <Input
                            id="email"
                            type="email"
                            name="email"
                            autoComplete="off"
                            autoFocus
                            placeholder="email@example.com"
                            value={data.email}
                            onChange={(e) => setData('email', e.target.value)}
                        />

                        <InputError message={errors.email} />
                    </div>

                    <div className="my-6 flex items-center justify-start">
                        <Button className="w-full" disabled={processing} data-test="email-password-reset-link-button">
                            {processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                            Enviar código <ChevronRight className="size-4" />
                        </Button>
                    </div>
                </form>

                <div className="space-x-1 text-center text-sm text-muted-foreground">
                    <span>O, regresa a</span>
                    <TextLink href={route('login')}>Iniciar sesión</TextLink>
                </div>
            </div>
        </AuthLayout>
    );
}
