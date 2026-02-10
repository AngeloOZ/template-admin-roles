import { cn } from '@/lib/utils';
import type { AlertButton as AlertButtonType } from './types';

interface AlertButtonProps extends AlertButtonType {
    onClickHandler: () => void;
}

export function AlertButton({ label, variant = 'primary', isLoading = false, onClickHandler }: AlertButtonProps) {
    return (
        <button
            onClick={onClickHandler}
            disabled={isLoading}
            className={cn(
                'h-11 min-w-[140px] flex-1 rounded-full px-6 text-sm font-semibold shadow-sm transition-all duration-200',
                variant === 'secondary'
                    ? 'bg-orange-50 text-orange-600 hover:bg-orange-100 disabled:opacity-50'
                    : 'bg-orange-500 text-white hover:bg-orange-600 disabled:opacity-50'
            )}
        >
            {isLoading ? 'Cargando...' : label}
        </button>
    );
}
