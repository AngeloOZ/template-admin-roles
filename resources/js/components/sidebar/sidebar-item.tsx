import { cn } from '@/lib/utils';
import { Link } from '@inertiajs/react';
import type { SidebarItemConfig } from './types';

export const SidebarItem = ({ icon: Icon, label, href, active }: SidebarItemConfig) => (
    <Link
        href={href}
        className={cn(
            'flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors',
            active
                ? 'bg-primary/10 font-bold text-primary'
                : 'text-sm font-medium text-neutral-300 hover:text-sidebar-accent-foreground'
        )}
    >
        <Icon className="h-4 w-4" />
        <span>{label}</span>
    </Link>
);
