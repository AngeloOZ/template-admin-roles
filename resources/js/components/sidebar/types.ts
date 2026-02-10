import type React from 'react';

export interface SidebarItemConfig {
    icon: React.ElementType;
    label: string;
    href: string;
    active?: boolean;
    permission?: string;
}

export interface SidebarSectionConfig {
    title: string;
    value: string;
    items: SidebarItemConfig[];
    permission?: string;
}
