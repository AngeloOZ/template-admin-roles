'use client';

import type { ToastConfig, ToastPosition, ToastType } from '@/components/alert/types';
import { AlertCircle, Check, Info, ShieldX } from 'lucide-react';
import React, { createContext, useCallback, useContext, useState } from 'react';

export type { ToastConfig, ToastPosition, ToastType };

interface ToastContextType {
    toasts: ToastConfig[];
    showToast: (config: Omit<ToastConfig, 'id'>) => void;
    removeToast: (id: string) => void;
}

const GLOBAL_TOAST_DEFAULTS = {
    position: 'top-right' as const,
    showCloseButton: true,
};

const TOAST_DEFAULTS: Record<ToastType, Partial<ToastConfig>> = {
    success: {
        icon: <Check className="text-success" />,
        duration: 3000,
        ...GLOBAL_TOAST_DEFAULTS,
    },
    error: {
        icon: <ShieldX className="text-danger" />,
        duration: 5000,
        ...GLOBAL_TOAST_DEFAULTS,
    },
    warning: {
        icon: <AlertCircle className="text-warning" />,
        duration: 4000,
        ...GLOBAL_TOAST_DEFAULTS,
    },
    info: {
        icon: <Info className="text-info" />,
        duration: 3000,
        ...GLOBAL_TOAST_DEFAULTS,
    },
};

const ToastContext = createContext<ToastContextType | undefined>(undefined);

/**
 * Generates a unique ID for toast notifications
 * Uses timestamp + random string for better uniqueness
 */
function generateToastId(): string {
    return `${Date.now()}-${Math.random().toString(36).substring(2, 11)}`;
}

export function AlertToastProvider({ children }: { children: React.ReactNode }) {
    const [toasts, setToasts] = useState<ToastConfig[]>([]);

    const showToast = useCallback((config: Omit<ToastConfig, 'id'>) => {
        const id = generateToastId();
        const type = config.type || 'info';
        const defaults = TOAST_DEFAULTS[type];

        const mergedConfig = {
            ...defaults,
            ...config,
            icon: config.icon ?? defaults.icon,
        };

        const duration = mergedConfig.duration ?? 5000;
        const newToast: ToastConfig = { ...mergedConfig, id, type };

        setToasts((prev) => {
            // If single is true, removes existing toasts
            if (config.single) {
                return [newToast];
            }
            return [...prev, newToast];
        });

        if (duration > 0) {
            setTimeout(() => {
                removeToast(id);
                config.onClose?.();
            }, duration);
        }
    }, []);

    const removeToast = useCallback((id: string) => {
        setToasts((prev) => prev.filter((toast) => toast.id !== id));
    }, []);

    return <ToastContext.Provider value={{ toasts, showToast, removeToast }}>{children}</ToastContext.Provider>;
}

/**
 * @deprecated Use AlertToastProvider instead
 */
export function ToastProvider({ children }: { children: React.ReactNode }) {
    return <AlertToastProvider>{children}</AlertToastProvider>;
}

export function useToast() {
    const context = useContext(ToastContext);
    if (!context) {
        throw new Error('useToast must be used within AlertToastProvider');
    }
    return context;
}
