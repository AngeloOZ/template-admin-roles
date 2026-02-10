'use client';

import { Button } from '@/components/ui/button';
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover';
import { cn } from '@/lib/utils';
import { format } from 'date-fns';
import { es } from 'date-fns/locale';
import { CalendarIcon, ChevronLeft, ChevronRight } from 'lucide-react';
import * as React from 'react';

interface DateRangePickerProps {
    label: string;
    value?: { from: Date | undefined; to: Date | undefined };
    onChange?: (range: { from: Date | undefined; to: Date | undefined }) => void;
    className?: string;
}

export function DateRangePicker({ label, value, onChange, className }: DateRangePickerProps) {
    const [open, setOpen] = React.useState(false);
    const [tempRange, setTempRange] = React.useState(value || { from: undefined, to: undefined });
    const [leftMonth, setLeftMonth] = React.useState(new Date());
    const [rightMonth, setRightMonth] = React.useState(new Date(new Date().setMonth(new Date().getMonth() + 1)));

    const weekDays = ['Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa', 'Do'];

    const getDaysInMonth = (date: Date) => {
        const year = date.getFullYear();
        const month = date.getMonth();
        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const daysInMonth = lastDay.getDate();

        // Get the day of week for the first day (0 = Sunday, adjust to Monday = 0)
        let startDayOfWeek = firstDay.getDay() - 1;
        if (startDayOfWeek < 0) startDayOfWeek = 6;

        const days: (Date | null)[] = [];

        // Add empty cells for days before the first day of month
        for (let i = 0; i < startDayOfWeek; i++) {
            days.push(null);
        }

        // Add all days of the month
        for (let i = 1; i <= daysInMonth; i++) {
            days.push(new Date(year, month, i));
        }

        return days;
    };

    const isInRange = (day: Date) => {
        if (!tempRange.from || !tempRange.to) return false;
        return day > tempRange.from && day < tempRange.to;
    };

    const isSelected = (day: Date) => {
        if (!tempRange.from && !tempRange.to) return false;
        if (tempRange.from && day.toDateString() === tempRange.from.toDateString()) return true;
        if (tempRange.to && day.toDateString() === tempRange.to.toDateString()) return true;
        return false;
    };

    const handleDayClick = (day: Date) => {
        if (!tempRange.from || (tempRange.from && tempRange.to)) {
            setTempRange({ from: day, to: undefined });
        } else if (day < tempRange.from) {
            setTempRange({ from: day, to: tempRange.from });
        } else {
            setTempRange({ from: tempRange.from, to: day });
        }
    };

    const handleAccept = () => {
        onChange?.(tempRange);
        setOpen(false);
    };

    const handleCancel = () => {
        setTempRange(value || { from: undefined, to: undefined });
        setOpen(false);
    };

    const navigateMonth = (direction: 'prev' | 'next', calendar: 'left' | 'right') => {
        if (calendar === 'left') {
            const newDate = new Date(leftMonth);
            newDate.setMonth(newDate.getMonth() + (direction === 'prev' ? -1 : 1));
            setLeftMonth(newDate);
        } else {
            const newDate = new Date(rightMonth);
            newDate.setMonth(newDate.getMonth() + (direction === 'prev' ? -1 : 1));
            setRightMonth(newDate);
        }
    };

    const renderCalendar = (month: Date, calendar: 'left' | 'right') => {
        const days = getDaysInMonth(month);
        const monthName = format(month, 'MMMM', { locale: es });
        const capitalizedMonth = monthName.charAt(0).toUpperCase() + monthName.slice(1);

        return (
            <div className="w-[280px]">
                <div className="mb-4 flex items-center justify-between">
                    <Button
                        variant="outline"
                        size="icon"
                        className="h-8 w-8 bg-transparent"
                        onClick={() => navigateMonth('prev', calendar)}
                    >
                        <ChevronLeft className="h-4 w-4" />
                    </Button>
                    <span className="text-sm font-medium">{capitalizedMonth}</span>
                    <Button
                        variant="outline"
                        size="icon"
                        className="h-8 w-8 bg-transparent"
                        onClick={() => navigateMonth('next', calendar)}
                    >
                        <ChevronRight className="h-4 w-4" />
                    </Button>
                </div>

                <div className="mb-2 grid grid-cols-7 gap-1">
                    {weekDays.map((day) => (
                        <div key={day} className="py-1 text-center text-xs font-medium text-muted-foreground">
                            {day}
                        </div>
                    ))}
                </div>

                <div className="grid grid-cols-7 gap-1">
                    {days.map((day, index) => (
                        <div key={index} className="aspect-square">
                            {day ? (
                                <button
                                    type="button"
                                    onClick={() => handleDayClick(day)}
                                    className={cn(
                                        'flex h-full w-full items-center justify-center rounded-full text-sm transition-colors',
                                        isSelected(day) && 'bg-primary text-primary-foreground',
                                        isInRange(day) && 'bg-primary/10',
                                        !isSelected(day) && !isInRange(day) && 'hover:bg-muted'
                                    )}
                                >
                                    {day.getDate()}
                                </button>
                            ) : null}
                        </div>
                    ))}
                </div>
            </div>
        );
    };

    const hasSelection = value?.from || value?.to;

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
                        <CalendarIcon className="h-4 w-4 flex-shrink-0 text-muted-foreground" />
                        {hasSelection ? (
                            <span className="truncate">
                                {value?.from ? format(value.from, 'dd/MM/yyyy') : ''}
                                {value?.from && value?.to ? ' → ' : ''}
                                {value?.to ? format(value.to, 'dd/MM/yyyy') : ''}
                            </span>
                        ) : (
                            <span>{label}</span>
                        )}
                    </div>
                    <ChevronRight className="h-4 w-4 flex-shrink-0 rotate-90 text-muted-foreground" />
                </Button>
            </PopoverTrigger>
            <PopoverContent className="w-auto p-4" align="start">
                <div className="flex gap-4">
                    {renderCalendar(leftMonth, 'left')}
                    {renderCalendar(rightMonth, 'right')}
                </div>

                <div className="mt-4 flex items-center gap-2 border-t pt-4">
                    <div className="flex items-center gap-2 text-sm">
                        <span className="rounded-md border bg-muted/30 px-3 py-1.5">
                            {tempRange.from ? format(tempRange.from, 'dd/MM/yyyy') : '--/--/----'}
                        </span>
                        <span className="text-muted-foreground">Hasta</span>
                        <span className="rounded-md border bg-muted/30 px-3 py-1.5">
                            {tempRange.to ? format(tempRange.to, 'dd/MM/yyyy') : '--/--/----'}
                        </span>
                    </div>
                </div>

                <div className="mt-4 flex justify-end gap-2">
                    <Button variant="outline" onClick={handleCancel}>
                        Cancel
                    </Button>
                    <Button onClick={handleAccept}>Aceptar</Button>
                </div>
            </PopoverContent>
        </Popover>
    );
}
