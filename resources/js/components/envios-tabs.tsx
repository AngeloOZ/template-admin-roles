'use client';

import { cn } from '@/lib/utils';
import { Package, Send } from 'lucide-react';
import Link from 'next/link';
import { usePathname } from 'next/navigation';

export function EnviosTabs() {
    const pathname = usePathname();

    const tabs = [
        { href: '/envios', label: 'Envíos', icon: Send },
        { href: '/envios/fallidos', label: 'Fallidos', icon: Package },
    ];

    return (
        <div className="flex rounded-lg bg-muted/50 p-1">
            {tabs.map((tab) => {
                const isActive = tab.href === '/envios' ? pathname === '/envios' : pathname.startsWith(tab.href);
                const Icon = tab.icon;

                return (
                    <Link
                        key={tab.href}
                        href={tab.href}
                        className={cn(
                            'flex flex-1 items-center justify-center gap-2 rounded-md px-4 py-3 text-sm font-medium transition-all',
                            isActive
                                ? 'bg-foreground text-background shadow-sm'
                                : 'text-muted-foreground hover:text-foreground'
                        )}
                    >
                        <Icon className="h-4 w-4" />
                        <span>{tab.label}</span>
                    </Link>
                );
            })}
        </div>
    );
}
