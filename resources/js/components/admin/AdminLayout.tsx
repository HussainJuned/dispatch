import { type SharedData as Shared } from '@/types';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { ExternalLink, FileText, LayoutDashboard, LogOut, Menu, PenLine, Settings, X } from 'lucide-react';
import { type ReactNode, useEffect, useState } from 'react';
import toast, { Toaster } from 'react-hot-toast';
import { ui } from './ui';

const NAV = [
    { label: 'Dashboard', href: '/dashboard', icon: LayoutDashboard, match: (p: string) => p === '/dashboard' },
    { label: 'Articles', href: '/posts', icon: FileText, match: (p: string) => p.startsWith('/posts') && !p.startsWith('/posts/create') },
    { label: 'Settings', href: '/settings/profile', icon: Settings, match: (p: string) => p.startsWith('/settings') },
];

function Brand({ site }: { site: string }) {
    return (
        <Link href="/dashboard" className="block">
            <span className={`${ui.serif} flex items-center gap-2 text-xl font-bold text-white`}>
                <span className="grid h-7 w-7 place-items-center rounded bg-white text-base text-stone-950">D</span>
                Dispatch
            </span>
            <span className="mt-0.5 block truncate pl-9 text-xs text-stone-400">{site}</span>
        </Link>
    );
}

function Navigation({ path, onNavigate }: { path: string; onNavigate?: () => void }) {
    return (
        <nav className="space-y-1" aria-label="Admin">
            <Link
                href="/posts/create"
                onClick={onNavigate}
                className="mb-4 flex items-center justify-center gap-2 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-stone-950 hover:bg-stone-200"
            >
                <PenLine className="h-4 w-4" /> New article
            </Link>
            {NAV.map(({ label, href, icon: Icon, match }) => {
                const active = match(path);
                return (
                    <Link
                        key={href}
                        href={href}
                        onClick={onNavigate}
                        aria-current={active ? 'page' : undefined}
                        className={`flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium ${active ? 'bg-white/10 text-white' : 'text-stone-300 hover:bg-white/5 hover:text-white'}`}
                    >
                        <Icon className="h-4 w-4" />
                        {label}
                        {active && <span className="ml-auto h-1.5 w-1.5 rounded-full bg-red-500" />}
                    </Link>
                );
            })}
            {/* The newspaper is plain Blade, not part of this app, so it's a normal link. */}
            <a
                href="/"
                target="_blank"
                rel="noopener"
                className="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-stone-300 hover:bg-white/5 hover:text-white"
            >
                <ExternalLink className="h-4 w-4" /> View the paper
            </a>
        </nav>
    );
}

function Account({ user }: { user: Shared['auth']['user'] }) {
    return (
        <div className="flex items-center gap-3 border-t border-white/10 pt-4">
            <span className="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-stone-700 text-sm font-semibold text-white">
                {user.name.charAt(0).toUpperCase()}
            </span>
            <span className="min-w-0 flex-1">
                <span className="block truncate text-sm font-medium text-white">{user.name}</span>
                <span className="block truncate text-xs text-stone-400 capitalize">{user.role}</span>
            </span>
            <button
                type="button"
                onClick={() => router.post(route('logout'))}
                title="Sign out"
                className="rounded-md p-2 text-stone-400 hover:bg-white/10 hover:text-white"
            >
                <LogOut className="h-4 w-4" />
                <span className="sr-only">Sign out</span>
            </button>
        </div>
    );
}

/**
 * Every admin page: a dark sidebar on wide screens, a top bar with a slide-out menu on phones,
 * the demo banner when signed in with the shared account, and the server's flash messages.
 */
export default function AdminLayout({ title, children }: { title: string; children: ReactNode }) {
    const { site, auth, demo, flash } = usePage<Shared>().props;
    const [menuOpen, setMenuOpen] = useState(false);
    const path = typeof window !== 'undefined' ? window.location.pathname : '';

    useEffect(() => {
        if (flash?.success) toast.success(flash.success);
        if (flash?.error) toast.error(flash.error);
    }, [flash]);

    return (
        <>
            <Head title={`${title} · Dispatch`} />

            <aside className="fixed inset-y-0 left-0 z-30 hidden w-60 flex-col justify-between bg-stone-950 p-4 lg:flex">
                <div className="space-y-8">
                    <Brand site={site.name} />
                    <Navigation path={path} />
                </div>
                <Account user={auth.user} />
            </aside>

            <header className="sticky top-0 z-30 flex items-center justify-between bg-stone-950 px-4 py-3 lg:hidden">
                <Brand site={site.name} />
                <button
                    type="button"
                    onClick={() => setMenuOpen(true)}
                    className="rounded-md p-2 text-stone-300 hover:bg-white/10"
                    aria-label="Open the menu"
                >
                    <Menu className="h-5 w-5" />
                </button>
            </header>

            {menuOpen && (
                <div className="fixed inset-0 z-40 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu">
                    <button
                        type="button"
                        className="absolute inset-0 bg-stone-950/60"
                        onClick={() => setMenuOpen(false)}
                        aria-label="Close the menu"
                    />
                    <div className="absolute inset-y-0 right-0 flex w-72 max-w-[85%] flex-col justify-between bg-stone-950 p-4">
                        <div className="space-y-6">
                            <div className="flex justify-end">
                                <button
                                    type="button"
                                    onClick={() => setMenuOpen(false)}
                                    className="rounded-md p-2 text-stone-300 hover:bg-white/10"
                                    aria-label="Close the menu"
                                >
                                    <X className="h-5 w-5" />
                                </button>
                            </div>
                            <Navigation path={path} onNavigate={() => setMenuOpen(false)} />
                        </div>
                        <Account user={auth.user} />
                    </div>
                </div>
            )}

            <div className="min-h-screen bg-stone-50 lg:pl-60">
                {demo && (
                    <div className="border-b border-amber-200 bg-amber-50 px-4 py-2 text-center text-sm text-amber-900">
                        <strong>Demo newsroom.</strong> Write, schedule and publish as you like: other visitors can see it, and it all resets every
                        night.
                    </div>
                )}
                <main className="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:py-8">{children}</main>
            </div>

            <Toaster position="top-right" toastOptions={{ className: 'text-sm' }} />
        </>
    );
}

/** The title row of a page: heading, an optional line under it, and actions on the right. */
export function PageHeader({
    title,
    description,
    actions,
    back,
}: {
    title: string;
    description?: ReactNode;
    actions?: ReactNode;
    back?: { href: string; label: string };
}) {
    return (
        <div className="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div className="min-w-0">
                {back && (
                    <Link href={back.href} className="mb-1 inline-block text-sm font-medium text-stone-500 hover:text-stone-900">
                        ← {back.label}
                    </Link>
                )}
                <h1 className={`${ui.serif} text-3xl font-bold tracking-tight text-stone-950`}>{title}</h1>
                {description && <p className="mt-1 text-sm text-stone-600">{description}</p>}
            </div>
            {actions && <div className="flex flex-wrap items-center gap-2">{actions}</div>}
        </div>
    );
}
