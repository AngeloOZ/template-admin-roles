import { Accordion } from '@/components/ui/accordion';
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import { Button } from '@/components/ui/button';
import { useSidebar } from '@/hooks/use-sidebar';
import { getIcon } from '@/lib/icon-mapper';
import { cn } from '@/lib/utils';
import { SharedData } from '@/types';
import { router, usePage } from '@inertiajs/react';
import { LogOut } from 'lucide-react';
import { useMemo } from 'react';
import { SidebarSection } from './sidebar-section';
import type { SidebarSectionConfig } from './types';

interface NavigationModule {
    id: number;
    name: string;
    permission: string;
    href: string;
    icon: string;
    visible: boolean;
    childrens: NavigationModule[];
}

interface PageProps {
    navigation: NavigationModule[];
    [key: string]: any;
}

export function Sidebar() {
    const { isOpen, toggle } = useSidebar();
    const page = usePage<SharedData>();
    const { url } = page;
    const {
        navigation = [],
        auth: { user },
    } = page.props;


    const handleLogout = () => {
        router.post(route('auth.logout'));
    };

    const dynamicSections: SidebarSectionConfig[] = useMemo(
        () =>
            navigation.map((module) => {
                const items =
                    module.childrens.length > 0
                        ? module.childrens.map((child) => {
                              const href = child.href ? route(child.href) : '#';
                              const hrefPath = href === '#' ? '#' : new URL(href, window.location.origin).pathname;
                              const isActive = url === hrefPath;

                              return {
                                  icon: getIcon(child.icon),
                                  label: child.name,
                                  href,
                                  active: isActive,
                                  permission: child.permission,
                              };
                          })
                        : [
                              {
                                  icon: getIcon(module.icon),
                                  label: module.name,
                                  href: module.href ? route(module.href) : '#',
                                  active: false,
                                  permission: module.permission,
                              },
                          ];

                return {
                    title: module.name,
                    value: `section-${module.id}`,
                    items,
                    permission: module.permission,
                };
            }),
        [navigation, url]
    );

    const getInitials = (name: string) => {
        const names = name.split(' ');
        const initials = names.map((n) => n.charAt(0).toUpperCase()).join('');
        return initials.slice(0, 2);
    };

    return (
        <div
            className={cn(
                'flex h-screen flex-col border-r bg-sidebar transition-all duration-300',
                isOpen ? 'w-64' : 'w-20'
            )}
            style={{ padding: isOpen ? '1rem' : '0.5rem' }}
        >
            {/* Logo and Toggle */}
            <div className="relative flex h-16 items-center justify-center border-b">
                <div className="flex items-center gap-2">
                    <img
                    className='h-14'
                        src={isOpen ? '/images/logo.png' : '/images/ui/logo.png'}
                        alt="autoservicios Logo"
                    />
                </div>
            </div>

            {/* Profile */}
            {isOpen && (
                <div className="flex items-center gap-3 border-b px-2 py-5">
                    <Avatar className="h-10 w-10 border-2 border-primary/20">
                        <AvatarFallback className="bg-primary/10 font-bold text-primary">
                            {getInitials(user?.fullName || '')}
                        </AvatarFallback>
                    </Avatar>

                    <div className="grid overflow-hidden">
                        <span className="truncate text-base font-medium text-neutral-800">{user?.fullName}</span>

                        <p className="flex items-center gap-1 text-xs font-normal text-neutral-600">
                            <span className="inline-block size-1.5 rounded-full bg-primary"></span>
                            <span className="capitalize">{user?.role?.displayName}</span>
                        </p>
                    </div>
                </div>
            )}

            {/* Navigation */}
            {isOpen && (
                <div className="mt-3 flex-1 space-y-1 overflow-y-auto pr-2">
                    <Accordion
                        type="multiple"
                        defaultValue={dynamicSections.map((s) => s.value)}
                        className="w-full space-y-2 border-none"
                    >
                        {dynamicSections.map((section) => (
                            <SidebarSection
                                key={section.value}
                                title={section.title}
                                value={section.value}
                                items={section.items}
                                permission={section.permission}
                            />
                        ))}
                    </Accordion>
                </div>
            )}

            {/* Logout */}
            <div className="mt-auto border-t pt-3">
                {isOpen ? (
                    <Button
                        variant="ghost"
                        type="button"
                        onClick={handleLogout}
                        className="w-full cursor-pointer justify-between gap-3 text-primary"
                    >
                        <span className="font-semibold">Cerrar sesión</span>
                        <LogOut className="h-4 w-4" />
                    </Button>
                ) : (
                    <Button
                        variant="ghost"
                        size="sm"
                        onClick={handleLogout}
                        className="h-auto w-full p-2 text-primary"
                        title="Cerrar sesión"
                    >
                        <LogOut className="h-5 w-5" />
                    </Button>
                )}
            </div>
        </div>
    );
}
