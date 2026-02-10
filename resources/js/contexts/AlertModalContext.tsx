import type { AlertButton, AlertConfig } from '@/components/alert/types';
import React, { createContext, useCallback, useContext, useState } from 'react';

/**
 * @deprecated Use AlertConfig from types instead
 */
export type ModalConfig = AlertConfig;

/**
 * @deprecated Use AlertButton from types instead
 */
export type ModalButton = AlertButton;

interface AlertModalContextType {
    isOpen: boolean;
    config: AlertConfig | null;
    openModal: (config: AlertConfig) => void;
    closeModal: () => void;
}

const AlertModalContext = createContext<AlertModalContextType | undefined>(undefined);

export function AlertModalProvider({ children }: { children: React.ReactNode }) {
    const [isOpen, setIsOpen] = useState(false);
    const [config, setConfig] = useState<AlertConfig | null>(null);

    const openModal = useCallback((modalConfig: AlertConfig) => {
        setConfig(modalConfig);
        setIsOpen(true);
    }, []);

    const closeModal = useCallback(() => {
        setIsOpen(false);
        setTimeout(() => setConfig(null), 300);
    }, []);

    return (
        <AlertModalContext.Provider value={{ isOpen, config, openModal, closeModal }}>
            {children}
        </AlertModalContext.Provider>
    );
}

export function useAlertModal() {
    const context = useContext(AlertModalContext);
    if (!context) {
        throw new Error('useAlertModal must be used within AlertModalProvider');
    }
    return context;
}

/**
 * @deprecated Use useAlertModal instead
 */
export function useModal() {
    return useAlertModal();
}
