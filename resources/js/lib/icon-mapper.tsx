import type { LucideIcon } from 'lucide-react';
import {
    Box,
    ChevronLeft,
    ChevronRight,
    ClipboardList,
    CreditCard,
    FolderOpen,
    Home,
    Key,
    LogOut,
    MapPin,
    Package,
    Route,
    Search,
    Send,
    Shield,
    Truck,
    Upload,
    User,
    Users,
} from 'lucide-react';

/**
 * Mapeo de iconos dinámicos desde el backend
 *
 * Usa Lucide React como base. Para iconos custom del Figma que no existan,
 * agrégalos como componentes SVG personalizados.
 *
 * @see https://lucide.dev/icons - Explorador de iconos de Lucide
 */
export const iconMap: Record<string, LucideIcon> = {
    // Navegación
    home: Home,
    folder: FolderOpen,
    box: Box,

    // Operaciones
    send: Send,
    users: Users,
    user: User,
    'credit-card': CreditCard,

    // Logística
    truck: Truck,
    'clipboard-list': ClipboardList,
    route: Route,
    'map-pin': MapPin,
    upload: Upload,

    // Paquetes
    search: Search,
    package: Package,

    // Autenticación
    shield: Shield,
    key: Key,

    // UI
    'chevron-left': ChevronLeft,
    'chevron-right': ChevronRight,
    'log-out': LogOut,
};

/**
 * Obtener componente de icono por nombre
 * Si no existe, devuelve un icono por defecto (Box)
 */
export function getIcon(iconName: string): LucideIcon {
    return iconMap[iconName] || Box;
}

/**
 * Verificar si un icono existe en el mapa
 */
export function hasIcon(iconName: string): boolean {
    return iconName in iconMap;
}
