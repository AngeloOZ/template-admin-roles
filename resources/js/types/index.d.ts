import { User } from '@/features/users/types';
import { InertiaLinkProps } from '@inertiajs/react';
import { LucideIcon } from 'lucide-react';

export interface AuthSharedData {
    user: User | null;
    permissions: string[];
    roles: string[];
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: LucideIcon | null;
    isActive?: boolean;
}

export interface NavigationModule {
    id: number;
    name: string;
    permission: string;
    icon: string;
    href?: string;
    current: boolean;
    visible: boolean;
    childrens: NavigationModule[];
}

export interface FlashMessages {
    success?: string;
    error?: string;
    warning?: string;
    info?: string;
    modal?: string;
}

export interface SharedData {
    name: string;
    quote: { message: string; author: string };
    auth: AuthSharedData;
    sidebarOpen: boolean;
    flash: FlashMessages;
    navigation: NavigationModule[];
    [key: string]: unknown;
}
