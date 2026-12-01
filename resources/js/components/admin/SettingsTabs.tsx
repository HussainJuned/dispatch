import { Link, usePage } from '@inertiajs/react';
import { type ReactNode } from 'react';
import { ui } from './ui';

const TABS = [
    { label: 'Profile', href: '/settings/profile' },
    { label: 'Password', href: '/settings/password' },
];

/** The frame of a settings page: tabs, then one card. The demo account sees a note instead of saving. */
export default function SettingsTabs({ children }: { children: ReactNode }) {
    const { demo } = usePage<{ demo: boolean }>().props;
    const path = typeof window !== 'undefined' ? window.location.pathname : '';

    return (
        <div className="max-w-2xl">
            <nav className="mb-4 flex gap-1 border-b border-stone-200" aria-label="Settings">
                {TABS.map((tab) => (
                    <Link
                        key={tab.href}
                        href={tab.href}
                        aria-current={path === tab.href ? 'page' : undefined}
                        className={`-mb-px border-b-2 px-3 py-2 text-sm font-medium ${path === tab.href ? 'border-stone-900 text-stone-950' : 'border-transparent text-stone-500 hover:text-stone-900'}`}
                    >
                        {tab.label}
                    </Link>
                ))}
            </nav>
            {demo && (
                <p className="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    The shared demo account can’t change its name, email or password, so the next visitor can still sign in.
                </p>
            )}
            <div className={`${ui.card} ${ui.cardPad}`}>{children}</div>
        </div>
    );
}
