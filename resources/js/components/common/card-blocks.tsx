export function CardBlock({
    title,
    icon,
    right,
    children,
}: {
    title: string;
    icon?: React.ReactNode;
    right?: React.ReactNode;
    children?: React.ReactNode;
}) {
    return (
        <div className="rounded-2xl border bg-white p-6 shadow-sm">
            <div className={`${children ? 'mb-5' : ''} flex items-center justify-between gap-4`}>
                <div className="flex items-center gap-2">
                    {icon}
                    <h2 className="text-lg font-semibold text-foreground">{title}</h2>
                </div>
                {right}
            </div>
            {children}
        </div>
    );
}
