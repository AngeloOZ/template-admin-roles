import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';

interface FixedActionButtonsProps {
    /**
     * Texto del botón de cancelar
     */
    cancelText?: string;

    /**
     * Texto del botón de acción principal
     */
    actionText: string;

    /**
     * Texto cuando está procesando
     */
    processingText?: string;

    /**
     * Estado de procesamiento
     */
    processing?: boolean;

    /**
     * Evento al hacer click en cancelar
     */
    onCancel: () => void;

    /**
     * Evento al hacer click en el botón de acción principal
     */
    onAction: (e: React.FormEvent | React.MouseEvent) => void;

    /**
     * Deshabilitar botón de acción principal
     */
    disabled?: boolean;

    /**
     * Variante del botón de acción principal
     */
    actionVariant?: 'default' | 'destructive' | 'outline' | 'secondary' | 'ghost' | 'link';

    /**
     * Clases adicionales para el contenedor
     */
    className?: string;

    /**
     * Clases adicionales para el botón de acción principal
     */
    actionClassName?: string;

    /**
     * Mostrar el componente
     */
    show?: boolean;
}

/**
 * Componente de botones de acción fijos en la parte inferior
 * Útil para formularios y páginas con acciones principales
 */
export default function FixedActionButtons({
    cancelText = 'Cancelar',
    actionText,
    processingText,
    processing = false,
    onCancel,
    onAction,
    disabled = false,
    actionVariant = 'default',
    className,
    actionClassName,
    show = true,
}: FixedActionButtonsProps) {
    if (!show) return null;

    return (
        <div className={cn('absolute right-0 bottom-2 left-0 z-50', className)}>
            <div className="container mx-auto px-4 py-4">
                <div className="flex justify-center gap-3">
                    <Button
                        className="w-1/3 py-6 text-base shadow"
                        shape={'rounded'}
                        type="button"
                        variant={'secondary'}
                        onClick={onCancel}
                        disabled={processing}
                    >
                        {cancelText}
                    </Button>
                    <Button
                        type="button"
                        variant={actionVariant}
                        shape={'rounded'}
                        onClick={(e) => onAction(e)}
                        disabled={disabled || processing}
                        className={cn(
                            actionVariant === 'default' && 'bg-primary hover:bg-primary/90',
                            actionClassName,
                            'w-1/3 py-6 text-base shadow'
                        )}
                    >
                        {processing && processingText ? processingText : actionText}
                    </Button>
                </div>
            </div>
        </div>
    );
}
