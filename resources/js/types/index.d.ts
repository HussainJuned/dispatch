import type { Config } from 'ziggy-js';

/** What every admin page receives (app/Http/Middleware/HandleInertiaRequests.php). */
export interface SharedData {
    site: { name: string; developer: Developer | null };
    auth: { user: User };
    /** Signed in with the shared demo account. */
    demo: boolean;
    flash?: { success?: string | null; error?: string | null };
    ziggy: Config & { location: string };
    [key: string]: unknown;
}

export interface User {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'editor' | 'demo';
}

/** The credit shown on the paper and the login page (config/dispatch.php). */
export interface Developer {
    name: string;
    url: string;
    links: Record<string, string>;
}
