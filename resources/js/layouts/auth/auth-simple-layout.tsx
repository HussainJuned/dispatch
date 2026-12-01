import { ui } from '@/components/admin/ui';
import { type SharedData } from '@/types';
import { usePage } from '@inertiajs/react';
import { type PropsWithChildren } from 'react';

interface AuthLayoutProps {
    title?: string;
    description?: string;
}

/** Sign-in pages: the paper's ink panel beside the form on wide screens, the form alone on phones. */
export default function AuthSimpleLayout({ children, title, description }: PropsWithChildren<AuthLayoutProps>) {
    const { developer } = usePage<SharedData>().props.site;

    return (
        <div className="grid min-h-svh bg-stone-50 lg:grid-cols-2">
            <div className="hidden flex-col justify-between bg-stone-950 p-10 text-stone-300 lg:flex">
                <a href="/" className={`${ui.serif} flex items-center gap-2 text-2xl font-bold text-white`}>
                    <span className="grid h-8 w-8 place-items-center rounded bg-white text-lg text-stone-950">D</span>
                    Dispatch
                </a>
                <div>
                    <p className={`${ui.serif} text-3xl leading-snug text-white`}>
                        Write it, schedule it, publish it: the newsroom behind The Daily Ledger.
                    </p>
                    <p className="mt-4 text-sm text-stone-400">Laravel, React and Inertia. Open source under the MIT licence.</p>
                    {developer && (
                        <p className="mt-2 text-sm text-stone-400">
                            Designed and built by{' '}
                            <a href={developer.url} className="font-semibold text-white hover:underline">
                                {developer.name}
                            </a>
                            {Object.entries(developer.links).map(([label, href]) => (
                                <span key={label}>
                                    {' · '}
                                    <a href={href} className="hover:text-white hover:underline">
                                        {label}
                                    </a>
                                </span>
                            ))}
                        </p>
                    )}
                </div>
                <a href="/" className="text-sm text-stone-400 hover:text-white">
                    ← Back to the paper
                </a>
            </div>

            <div className="flex items-center justify-center p-6 sm:p-10">
                <div className="w-full max-w-sm">
                    <a href="/" className={`${ui.serif} mb-8 flex items-center gap-2 text-xl font-bold text-stone-950 lg:hidden`}>
                        <span className="grid h-7 w-7 place-items-center rounded bg-stone-950 text-base text-white">D</span>
                        Dispatch
                    </a>
                    {title && <h1 className={`${ui.serif} text-3xl font-bold tracking-tight text-stone-950`}>{title}</h1>}
                    {description && <p className="mt-2 text-sm text-stone-600">{description}</p>}
                    <div className="mt-6">{children}</div>
                </div>
            </div>
        </div>
    );
}
