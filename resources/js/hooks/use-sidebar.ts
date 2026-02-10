import { create } from 'zustand';
import { persist } from 'zustand/middleware';

interface SidebarStore {
    isOpen: boolean;
    toggle: () => void;
    setIsOpen: (isOpen: boolean) => void;
}

export const useSidebar = create<SidebarStore>()(
    persist(
        (set) => ({
            isOpen: true,
            toggle: () =>
                set((state) => {
                    console.log('[v0] Toggling sidebar from', state.isOpen, 'to', !state.isOpen);
                    return { isOpen: !state.isOpen };
                }),
            setIsOpen: (isOpen) => set({ isOpen }),
        }),
        {
            name: 'sidebar-state',
        }
    )
);
