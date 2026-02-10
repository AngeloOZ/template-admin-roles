/**
 * Shared types for Alert Modal and Toast components
 */

export interface AlertIcon {
    source: string | React.ReactNode;
    alt?: string;
}

export interface AlertButton {
    label: string;
    onClick: () => void;
    variant?: 'primary' | 'secondary';
    isLoading?: boolean;
}

export interface AlertConfig {
    icon?: AlertIcon['source'];
    imageSrc?: string;
    imageAlt?: string;
    title: string;
    subtitle?: string;
    description: string;
    buttons: AlertButton[];
    onClose?: () => void;
    backdropDismiss?: boolean;
}

export type ToastPosition = 'top-left' | 'top-center' | 'top-right' | 'bottom-left' | 'bottom-center' | 'bottom-right';
export type ToastType = 'success' | 'error' | 'warning' | 'info';

export interface ToastConfig {
    id: string;
    title: string;
    description?: string;
    icon?: string | React.ReactNode;
    position?: ToastPosition;
    duration?: number;
    showCloseButton?: boolean;
    onClose?: () => void;
    single?: boolean;
    type?: ToastType;
}
