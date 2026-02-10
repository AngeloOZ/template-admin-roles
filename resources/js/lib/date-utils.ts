import { format, isValid, parseISO } from 'date-fns';

export function formatDate(value: string | Date | null): string {
    if (!value) return '-';

    const date = typeof value === 'string' ? parseISO(value) : value;

    if (!isValid(date)) return '-';

    return format(date, 'dd/MM/yyyy HH:mm');
}
