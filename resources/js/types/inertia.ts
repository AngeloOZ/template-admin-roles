import type { User } from '@/features/users/types';

export interface AuthSharedData {
    user: User | null;
    permissions: string[];
    roles: string[];
}

export interface SharedData {
    auth: AuthSharedData;
    name: string;
    quote: {
        message: string;
        author: string;
    };
    navigation: Array<any>;
    sidebarOpen: boolean;
    flash: {
        success: string | null;
        error: string | null;
        warning: string | null;
        info: string | null;
    };
}
