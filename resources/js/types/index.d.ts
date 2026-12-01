import type { Config } from 'ziggy-js';

/** What every admin page receives (app/Http/Middleware/HandleInertiaRequests.php). */
export interface SharedData {
    site: { name: string };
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
