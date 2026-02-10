import { Button } from '@/components/ui/button';
import { router } from '@inertiajs/react';
import { FileQuestion } from 'lucide-react';

interface NotFoundPageProps {
    message?: string;
}

export default function NotFoundPage({ message }: NotFoundPageProps) {
    const defaultMessage =
        message ||
        'Parece que la página que estás buscando no está disponible o no existe. Puedes intentar con otra búsqueda o explorar otras secciones.';

    return (
        <div className="flex min-h-screen items-center justify-center bg-background px-4">
            <div className="w-full max-w-2xl">
                <div className="space-y-6 text-center">
                    {/* Icono de error */}
                    <div className="flex justify-center">
                        <div className="relative">
                            <div className="flex h-32 w-32 items-center justify-center rounded-full bg-warning/10">
                                <FileQuestion className="h-16 w-16 text-warning" />
                            </div>
                            <div className="absolute -top-2 -right-2 flex h-12 w-12 items-center justify-center rounded-full bg-warning text-2xl font-bold text-white">
                                ?
                            </div>
                        </div>
                    </div>

                    {/* Título y mensaje */}
                    <div className="space-y-3">
                        <h1 className="text-6xl font-bold text-foreground">Error 404</h1>
                        <h2 className="text-2xl font-semibold text-foreground/80">Página No Encontrada</h2>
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
                        <p>Si crees que debería haber algo aquí, contacta al administrador del sistema.</p>
                    </div>
                </div>

                {/* Ilustración decorativa - Camión perdido */}
                <div className="relative mt-12">
                    <div className="absolute inset-0 rounded-lg bg-gradient-to-r from-warning/5 via-primary/5 to-warning/5 blur-3xl"></div>
                    <div className="relative flex h-64 items-center justify-center">
                        <svg
                            viewBox="0 0 600 300"
                            className="w-full max-w-lg opacity-20"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            {/* Carretera con curvas */}
                            <path
                                d="M 50 200 Q 150 180 250 200 T 450 200 T 550 200"
                                stroke="currentColor"
                                strokeWidth="6"
                                strokeDasharray="20,10"
                                opacity="0.5"
                            />

                            {/* Camión */}
                            <g transform="translate(200, 120)">
                                {/* Cabina */}
                                <rect x="0" y="30" width="60" height="50" rx="5" fill="currentColor" opacity="0.6" />
                                {/* Caja */}
                                <rect x="60" y="20" width="100" height="60" rx="5" fill="currentColor" opacity="0.4" />
                                {/* Ruedas */}
                                <circle cx="30" cy="85" r="15" fill="currentColor" opacity="0.8" />
                                <circle cx="130" cy="85" r="15" fill="currentColor" opacity="0.8" />
                                {/* Ventana */}
                                <rect x="10" y="40" width="25" height="25" rx="2" fill="white" opacity="0.3" />
                            </g>

                            {/* Signo de interrogación */}
                            <g transform="translate(420, 80)">
                                <circle
                                    cx="0"
                                    cy="0"
                                    r="40"
                                    stroke="currentColor"
                                    strokeWidth="4"
                                    fill="none"
                                    opacity="0.6"
                                />
                                <text x="0" y="15" textAnchor="middle" fontSize="50" fill="currentColor" opacity="0.6">
                                    ?
                                </text>
                            </g>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    );
}
