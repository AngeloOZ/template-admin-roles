import { useToast } from '@/contexts/AlertToastContext';
import { cn } from '@/lib/utils';
import { ToastItem } from './ToastItem';

export function ToastContainer() {
    const { toasts, removeToast } = useToast();

    // Group toasts by position
    const positionGroups = toasts.reduce(
        (acc, toast) => {
            const position = toast.position || 'bottom-right';
            if (!acc[position]) acc[position] = [];
            acc[position].push(toast);
            return acc;
        },
        {} as Record<string, typeof toasts>
    );

    return (
        <>
            {Object.entries(positionGroups).map(([position, positionToasts]) => (
                <div
                    key={position}
                    className={cn(
                        'pointer-events-none fixed z-40',
                        // Horizontal positioning
                        position.includes('left') && 'left-4',
                        position.includes('center') && 'left-1/2 -translate-x-1/2',
                        position.includes('right') && 'right-4',
                        // Vertical positioning
                        position.includes('top') && 'top-4',
                        position.includes('bottom') && 'bottom-4'
                    )}
                >
                    <div className="pointer-events-auto flex flex-col gap-3">
                        {positionToasts.map((toast) => (
                            <ToastItem
                                key={toast.id}
                                toast={toast}
                                onClose={() => {
                                    removeToast(toast.id);
                                    toast.onClose?.();
                                }}
                            />
                        ))}
                    </div>
                </div>
            ))}
        </>
    );
}
