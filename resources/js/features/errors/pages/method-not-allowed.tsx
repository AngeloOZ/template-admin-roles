import { Button } from '@/components/ui/button';
import { router } from '@inertiajs/react';
import { AlertCircle } from 'lucide-react';

interface MethodNotAllowedPageProps {
    message?: string;
}

export default function MethodNotAllowedPage({ message }: MethodNotAllowedPageProps) {
    const defaultMessage = message || 'El método de solicitud no está permitido para esta ruta.';

    return (
        <div className="flex min-h-screen items-center justify-center bg-background px-4">
            <div className="w-full max-w-2xl">
                <div className="space-y-6 text-center">
                    {/* Icono de error */}
                    <div className="flex justify-center">
                        <div className="relative">
                            <div className="flex h-32 w-32 items-center justify-center rounded-full bg-warning/10">
                                <AlertCircle className="h-16 w-16 text-warning" />
                            </div>
                            <div className="absolute -top-2 -right-2 flex h-12 w-12 items-center justify-center rounded-full bg-warning text-2xl font-bold text-white">
                                !
                            </div>
                        </div>
                    </div>

                    {/* Título y mensaje */}
                    <div className="space-y-3">
                        <h1 className="text-6xl font-bold text-foreground">Error 405</h1>
                        <h2 className="text-2xl font-semibold text-foreground/80">Método No Permitido</h2>
                        <p className="mx-auto max-w-md text-lg text-muted-foreground">{defaultMessage}</p>
                    </div>

                    {/* Botones de acción */}
                    <div className="flex justify-center gap-4 pt-6">
                        <Button variant="outline" onClick={() => window.history.back()} className="min-w-32">
                            Regresar
                        </Button>
                        <Button
                            onClick={() => router.visit(route('users.home'))}
                            className="min-w-32 bg-primary hover:bg-primary/90"
                        >
                            Ir al inicio
                        </Button>
                    </div>

                    {/* Información adicional */}
                    <div className="pt-8 text-sm text-muted-foreground">
                        <p>Si este problema persiste, contacta al administrador del sistema.</p>
                    </div>
                </div>

                {/* Ilustración decorativa */}
                <div className="relative mt-12">
                    <div className="absolute inset-0 rounded-lg bg-gradient-to-r from-warning/5 via-danger/5 to-warning/5 blur-3xl"></div>
                    <div className="relative flex h-64 items-center justify-center">
                        <svg
                            viewBox="0 0 400 200"
                            className="w-full max-w-md opacity-20"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            {/* Señal de prohibido */}
                            <circle cx="200" cy="100" r="70" stroke="currentColor" strokeWidth="6" fill="none" />
                            <line x1="150" y1="100" x2="250" y2="100" stroke="currentColor" strokeWidth="6" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    );
}
