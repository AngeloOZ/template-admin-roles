import { useToast } from '@/contexts/AlertToastContext';
import { FlashMessages } from '@/types';
import { Check, ShieldAlert, ShieldX } from 'lucide-react';
import React, { useEffect, useRef } from 'react';

export type FlashMessageType = 'success' | 'error' | 'warning' | 'info';

const TOAST_CONFIG = {
    position: 'top-right' as const,
    duration: 3000,
    showCloseButton: true,
} as const;

const getFlashIcon = (type: FlashMessageType) => {
    const iconMap: Record<FlashMessageType, React.ReactNode> = {
        success: React.createElement(Check, { className: 'text-success' }),
        error: React.createElement(ShieldX, { className: 'text-danger' }),
        warning: React.createElement(ShieldAlert, {
            className: 'text-warning',
        }),
        info: React.createElement(ShieldAlert, { className: 'text-info' }),
    };
    return iconMap[type];
};

export function useFlashMessages(flash: FlashMessages) {
    const { addToast } = useToast();
    const lastFlashRef = useRef<string>('');

    useEffect(() => {
        const message = flash.success || flash.error || flash.warning || flash.info || '';
        if (message && message !== lastFlashRef.current) {
            lastFlashRef.current = message;
            showFlashMessage(flash);
        }
    }, [flash, addToast]);

    const showFlashMessage = (flash: FlashMessages) => {
        const messageType = (Object.keys(flash) as Array<keyof FlashMessages>).find(
            (key) => key !== 'modal' && flash[key as keyof Omit<FlashMessages, 'modal'>]
        );

        if (!messageType) return;

        const title = flash[messageType as keyof FlashMessages] as string;
        const icon = getFlashIcon(messageType as FlashMessageType);

        addToast({
            icon,
            title,
            ...TOAST_CONFIG,
        });
    };
}
