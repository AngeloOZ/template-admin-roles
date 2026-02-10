import { Checkbox } from '@/components/ui/checkbox';
import type { Permission } from '@/features/roles/types';
import { getIcon } from '@/lib/icon-mapper';
import { cn } from '@/lib/utils';
import { ChevronDown } from 'lucide-react';

interface SubmoduleAccordionProps {
    submoduleName: string;
    submoduleIcon: string;
    actions: Permission[];
    expanded: boolean;
    selectedPermissions: string[];
    moduleId: number;
    onToggle: () => void;
    onPermissionChange: (permissionName: string, checked: boolean, moduleId: number) => void;
}

export function SubmoduleAccordion({
    submoduleName,
    submoduleIcon,
    actions,
    expanded,
    selectedPermissions,
    moduleId,
    onToggle,
    onPermissionChange,
}: SubmoduleAccordionProps) {
    // Contar cuántas acciones están seleccionadas
    const selectedCount = actions.filter((action) => selectedPermissions.includes(action.name)).length;

    const Icon = getIcon(submoduleIcon);

    return (
        <div className="overflow-hidden rounded-3xl border bg-white transition">
            <button
                onClick={onToggle}
                className="flex w-full cursor-pointer items-center justify-between border-none px-4 py-4 font-display outline-0 transition hover:bg-neutral-50"
            >
                <div className="flex flex-1 items-center gap-2 text-left">
                    <Icon className="h-4 w-4 text-muted-foreground" />
                    <p className="font-bold text-foreground">
                        {submoduleName}
                        <span className="ml-1 self-center text-xs font-semibold text-muted-foreground">
                            ({selectedCount}/{actions.length} seleccionados)
                        </span>
                    </p>
                </div>
                <ChevronDown
                    className={cn('h-5 w-5 flex-shrink-0 text-primary transition-transform', expanded && 'rotate-180')}
                />
            </button>

            {/* Acciones expandibles (NO mostrar el submódulo, solo las acciones) */}
            {expanded && actions.length > 0 && (
                <div className="border-t p-4">
                    <div className="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                        {actions.map((action) => {
                            const isChecked = selectedPermissions.includes(action.name);
                            return (
                                <label
                                    key={action.id}
                                    className={cn(
                                        'group flex cursor-pointer items-start gap-3 rounded-full border border-neutral-200 p-5 transition'
                                    )}
                                >
                                    <Checkbox
                                        checked={isChecked}
                                        onCheckedChange={(checked) =>
                                            onPermissionChange(action.name, checked as boolean, moduleId)
                                        }
                                    />
                                    <div className="min-w-0 flex-1">
                                        <p className="font-display text-sm font-normal text-gray-900">
                                            {action.description}
                                        </p>
                                    </div>
                                </label>
                            );
                        })}
                    </div>
                </div>
            )}
        </div>
    );
}
