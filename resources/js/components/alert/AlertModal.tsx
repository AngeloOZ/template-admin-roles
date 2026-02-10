import { useAlertModal } from '@/contexts/AlertModalContext';
import { cn } from '@/lib/utils';
import { X } from 'lucide-react';
import { useEffect } from 'react';
import { AlertButton } from './AlertButton';
import { AlertIcon } from './AlertIcon';

export function AlertModal() {
    const { isOpen, config, closeModal } = useAlertModal();

    useEffect(() => {
        if (isOpen) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'unset';
        }

        return () => {
            document.body.style.overflow = 'unset';
        };
    }, [isOpen]);

    if (!isOpen || !config) return null;

    const mergedConfig = {
        imageSrc:
            config.imageSrc ??
            'https://images.unsplash.com/photo-1524492514790-4e3d7d5b7a1d?q=80&w=512&auto=format&fit=crop',
        imageAlt: config.imageAlt ?? 'modal image',
        title: config.title ?? '¿Desea continuar?',
        subtitle: config.subtitle ?? 'Esta acción no se puede deshacer',
        description: config.description ?? 'Se eliminará el envío a continuación.',
        buttons:
            config.buttons?.length > 0
                ? config.buttons
                : [
                      {
                          label: 'Cancelar',
                          variant: 'secondary' as const,
                          onClick: () => {},
                      },
                      {
                          label: 'Continuar',
                          variant: 'primary' as const,
                          onClick: () => {},
                      },
                  ],
    };

    const handleClose = () => {
        config.onClose?.();
        closeModal();
    };

    const handleBackdropClick = () => {
        if (config.backdropDismiss !== false) {
            handleClose();
        }
    };

    const handleButtonClick = (onClick: () => void) => {
        onClick();
        closeModal();
    };

    return (
        <div
            className={cn(
                'fixed inset-0 z-50 flex items-center justify-center transition-opacity duration-300',
                isOpen ? 'bg-black/40 opacity-100' : 'pointer-events-none bg-black/0 opacity-0'
            )}
            onClick={handleBackdropClick}
            role="presentation"
        >
            <div
                className="relative flex w-[92%] max-w-md animate-in flex-col items-center gap-4 rounded-2xl bg-white p-6 shadow-[0_20px_50px_-20px_rgba(17,24,39,0.45)] duration-300 zoom-in-95 fade-in"
                onClick={(e) => e.stopPropagation()}
                role="dialog"
                aria-modal="true"
                aria-labelledby="alert-modal-title"
                aria-describedby="alert-modal-description"
            >
                {/* Close Button */}
                <button
                    onClick={handleClose}
                    className="absolute top-4 right-4 grid h-9 w-9 place-items-center rounded-full border border-orange-200 bg-white/80 text-orange-500 transition hover:bg-orange-50"
                    aria-label="Close modal"
                >
                    <X className="h-4 w-4" />
                </button>

                {/* Icon OR Image */}
                <div className="mt-2 flex flex-col items-center gap-3">
                    {config.icon ? (
                        <div className="grid h-11 w-11 place-items-center rounded-full bg-orange-50 text-orange-500 shadow-sm">
                            <AlertIcon icon={config.icon} size="sm" />
                        </div>
                    ) : (
                        <img
                            src={mergedConfig.imageSrc}
                            alt={mergedConfig.imageAlt}
                            className="h-14 w-14 rounded-2xl object-cover shadow-sm"
                        />
                    )}
                </div>

                {/* Title */}
                <h2 id="alert-modal-title" className="text-center text-lg font-semibold text-gray-900">
                    {mergedConfig.title}
                </h2>

                {/* Subtitle */}
                {mergedConfig.subtitle && <p className="text-center text-sm text-gray-500">{mergedConfig.subtitle}</p>}

                {/* Description */}
                <p id="alert-modal-description" className="text-center text-sm text-gray-500">
                    {mergedConfig.description}
                </p>

                {/* Divider */}
                <div className="h-px w-full bg-gray-100" />

                {/* Buttons */}
                <div className="flex w-full flex-wrap items-center justify-center gap-3">
                    {mergedConfig.buttons.map((button, index) => (
                        <AlertButton key={index} {...button} onClickHandler={() => handleButtonClick(button.onClick)} />
                    ))}
                </div>
            </div>
        </div>
    );
}
