import AdminLayout, { PageHeader } from '@/components/admin/AdminLayout';
import { stateBadge, ui } from '@/components/admin/ui';
import { Link, router } from '@inertiajs/react';
import { Eye, Plus, Search, Star, TrendingUp } from 'lucide-react';
import { FormEventHandler, useState } from 'react';

type State = 'published' | 'scheduled' | 'draft';

interface Row {
    id: number;
    title: string;
    slug: string;
    state: State;
    published_at: string | null;
    updated_at: string;
    category: string | null;
    author: string | null;
    thumb_url: string | null;
    view_count: number;
    is_featured: boolean;
    is_trending: boolean;
}

interface Props {
    posts: {
        data: Row[];
        links: Array<{ url: string | null; label: string; active: boolean }>;
        total: number;
        from: number | null;
        to: number | null;
    };
    counts: Record<'all' | State | 'featured' | 'trending', number>;
    filters: { sort: string; status: string | null; q: string };
}

const TABS = [
    ['all', 'All'],
    ['published', 'Published'],
    ['scheduled', 'Scheduled'],
    ['draft', 'Drafts'],
    ['featured', 'Featured'],
    ['trending', 'Trending'],
] as const;

const SORTS = [
    ['latest', 'Newest first'],
    ['oldest', 'Oldest first'],
    ['most_viewed', 'Most read'],
    ['least_viewed', 'Least read'],
] as const;

function when(row: Row): string {
    const fmt = (iso: string) => new Date(iso).toLocaleString(undefined, { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' });
    if (row.state === 'draft') return `edited ${fmt(row.updated_at)}`;
    return row.state === 'scheduled' ? `goes live ${fmt(row.published_at!)}` : fmt(row.published_at!);
}

/** Admin → Articles: tabs by status, search, sort, and quick featured/trending switches. */
export default function Index({ posts, counts, filters }: Props) {
    const [q, setQ] = useState(filters.q);

    const go = (changes: Partial<Props['filters']>) =>
        router.get(route('posts.index'), Object.fromEntries(Object.entries({ ...filters, ...changes }).filter(([, v]) => v && v !== 'latest')), {
            preserveState: true,
            preserveScroll: true,
        });

    const search: FormEventHandler = (e) => {
        e.preventDefault();
        go({ q });
    };

    const toggle = (row: Row, what: 'Featured' | 'Trending') =>
        router.post(route(`posts.toggle${what}`, row.id), {}, { preserveScroll: true, preserveState: true });

    return (
        <AdminLayout title="Articles">
            <PageHeader
                title="Articles"
                description={`${counts.all} in all: ${counts.published} published, ${counts.scheduled} scheduled, ${counts.draft} draft${counts.draft === 1 ? '' : 's'}.`}
                actions={
                    <Link href={route('posts.create')} className={ui.btnPrimary}>
                        <Plus className="h-4 w-4" /> New article
                    </Link>
                }
            />
            <div className="space-y-5">
                <nav className="-mx-4 flex gap-1 overflow-x-auto px-4 sm:mx-0 sm:px-0" aria-label="Filter by status">
                    {TABS.map(([value, label]) => {
                        const active = (filters.status ?? 'all') === value;
                        return (
                            <button
                                key={value}
                                type="button"
                                onClick={() => go({ status: value === 'all' ? null : value })}
                                className={`shrink-0 rounded-full px-3 py-1.5 text-sm font-medium ${active ? 'bg-stone-900 text-white' : 'bg-white text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50'}`}
                            >
                                {label} <span className={active ? 'text-white/70' : 'text-stone-400'}>{counts[value]}</span>
                            </button>
                        );
                    })}
                </nav>

                <div className="flex flex-wrap gap-2">
                    <form onSubmit={search} className="relative min-w-0 flex-1" role="search">
                        <Search className="-transtone-y-1/2 pointer-events-none absolute top-1/2 left-3 h-4 w-4 text-stone-400" />
                        <input
                            type="search"
                            value={q}
                            onChange={(e) => setQ(e.target.value)}
                            placeholder="Search headlines"
                            aria-label="Search headlines"
                            className="w-full rounded-lg border border-stone-300 bg-white py-2 pr-3 pl-9 text-sm outline-none focus:border-stone-900"
                        />
                    </form>
                    <select
                        value={filters.sort}
                        onChange={(e) => go({ sort: e.target.value })}
                        aria-label="Sort"
                        className="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm"
                    >
                        {SORTS.map(([value, label]) => (
                            <option key={value} value={value}>
                                {label}
                            </option>
                        ))}
                    </select>
                </div>

                {posts.data.length === 0 ? (
                    <p className="rounded-xl border-2 border-dashed border-stone-200 p-10 text-center text-sm text-stone-600">
                        {filters.q ? `No headlines match “${filters.q}”.` : 'No articles here yet.'}
                    </p>
                ) : (
                    <ul className="divide-y divide-stone-100 overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
                        {posts.data.map((row) => (
                            <li key={row.id} className="flex items-center gap-3 p-3 sm:gap-4 sm:p-4">
                                <Link href={route('posts.edit', row.id)} className="shrink-0" tabIndex={-1}>
                                    {row.thumb_url ? (
                                        <img src={row.thumb_url} alt="" className="h-14 w-20 rounded object-cover sm:h-16 sm:w-24" />
                                    ) : (
                                        <div className="h-14 w-20 rounded bg-stone-100 sm:h-16 sm:w-24" />
                                    )}
                                </Link>
                                <div className="min-w-0 flex-1">
                                    <Link
                                        href={route('posts.edit', row.id)}
                                        className="line-clamp-2 font-semibold text-stone-900 hover:text-stone-900"
                                    >
                                        {row.title}
                                    </Link>
                                    <p className="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-stone-500">
                                        <span
                                            className={`rounded-full px-2 py-0.5 font-medium capitalize ring-1 ring-inset ${stateBadge[row.state]}`}
                                        >
                                            {row.state}
                                        </span>
                                        <span>{when(row)}</span>
                                        {row.category && <span>· {row.category}</span>}
                                        {row.author && <span className="hidden sm:inline">· {row.author}</span>}
                                        {row.state === 'published' && (
                                            <span className="inline-flex items-center gap-1">
                                                · <Eye className="h-3 w-3" /> {row.view_count.toLocaleString()}
                                            </span>
                                        )}
                                    </p>
                                </div>
                                <div className="flex shrink-0 items-center gap-1">
                                    <button
                                        type="button"
                                        onClick={() => toggle(row, 'Featured')}
                                        title={row.is_featured ? 'Remove from the front page' : 'Put on the front page'}
                                        aria-pressed={row.is_featured}
                                        className={`rounded-md p-2 ${row.is_featured ? 'text-amber-500' : 'text-stone-300 hover:text-stone-500'}`}
                                    >
                                        <Star className="h-4 w-4" fill={row.is_featured ? 'currentColor' : 'none'} />
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => toggle(row, 'Trending')}
                                        title={row.is_trending ? 'Remove from trending' : 'Mark as trending'}
                                        aria-pressed={row.is_trending}
                                        className={`rounded-md p-2 ${row.is_trending ? 'text-rose-500' : 'text-stone-300 hover:text-stone-500'}`}
                                    >
                                        <TrendingUp className="h-4 w-4" />
                                    </button>
                                    <a
                                        href={row.state === 'published' ? `/news/${row.slug}` : route('posts.preview', row.id)}
                                        target="_blank"
                                        rel="noopener"
                                        title={row.state === 'published' ? 'Open on the site' : 'Preview'}
                                        className="hidden rounded-md p-2 text-stone-400 hover:text-stone-700 sm:block"
                                    >
                                        <Eye className="h-4 w-4" />
                                    </a>
                                </div>
                            </li>
                        ))}
                    </ul>
                )}

                {posts.links.length > 3 && (
                    <nav className="flex flex-wrap items-center justify-between gap-2 text-sm" aria-label="Pages">
                        <span className="text-stone-500">
                            {posts.from}–{posts.to} of {posts.total}
                        </span>
                        <div className="flex flex-wrap gap-1">
                            {posts.links.map((link, i) =>
                                link.url ? (
                                    <Link
                                        key={i}
                                        href={link.url}
                                        preserveScroll
                                        className={`rounded-md px-3 py-1.5 ${link.active ? 'bg-stone-900 text-white' : 'bg-white ring-1 ring-stone-200 hover:bg-stone-50'}`}
                                        dangerouslySetInnerHTML={{ __html: link.label }}
                                    />
                                ) : (
                                    <span key={i} className="px-3 py-1.5 text-stone-300" dangerouslySetInnerHTML={{ __html: link.label }} />
                                ),
                            )}
                        </div>
                    </nav>
                )}
            </div>
        </AdminLayout>
    );
}
