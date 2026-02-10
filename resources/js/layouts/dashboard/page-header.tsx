export interface Breadcrumb {
    label: string;
}

interface PageHeaderProps {
    title: string;
    breadcrumbs?: Breadcrumb[];
}

export function PageHeader({ title, breadcrumbs }: PageHeaderProps) {
    return (
        <header className="flex h-20 items-center justify-between bg-sidebar px-11">
            <h1 className="text-lg font-medium text-gray-800">{title}</h1>
            {breadcrumbs && (
                <div className="flex items-center gap-2 text-sm text-muted-foreground">
                    {breadcrumbs.map((item, index) => (
                        <div key={index} className="flex items-center gap-2">
                            <span className={index === breadcrumbs.length - 1 ? 'font-medium text-foreground' : ''}>
                                {item.label}
                            </span>
                            {index < breadcrumbs.length - 1 && <span>/</span>}
                        </div>
                    ))}
                </div>
            )}
        </header>
    );
}
