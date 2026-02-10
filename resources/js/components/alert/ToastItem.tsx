import { cn } from '@/lib/utils';
import { X } from 'lucide-react';
import { AlertIcon } from './AlertIcon';
import type { ToastConfig } from './types';

interface ToastItemProps {
    toast: ToastConfig;
    onClose: () => void;
}

export function ToastItem({ toast, onClose }: ToastItemProps) {
    return (
        <div
            className={cn(
                'flex w-full max-w-sm animate-in gap-4 rounded-lg bg-white p-4 font-sans shadow-lg duration-300 slide-in-from-top'
            )}
            role="alert"
            aria-live="polite"
            aria-atomic="true"
        >
            {/* Icon */}
            <div className="self-center">
                <AlertIcon icon={toast.icon} size="sm" />
            </div>

            {/* Content */}
            <div className="min-w-0 flex-1">
                <h3 className="text-[15px] font-semibold text-gray-900">{toast.title}</h3>
                {toast.description && <p className="mt-0.5 text-[13px] text-gray-600">{toast.description}</p>}
            </div>

            {/* Close Button */}
            {toast.showCloseButton && (
                <button
                    onClick={onClose}
                    className="flex-shrink-0 text-gray-400 transition-colors hover:text-gray-600"
                    aria-label="Close notification"
                >
                    <X className="h-5 w-5" />
                </button>
            )}
        </div>
    );
}
