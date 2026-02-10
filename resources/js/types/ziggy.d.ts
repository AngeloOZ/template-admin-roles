import { Config as ZiggyConfig } from 'ziggy-js';

declare global {
    function route(): ZiggyConfig;
    function route(name: string, params?: Record<string, any>, absolute?: boolean): string;
}

export {};
