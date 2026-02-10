'use client';

import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { TablePagination } from '@/components/ui/table-pagination';
import { useLocalStorage } from '@/hooks/use-local-storage';
import { cn } from '@/lib/utils';
import {
    closestCenter,
    DndContext,
    KeyboardSensor,
    PointerSensor,
    useSensor,
    useSensors,
    type DragEndEvent,
} from '@dnd-kit/core';
import { arrayMove, SortableContext, sortableKeyboardCoordinates, useSortable } from '@dnd-kit/sortable';
import { CSS } from '@dnd-kit/utilities';
import { ChevronDown, ChevronUp, GripVertical } from 'lucide-react';
import { useMemo, type ReactNode } from 'react';

export type SortDirection = 'asc' | 'desc' | null;

export interface ColumnDef<T> {
    id: string;
    header: string;
    accessorKey: string; // Changed from keyof T to string to support nested paths like 'address.city'
    cell?: (row: T) => ReactNode;
    sortable?: boolean;
    sortType?: 'text' | 'number' | 'date';
    className?: string;
}

interface DataTableProps<T> {
    data: T[];
    columns: ColumnDef<T>[];
    searchTerm?: string;
    onRowAction?: (row: T) => void;
    storageKey?: string;
    itemsPerPage?: number;
    currentPage?: number;
    rowsPerPageOptions?: number[];
    disableDragColumns?: boolean;
}

function SortableHeader({ id, header, sortable, sortDirection, onSort, disableDrag }: SortableHeaderProps) {
    const { attributes, listeners, setNodeRef, transform, transition, isDragging } = useSortable({
        id,
        disabled: disableDrag,
    });

    const style = {
        transform: CSS.Transform.toString(transform),
        transition,
    };

    return (
        <TableHead
            ref={setNodeRef}
            style={style}
            className={cn('group relative h-auto px-6 py-4 font-bold text-primary', isDragging && 'z-50 opacity-50')}
        >
            <div className="flex items-center gap-2">
                {!disableDrag && (
                    <button
                        {...attributes}
                        {...listeners}
                        className="-ml-2 cursor-grab p-1 opacity-0 transition-opacity group-hover:opacity-100 hover:text-primary/70 active:cursor-grabbing"
                    >
                        <GripVertical className="h-4 w-4" />
                    </button>
                )}

                <button
                    onClick={sortable ? onSort : undefined}
                    className={cn(
                        'flex flex-1 items-center gap-2 text-left',
                        sortable && 'cursor-pointer hover:text-primary/70',
                        !sortable && 'cursor-default'
                    )}
                >
                    {header}
                    {sortable && (
                        <div className="flex flex-col">
                            <ChevronUp
                                className={cn(
                                    '-mb-1 size-4 transition-opacity',
                                    sortDirection === 'asc' ? 'opacity-100' : 'opacity-30'
                                )}
                            />
                            <ChevronDown
                                className={cn(
                                    '-mt-1 size-4 transition-opacity',
                                    sortDirection === 'desc' ? 'opacity-100' : 'opacity-30'
                                )}
                            />
                        </div>
                    )}
                </button>
            </div>
        </TableHead>
    );
}

const getNestedValue = (obj: any, path: string) => {
    return path.split('.').reduce((acc, part) => acc && acc[part], obj);
};

interface SortableHeaderProps {
    id: string;
    header: string;
    sortable: boolean;
    sortDirection: SortDirection;
    onSort: () => void;
    disableDrag?: boolean;
}

export function DataTable<T extends Record<string, any>>({
    data,
    columns: initialColumns,
    searchTerm = '',
    onRowAction,
    storageKey = 'data-table',
    itemsPerPage = 10,
    currentPage = 1,
    rowsPerPageOptions = [10, 20, 50],
    disableDragColumns = false,
}: DataTableProps<T>) {
    // Persistence for column order
    const [columnOrder, setColumnOrder] = useLocalStorage<string[]>(
        `${storageKey}-column-order`,
        initialColumns.map((col) => col.id)
    );

    // Persistence for sorting state (affects row order)
    const [sortConfig, setSortConfig] = useLocalStorage<{
        key: string;
        direction: SortDirection;
    }>(`${storageKey}-sort`, {
        key: '',
        direction: null,
    });

    const [currentItemsPerPage, setItemsPerPage] = useLocalStorage<number>(
        `${storageKey}-items-per-page`,
        itemsPerPage
    );
    const [currentCurrentPage, setCurrentPage] = useLocalStorage<number>(`${storageKey}-current-page`, currentPage);

    const sensors = useSensors(
        useSensor(PointerSensor),
        useSensor(KeyboardSensor, {
            coordinateGetter: sortableKeyboardCoordinates,
        })
    );

    // Reorder columns based on saved order
    const orderedColumns = useMemo(() => {
        const columnsMap = new Map(initialColumns.map((col) => [col.id, col]));
        return columnOrder.map((id) => columnsMap.get(id)).filter(Boolean) as ColumnDef<T>[];
    }, [initialColumns, columnOrder]);

    // Filter data based on search term
    const filteredData = useMemo(() => {
        if (!searchTerm) return data;

        const searchLower = searchTerm.toLowerCase();

        return data.filter((row) => {
            return initialColumns.some((col) => {
                const val = getNestedValue(row, col.accessorKey);
                return String(val ?? '')
                    .toLowerCase()
                    .includes(searchLower);
            });
        });
    }, [data, searchTerm, initialColumns]);

    // Sort data
    const sortedData = useMemo(() => {
        if (!sortConfig.key || !sortConfig.direction) return filteredData;

        const column = initialColumns.find((col) => col.id === sortConfig.key);
        const sortType = column?.sortType || 'text';
        const accessorKey = column?.accessorKey || '';

        return [...filteredData].sort((a, b) => {
            const aValue = getNestedValue(a, accessorKey);
            const bValue = getNestedValue(b, accessorKey);

            if (aValue == null && bValue == null) return 0;
            if (aValue == null) return 1;
            if (bValue == null) return -1;

            let comparison = 0;

            if (sortType === 'number') {
                // Parse as numbers
                const aNum = typeof aValue === 'number' ? aValue : Number.parseFloat(String(aValue));
                const bNum = typeof bValue === 'number' ? bValue : Number.parseFloat(String(bValue));
                comparison = aNum - bNum;
            } else if (sortType === 'date') {
                // Parse as dates
                const aDate = new Date(aValue);
                const bDate = new Date(bValue);
                comparison = aDate.getTime() - bDate.getTime();
            } else {
                // Default text comparison
                const aStr = String(aValue).toLowerCase();
                const bStr = String(bValue).toLowerCase();
                comparison = aStr < bStr ? -1 : aStr > bStr ? 1 : 0;
            }

            return sortConfig.direction === 'asc' ? comparison : -comparison;
        });
    }, [filteredData, sortConfig, initialColumns]);

    // Paginate data
    const paginatedData = useMemo(() => {
        const startIndex = (currentCurrentPage - 1) * currentItemsPerPage;
        return sortedData.slice(startIndex, startIndex + currentItemsPerPage);
    }, [sortedData, currentCurrentPage, currentItemsPerPage]);

    // Calculate total pages for pagination display
    const totalPages = Math.ceil(sortedData.length / currentItemsPerPage);

    const showPagination = totalPages > 1;

    const handleDragEnd = (event: DragEndEvent) => {
        const { active, over } = event;

        if (over && active.id !== over.id) {
            const oldIndex = columnOrder.indexOf(active.id as string);
            const newIndex = columnOrder.indexOf(over.id as string);

            setColumnOrder(arrayMove(columnOrder, oldIndex, newIndex));
        }
    };

    const handleSort = (columnId: string) => {
        setSortConfig((prev) => {
            if (prev.key !== columnId) {
                return { key: columnId, direction: 'asc' };
            }
            if (prev.direction === 'asc') {
                return { key: columnId, direction: 'desc' };
            }
            return { key: '', direction: null };
        });
    };

    return (
        <div className="space-y-4">
            <div className="overflow-hidden rounded-2xl border bg-white shadow-sm">
                <DndContext sensors={sensors} collisionDetection={closestCenter} onDragEnd={handleDragEnd}>
                    <Table>
                        <TableHeader className="bg-table-header">
                            <TableRow className="border-none hover:bg-transparent">
                                <SortableContext items={columnOrder}>
                                    {orderedColumns.map((column) => (
                                        <SortableHeader
                                            key={column.id}
                                            id={column.id}
                                            header={column.header}
                                            sortable={column.sortable !== false}
                                            sortDirection={sortConfig.key === column.id ? sortConfig.direction : null}
                                            onSort={() => handleSort(column.id)}
                                            disableDrag={disableDragColumns}
                                        />
                                    ))}
                                </SortableContext>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {paginatedData.length === 0 ? (
                                <TableRow>
                                    <TableCell
                                        colSpan={orderedColumns.length}
                                        className="h-24 text-center text-muted-foreground"
                                    >
                                        No se encontraron resultados.
                                    </TableCell>
                                </TableRow>
                            ) : (
                                paginatedData.map((row, index) => (
                                    <TableRow
                                        key={index}
                                        className="border-none transition-colors hover:bg-[#f9f5f0]"
                                        onClick={() => onRowAction?.(row)}
                                    >
                                        {orderedColumns.map((column) => (
                                            <TableCell key={column.id} className={cn('px-6 py-4', column.className)}>
                                                {column.cell
                                                    ? column.cell(row)
                                                    : String(getNestedValue(row, column.accessorKey) ?? '')}
                                            </TableCell>
                                        ))}
                                    </TableRow>
                                ))
                            )}
                        </TableBody>
                    </Table>
                </DndContext>
            </div>

            <div className="flex items-center justify-between px-4">
                <div className="flex items-center gap-2">
                    <span className="text-sm text-muted-foreground">Mostrar</span>
                    <select
                        value={currentItemsPerPage}
                        onChange={(e) => {
                            setItemsPerPage(Number(e.target.value));
                            setCurrentPage(1);
                        }}
                        className="h-10 cursor-pointer rounded-md border border-input bg-white px-3 py-2 text-sm font-medium hover:bg-accent focus:ring-2 focus:ring-primary/20 focus:outline-none"
                    >
                        {rowsPerPageOptions.map((option) => (
                            <option key={option} value={option}>
                                {option}
                            </option>
                        ))}
                    </select>
                    <span className="text-sm text-muted-foreground">filas</span>
                </div>

                {showPagination && (
                    <TablePagination
                        currentPage={currentCurrentPage}
                        totalPages={totalPages}
                        onPageChange={setCurrentPage}
                    />
                )}
            </div>
        </div>
    );
}
