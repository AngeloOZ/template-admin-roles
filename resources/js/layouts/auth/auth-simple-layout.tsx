import { type PropsWithChildren } from 'react';

interface AuthLayoutProps {
    name?: string;
    title?: string;
    description?: string;
    subtitle?: string;
}

export default function AuthSimpleLayout({
    children,
    title,
    description,
    subtitle,
}: PropsWithChildren<AuthLayoutProps>) {
    return (
        <div className="grid w-full grid-cols-1 lg:grid-cols-2">
            <div className="relative flex max-h-full p-6">
                <div className="relative h-full w-full">
                    <img
                        src="/images/login.png"
                        className="absolute top-0 left-0 h-full w-full rounded-2xl object-cover"
                    />
                    <div className="absolute bottom-0 left-0 z-10 flex w-full flex-col justify-center gap-1 p-8 text-white">
                        <h2 className="text-center text-2xl font-bold">Tu día de envíos, más simple</h2>
                        <p className="text-center text-white">
                            Recoge, entrega y registra cada paquete con una plataforma diseñada para transportistas.
                        </p>
                    </div>
                </div>
            </div>
            <div className="flex min-h-svh flex-col items-center justify-center gap-6 bg-background p-6 md:p-10">
                <div className="flex w-full justify-end">
                    <img src="/images/logo.png" className="w-32" alt="" />
                </div>
                <div className="flex w-full max-w-sm flex-1 items-center">
                    <div className="-mt-6 flex w-full flex-col gap-8">
                        <div className="flex flex-col items-center gap-4">
                            <div className="space-y-1 text-center">
                                {subtitle && <p className="text-center text-sm text-muted-foreground">{subtitle}</p>}
                                <h1 className="text-2xl font-bold">{title}</h1>
                                {description && (
                                    <p className="text-center text-sm text-muted-foreground">{description}</p>
                                )}
                            </div>
                        </div>
                        {children}
                    </div>
                </div>
            </div>
        </div>
    );
}
