import React from 'react';

interface AlertIconProps {
    icon?: string | React.ReactNode;
    size?: 'sm' | 'md' | 'lg';
}

const ICON_SIZES = {
    sm: 'w-6 h-6',
    md: 'w-12 h-12',
    lg: 'w-16 h-16',
};

export function AlertIcon({ icon, size = 'lg' }: AlertIconProps) {
    if (!icon) return null;

    const sizeClass = ICON_SIZES[size];

    if (typeof icon === 'string') {
        return (
            <div className="flex-shrink-0">
                <img src={icon || '/placeholder.svg'} alt="alert icon" className={`${sizeClass} object-contain`} />
            </div>
        );
    }

    return <div className={`flex flex-shrink-0 items-center justify-center ${sizeClass}`}>{icon}</div>;
}
