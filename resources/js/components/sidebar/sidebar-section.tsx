import { Can } from '@/components/common/Can';
import { AccordionContent, AccordionItem, AccordionTrigger } from '@/components/ui/accordion';
import { SidebarItem } from './sidebar-item';
import type { SidebarItemConfig } from './types';

interface SidebarSectionProps {
    title: string;
    value: string;
    items: SidebarItemConfig[];
    permission?: string;
}

export const SidebarSection = ({ title, value, items, permission }: SidebarSectionProps) => (
    <Can permission={permission} fallback={null}>
        <AccordionItem value={value} className="border-none">
            <AccordionTrigger className="px-2 py-2 text-xs font-bold tracking-wider text-muted-foreground uppercase hover:no-underline">
                <p className="text-neutral-300">{title}</p>
            </AccordionTrigger>
            <AccordionContent className="space-y-1 pt-1 pb-0">
                {items.map((item) => (
                    <Can key={item.href + '-' + item.label} permission={item.permission} fallback={null}>
                        <SidebarItem icon={item.icon} label={item.label} href={item.href} active={item.active} />
                    </Can>
                ))}
            </AccordionContent>
        </AccordionItem>
    </Can>
);
