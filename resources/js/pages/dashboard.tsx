import AdminLayout, { PageHeader } from '@/components/admin/AdminLayout';
import { type ArticleState, ui } from '@/components/admin/ui';
import { Link, usePage } from '@inertiajs/react';
import { CalendarClock, Eye, FilePen, Newspaper, PenLine } from 'lucide-react';
import { type ReactNode } from 'react';

interface Row {
    id: number;
    title: string;
    slug: string;
    state: ArticleState;
    category: string | null;
    author: string | null;
    published_at: string | null;
    updated_at: string;
    view_count: number;
    thumb_url: string | null;
}

interface Props {
    stats: { published: number; drafts: number; scheduled: number; views: number; publishedThisWeek: number; featured: number };
    scheduled: Row[];
    drafts: Row[];
    mostRead: Row[];
    latest: Row[];
    sections: Array<{ id: number; name: string; slug: string; published_count: number }>;
}

const date = (iso: string) =>
    new Date(iso).toLocaleString(undefined, { weekday: 'short', day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' });

function ago(iso: string): string {
    const minutes = Math.round((Date.now() - new Date(iso).getTime()) / 60000);
    if (minutes < 60) return `${Math.max(1, minutes)} min ago`;
    if (minutes < 60 * 24) return `${Math.round(minutes / 60)} h ago`;
    return `${Math.round(minutes / 60 / 24)} d ago`;
}

function greeting(): string {
    const h = new Date().getHours();
    return h < 12 ? 'Good morning' : h < 18 ? 'Good afternoon' : 'Good evening';
}

function Stat({ label, value, note, icon: Icon, href }: { label: string; value: number | string; note?: string; icon: typeof Eye; href?: string }) {
    const body = (
        <div className={`${ui.card} ${ui.cardPad} h-full transition hover:border-stone-300`}>
            <div className="flex items-center justify-between text-sm font-medium text-stone-600">
                {label}
                <Icon className="h-4 w-4 text-stone-400" />
            </div>
            <p className={`${ui.serif} mt-2 text-3xl font-bold text-stone-950`}>{value}</p>
            {note && <p className="mt-1 text-xs text-stone-500">{note}</p>}
        </div>
    );
    return href ? <Link href={href}>{body}</Link> : body;
}

function Panel({ title, action, children }: { title: string; action?: ReactNode; children: ReactNode }) {
    return (
        <section className={ui.card}>
            <div className="flex items-center justify-between border-b border-stone-100 px-4 py-3 sm:px-5">
                <h2 className="text-sm font-semibold text-stone-900">{title}</h2>
                {action}
            </div>
            {children}
        </section>
    );
}

function Empty({ children }: { children: ReactNode }) {
    return <p className="px-4 py-6 text-center text-sm text-stone-500 sm:px-5">{children}</p>;
}

function ArticleRow({ row, meta }: { row: Row; meta: ReactNode }) {
    return (
        <li>
            <Link href={route('posts.edit', row.id)} className="flex items-center gap-3 px-4 py-3 hover:bg-stone-50 sm:px-5">
                {row.thumb_url ? (
                    <img src={row.thumb_url} alt="" className="h-10 w-14 shrink-0 rounded object-cover" />
                ) : (
                    <span className="h-10 w-14 shrink-0 rounded bg-stone-100" />
                )}
                <span className="min-w-0 flex-1">
                    <span className="line-clamp-1 text-sm font-medium text-stone-900">{row.title}</span>
                    <span className="mt-0.5 block truncate text-xs text-stone-500">{meta}</span>
                </span>
            </Link>
        </li>
    );
}

export default function Dashboard({ stats, scheduled, drafts, mostRead, latest, sections }: Props) {
    const { auth } = usePage<{ auth: { user: { name: string } } }>().props;
    const topViews = Math.max(1, ...mostRead.map((r) => r.view_count));
    const topSection = Math.max(1, ...sections.map((s) => s.published_count));

    return (
        <AdminLayout title="Dashboard">
            <PageHeader
                title={`${greeting()}, ${auth.user.name.split(' ')[0]}`}
                description={`${stats.publishedThisWeek} article${stats.publishedThisWeek === 1 ? '' : 's'} published in the last 7 days.`}
                actions={
                    <Link href={route('posts.create')} className={ui.btnPrimary}>
                        <PenLine className="h-4 w-4" /> New article
                    </Link>
                }
            />

            <div className="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                <Stat
                    label="Published"
                    value={stats.published}
                    icon={Newspaper}
                    note={`${stats.featured} on the front page`}
                    href={route('posts.index', { status: 'published' })}
                />
                <Stat
                    label="Scheduled"
                    value={stats.scheduled}
                    icon={CalendarClock}
                    note="Go live on their own"
                    href={route('posts.index', { status: 'scheduled' })}
                />
                <Stat
                    label="Drafts"
                    value={stats.drafts}
                    icon={FilePen}
                    note="Only the newsroom sees them"
                    href={route('posts.index', { status: 'draft' })}
                />
                <Stat label="Reads" value={stats.views.toLocaleString()} icon={Eye} note="All published articles" />
            </div>

            <div className="mt-6 grid gap-6 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]">
                <div className="space-y-6">
                    <Panel
                        title="Coming up"
                        action={
                            <Link
                                href={route('posts.index', { status: 'scheduled' })}
                                className="text-xs font-medium text-stone-500 hover:text-stone-900"
                            >
                                All scheduled →
                            </Link>
                        }
                    >
                        {scheduled.length === 0 ? (
                            <Empty>Nothing scheduled. Pick “Schedule” when you save an article to have it go live on its own.</Empty>
                        ) : (
                            <ul className="divide-y divide-stone-100">
                                {scheduled.map((row) => (
                                    <ArticleRow
                                        key={row.id}
                                        row={row}
                                        meta={
                                            <>
                                                Goes live {date(row.published_at!)} · {row.category}
                                            </>
                                        }
                                    />
                                ))}
                            </ul>
                        )}
                    </Panel>

                    <Panel
                        title="Drafts"
                        action={
                            <Link
                                href={route('posts.index', { status: 'draft' })}
                                className="text-xs font-medium text-stone-500 hover:text-stone-900"
                            >
                                All drafts →
                            </Link>
                        }
                    >
                        {drafts.length === 0 ? (
                            <Empty>No drafts. Everything written is out.</Empty>
                        ) : (
                            <ul className="divide-y divide-stone-100">
                                {drafts.map((row) => (
                                    <ArticleRow
                                        key={row.id}
                                        row={row}
                                        meta={
                                            <>
                                                Edited {ago(row.updated_at)} · {row.author}
                                            </>
                                        }
                                    />
                                ))}
                            </ul>
                        )}
                    </Panel>

                    <Panel
                        title="Latest published"
                        action={
                            <Link href={route('posts.index')} className="text-xs font-medium text-stone-500 hover:text-stone-900">
                                All articles →
                            </Link>
                        }
                    >
                        <ul className="divide-y divide-stone-100">
                            {latest.map((row) => (
                                <ArticleRow
                                    key={row.id}
                                    row={row}
                                    meta={
                                        <>
                                            {ago(row.published_at!)} · {row.category} · {row.author}
                                        </>
                                    }
                                />
                            ))}
                        </ul>
                    </Panel>
                </div>

                <div className="space-y-6">
                    <Panel title="Most read, last 30 days">
                        {mostRead.length === 0 ? (
                            <Empty>No reads yet.</Empty>
                        ) : (
                            <ol className="space-y-3 px-4 py-4 sm:px-5">
                                {mostRead.map((row, i) => (
                                    <li key={row.id}>
                                        <a href={`/news/${row.slug}`} target="_blank" rel="noopener" className="group flex gap-3">
                                            <span className={`${ui.serif} w-5 shrink-0 text-lg font-bold text-red-700`}>{i + 1}</span>
                                            <div className="min-w-0 flex-1">
                                                <div className="flex items-start justify-between gap-3">
                                                    <span className="line-clamp-2 text-sm font-medium text-stone-900 group-hover:underline">
                                                        {row.title}
                                                    </span>
                                                    <span className="shrink-0 text-xs text-stone-500 tabular-nums">
                                                        {row.view_count.toLocaleString()}
                                                    </span>
                                                </div>
                                                <div className="mt-1.5 h-1.5 overflow-hidden rounded-full bg-stone-100">
                                                    <div
                                                        className="h-full rounded-full bg-stone-800"
                                                        style={{ width: `${(row.view_count / topViews) * 100}%` }}
                                                    />
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                ))}
                            </ol>
                        )}
                    </Panel>

                    <Panel title="Sections">
                        <ul className="space-y-2.5 px-4 py-4 sm:px-5">
                            {sections.map((s) => (
                                <li key={s.id} className="flex items-center gap-3 text-sm">
                                    <a
                                        href={`/section/${s.slug}`}
                                        target="_blank"
                                        rel="noopener"
                                        className="w-24 shrink-0 truncate font-medium text-stone-800 hover:underline"
                                    >
                                        {s.name}
                                    </a>
                                    <span className="h-1.5 flex-1 overflow-hidden rounded-full bg-stone-100">
                                        <span
                                            className="block h-full rounded-full bg-red-700/80"
                                            style={{ width: `${(s.published_count / topSection) * 100}%` }}
                                        />
                                    </span>
                                    <span className="w-6 text-right text-xs text-stone-500 tabular-nums">{s.published_count}</span>
                                </li>
                            ))}
                        </ul>
                    </Panel>
                </div>
            </div>
        </AdminLayout>
    );
}
