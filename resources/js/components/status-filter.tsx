'use client';

import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover';
import { cn } from '@/lib/utils';
import { ChevronRight, Package } from 'lucide-react';
import * as React from 'react';

export interface StatusOption {
    value: string;
    label: string;
}

interface StatusFilterProps {
    label: string;
    icon?: React.ReactNode;
    options: StatusOption[];
    value?: string[];
    onChange?: (selected: string[]) => void;
    className?: string;
}

export function StatusFilter({ label, icon, options, value = [], onChange, className }: StatusFilterProps) {
    const [open, setOpen] = React.useState(false);
    const [tempSelected, setTempSelected] = React.useState<string[]>(value);

    React.useEffect(() => {
        if (open) {
            setTempSelected(value);
        }
    }, [open, value]);

    const allSelected = tempSelected.length === options.length;

    const handleSelectAll = () => {
        if (allSelected) {
            setTempSelected([]);
        } else {
            setTempSelected(options.map((o) => o.value));
        }
    };

    const handleToggle = (optionValue: string) => {
        setTempSelected((prev) =>
            prev.includes(optionValue) ? prev.filter((v) => v !== optionValue) : [...prev, optionValue]
        );
    };

    const handleAccept = () => {
        onChange?.(tempSelected);
        setOpen(false);
    };

    const handleCancel = () => {
        setTempSelected(value);
        setOpen(false);
    };

    const hasSelection = value.length > 0;

    return (
        <Popover open={open} onOpenChange={setOpen}>
            <PopoverTrigger asChild>
                <Button
                    variant="outline"
                    className={cn(
                        'h-11 justify-between border-muted bg-muted/30 px-4 text-left font-normal',
                        hasSelection && 'text-foreground',
                        !hasSelection && 'text-muted-foreground',
                        className
                    )}
                >
                    <div className="flex min-w-0 flex-1 items-center gap-2">
                        {icon || <Package className="h-4 w-4 flex-shrink-0 text-muted-foreground" />}
                        {hasSelection ? (
                            <span className="truncate">{value.length} seleccionado(s)</span>
                        ) : (
                            <span>{label}</span>
                        )}
                    </div>
                    <ChevronRight className="h-4 w-4 flex-shrink-0 rotate-90 text-muted-foreground" />
                </Button>
            </PopoverTrigger>
            <PopoverContent className="w-64 p-0" align="start">
                <div className="border-b p-4">
                    <h4 className="text-sm font-semibold">{label}</h4>
                </div>

                <div className="p-2">
                    <label className="flex cursor-pointer items-center gap-3 rounded-md px-2 py-2 hover:bg-muted/50">
                        <Checkbox checked={allSelected} onCheckedChange={handleSelectAll} />
                        <span className="text-sm">Seleccionar todo</span>
                    </label>

                    {options.map((option) => (
                        <label
                            key={option.value}
                            className="flex cursor-pointer items-center gap-3 rounded-md px-2 py-2 hover:bg-muted/50"
                        >
                            <Checkbox
                                checked={tempSelected.includes(option.value)}
                                onCheckedChange={() => handleToggle(option.value)}
                            />
                            <span className="text-sm">{option.label}</span>
                        </label>
                    ))}
                </div>

                <div className="flex justify-end gap-2 border-t p-4">
                    <Button variant="outline" size="sm" onClick={handleCancel}>
                        Cancel
                    </Button>
                    <Button size="sm" onClick={handleAccept}>
                        Aceptar
                    </Button>
                </div>
            </PopoverContent>
        </Popover>
    );
}
