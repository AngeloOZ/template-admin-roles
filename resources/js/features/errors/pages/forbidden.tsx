import { Button } from '@/components/ui/button';
import { router } from '@inertiajs/react';
import { ShieldX } from 'lucide-react';

interface ForbiddenPageProps {
    message?: string;
}

export default function ForbiddenPage({ message }: ForbiddenPageProps) {
    return (
        <div
            className="min-h-screen bg-background p-20"
            style={{
                backgroundImage: `url(/images/ui/error_page.png)`,
                backgroundSize: 'contain',
                backgroundPosition: 'bottom',
                backgroundRepeat: 'no-repeat',
            }}
        >
            <div className="mt-10 ml-20 w-full max-w-xl">
                <div className="inline-block">
                    <h1 className="font-display text-7xl font-bold text-gray-800">Error 403</h1>
                    <p className="mt-2 flex items-center gap-2 text-lg text-gray-500">
                        <ShieldX className="mx-auto mt-4 mb-6 size-16 text-red-500" />
                        <p>No tienes permisos suficientes para acceder a esta sección.</p>
                    </p>
                    <div className="mt-6">
                        <Button
                            onClick={() => router.visit(route('users.home'))}
                            className="gap-2 rounded-full bg-primary px-6 py-5 font-display text-lg font-medium text-white hover:bg-primary/90"
                        >
                            Regresar
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    );
}
