import { RichTextEditor } from '@/components/editor/RichTextEditor';
import ImageCropper from '@/components/form/ImageCropper';
import { TagInput } from '@/components/form/TagInput';
import { useForm } from '@inertiajs/react';
import { Clock, Eye, FileText, ImagePlus, Maximize2, Save, Send, Star, TrendingUp, X } from 'lucide-react';
import { FormEventHandler, ReactNode, useState } from 'react';

export interface Category {
    id: number;
    name: string;
}

/** An article as PostController::edit sends it. */
export interface EditablePost {
    id: number;
    title: string;
    slug: string;
    summary: string | null;
    content: string;
    highlights: string | null;
    status: 'draft' | 'published';
    published_at: string | null;
    is_featured: boolean;
    is_trending: boolean;
    category_id: number | null;
    meta_title: string | null;
    meta_description: string | null;
    seo_keywords: string | null;
    tags: Array<{ name: string | Record<string, string> }>;
    cover_image?: string | null;
}

type When = 'draft' | 'now' | 'later';

interface FormData {
    title: string;
    slug: string;
    summary: string;
    content: string;
    highlights: string;
    category_id: number | '';
    tags: string[];
    is_featured: boolean;
    is_trending: boolean;
    meta_title: string;
    meta_description: string;
    seo_keywords: string;
    image: File | null;
    when: When;
    /** For "later": the value of a datetime-local input, in the editor's own time zone. */
    publish_at_local: string;
}

/** ISO time → the "2026-12-03T09:30" a datetime-local input wants, in local time. */
function toLocalInput(iso: string | null): string {
    if (!iso) return '';
    const d = new Date(iso);
    const pad = (n: number) => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
}

function tagName(tag: EditablePost['tags'][number]): string {
    return typeof tag.name === 'string' ? tag.name : (Object.values(tag.name)[0] ?? '');
}

function initialWhen(post?: EditablePost): When {
    if (!post || post.status === 'draft') return 'draft';
    return post.published_at && new Date(post.published_at) > new Date() ? 'later' : 'now';
}

const label = 'mb-1 block text-sm font-semibold text-stone-800';
const input =
    'w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-stone-900 shadow-sm outline-none focus:border-stone-900 focus:ring-2 focus:ring-stone-900/10';
const card = 'rounded-xl border border-stone-200 bg-white p-4 shadow-sm sm:p-5';

function Field({ name, error, hint, children, title }: { name: string; title: string; error?: string; hint?: ReactNode; children: ReactNode }) {
    return (
        <div>
            <label htmlFor={name} className={label}>
                {title}
            </label>
            {children}
            {hint && !error && <p className="mt-1 text-xs text-stone-500">{hint}</p>}
            {error && <p className="mt-1 text-sm text-red-600">{error}</p>}
        </div>
    );
}

/**
 * The article editor, for new and existing articles. Saves through PostController, which
 * validates with PostRequest; the server makes the slug, reading time and photo sizes.
 */
export default function PostForm({ categories, post }: { categories: Category[]; post?: EditablePost }) {
    const {
        data,
        setData,
        post: submit,
        processing,
        errors,
        transform,
        isDirty,
    } = useForm<FormData>({
        title: post?.title ?? '',
        slug: post?.slug ?? '',
        summary: post?.summary ?? '',
        content: post?.content ?? '',
        highlights: post?.highlights ?? '',
        category_id: post?.category_id ?? '',
        tags: post?.tags.map(tagName) ?? [],
        is_featured: post?.is_featured ?? false,
        is_trending: post?.is_trending ?? false,
        meta_title: post?.meta_title ?? '',
        meta_description: post?.meta_description ?? '',
        seo_keywords: post?.seo_keywords ?? '',
        image: null,
        when: initialWhen(post),
        publish_at_local: initialWhen(post) === 'later' ? toLocalInput(post!.published_at) : '',
    });

    // Errors for fields the form sends but doesn't hold itself (made in transform).
    const serverErrors = errors as Partial<Record<'status' | 'published_at', string>>;
    const [preview, setPreview] = useState<string | null>(post?.cover_image ?? null);
    const [toCrop, setToCrop] = useState<string | null>(null);
    const [fullscreen, setFullscreen] = useState(false);

    const save: FormEventHandler = (e) => {
        e.preventDefault();
        transform(({ when, publish_at_local, image, ...rest }) => ({
            ...rest,
            ...(image ? { image } : {}),
            status: when === 'draft' ? 'draft' : 'published',
            // Sent as UTC so the server stores the moment the editor meant, whatever their time zone.
            // Empty for "now": the server keeps the original time of an already-live article.
            published_at: when === 'later' && publish_at_local ? new Date(publish_at_local).toISOString() : null,
            ...(post ? { _method: 'put' } : {}),
        }));
        submit(post ? route('posts.update', post.id) : route('posts.store'), { forceFormData: true, preserveScroll: true });
    };

    const pickPhoto = (file?: File) => {
        if (!file) return;
        setToCrop(URL.createObjectURL(file));
    };

    const words = data.content
        .replace(/<[^>]*>/g, ' ')
        .trim()
        .split(/\s+/)
        .filter(Boolean).length;
    const saveLabel = data.when === 'draft' ? 'Save draft' : data.when === 'later' ? 'Schedule' : post?.status === 'published' ? 'Update' : 'Publish';

    return (
        <form onSubmit={save} className="grid gap-5 lg:grid-cols-[minmax(0,1fr)_20rem]" noValidate>
            {/* The article */}
            <div className="space-y-5">
                <div className={card}>
                    <div className="space-y-4">
                        <Field name="title" title="Headline" error={errors.title}>
                            <input
                                id="title"
                                className={`${input} text-lg font-semibold`}
                                value={data.title}
                                onChange={(e) => setData('title', e.target.value)}
                                maxLength={255}
                                required
                                autoFocus={!post}
                            />
                        </Field>
                        <Field name="summary" title="Summary" error={errors.summary} hint="One or two sentences under the headline, and in lists.">
                            <textarea
                                id="summary"
                                rows={2}
                                className={input}
                                value={data.summary}
                                onChange={(e) => setData('summary', e.target.value)}
                                maxLength={600}
                            />
                        </Field>
                    </div>
                </div>

                <div className={card}>
                    <div className="mb-2 flex items-center justify-between">
                        <span className={label}>Story</span>
                        <div className="flex items-center gap-3 text-xs text-stone-500">
                            <span>about {Math.max(1, Math.ceil(words / 200))} min read</span>
                            <button type="button" onClick={() => setFullscreen(true)} className="inline-flex items-center gap-1 hover:text-stone-900">
                                <Maximize2 className="h-3.5 w-3.5" /> Full screen
                            </button>
                        </div>
                    </div>
                    <RichTextEditor content={data.content} onChange={(html) => setData('content', html)} placeholder="Write the story…" />
                    {errors.content && <p className="mt-1 text-sm text-red-600">{errors.content}</p>}
                </div>

                <div className={card}>
                    <Field
                        name="highlights"
                        title="Key points"
                        error={errors.highlights}
                        hint="Optional. One point per line, shown in a box above the story."
                    >
                        <textarea
                            id="highlights"
                            rows={3}
                            className={input}
                            value={data.highlights}
                            onChange={(e) => setData('highlights', e.target.value)}
                            maxLength={510}
                        />
                    </Field>
                </div>

                <details className={card}>
                    <summary className="cursor-pointer text-sm font-semibold text-stone-800">Search engines and link</summary>
                    <div className="mt-4 space-y-4">
                        <Field
                            name="slug"
                            title="Link"
                            error={errors.slug}
                            hint={<>Made from the headline when empty. Changing it breaks old links to the article.</>}
                        >
                            <div className="flex items-center rounded-lg border border-stone-300 bg-stone-50 pl-3 text-sm text-stone-500 focus-within:border-stone-900">
                                /news/
                                <input
                                    id="slug"
                                    className="min-w-0 flex-1 rounded-r-lg bg-white px-2 py-2 text-stone-900 outline-none"
                                    value={data.slug}
                                    onChange={(e) => setData('slug', e.target.value.toLowerCase().replace(/[^a-z0-9-]+/g, '-'))}
                                    placeholder="from-the-headline"
                                />
                            </div>
                        </Field>
                        <Field
                            name="meta_title"
                            title="Title for search results"
                            error={errors.meta_title}
                            hint={`${data.meta_title.length}/160 · the headline when empty`}
                        >
                            <input
                                id="meta_title"
                                className={input}
                                value={data.meta_title}
                                onChange={(e) => setData('meta_title', e.target.value)}
                                maxLength={160}
                            />
                        </Field>
                        <Field
                            name="meta_description"
                            title="Description for search results"
                            error={errors.meta_description}
                            hint={`${data.meta_description.length}/160 · the summary when empty`}
                        >
                            <textarea
                                id="meta_description"
                                rows={2}
                                className={input}
                                value={data.meta_description}
                                onChange={(e) => setData('meta_description', e.target.value)}
                                maxLength={160}
                            />
                        </Field>
                        <Field name="seo_keywords" title="Keywords" error={errors.seo_keywords} hint="Separated by commas.">
                            <input
                                id="seo_keywords"
                                className={input}
                                value={data.seo_keywords}
                                onChange={(e) => setData('seo_keywords', e.target.value)}
                            />
                        </Field>
                    </div>
                </details>
            </div>

            {/* Publishing */}
            <aside className="space-y-5 lg:sticky lg:top-4 lg:self-start">
                <div className={card}>
                    <h2 className={label}>Publishing</h2>
                    <div className="mt-2 space-y-2">
                        {(
                            [
                                ['draft', FileText, 'Draft', 'Only the newsroom can see it'],
                                ['now', Send, post?.status === 'published' && !isFuture(post) ? 'Published' : 'Publish now', 'Readers can see it'],
                                ['later', Clock, 'Schedule', 'Publishes on its own at a set time'],
                            ] as const
                        ).map(([value, Icon, title, hint]) => (
                            <label
                                key={value}
                                className={`flex cursor-pointer items-start gap-3 rounded-lg border p-3 ${data.when === value ? 'border-stone-900 bg-stone-100' : 'border-stone-200 hover:border-stone-300'}`}
                            >
                                <input
                                    type="radio"
                                    name="when"
                                    value={value}
                                    checked={data.when === value}
                                    onChange={() => setData('when', value)}
                                    className="sr-only"
                                />
                                <Icon className={`mt-0.5 h-4 w-4 ${data.when === value ? 'text-stone-900' : 'text-stone-400'}`} />
                                <span>
                                    <span className="block text-sm font-semibold text-stone-900">{title}</span>
                                    <span className="block text-xs text-stone-500">{hint}</span>
                                </span>
                            </label>
                        ))}
                    </div>
                    {data.when === 'later' && (
                        <div className="mt-3">
                            <input
                                type="datetime-local"
                                aria-label="Publish at"
                                className={input}
                                value={data.publish_at_local}
                                min={toLocalInput(new Date().toISOString())}
                                onChange={(e) => setData('publish_at_local', e.target.value)}
                                required
                            />
                            {serverErrors.published_at && <p className="mt-1 text-sm text-red-600">{serverErrors.published_at}</p>}
                        </div>
                    )}
                    {serverErrors.status && <p className="mt-1 text-sm text-red-600">{serverErrors.status}</p>}

                    <button
                        type="submit"
                        disabled={processing}
                        className="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-stone-900 px-4 py-2.5 font-semibold text-white shadow-sm hover:bg-stone-700 disabled:opacity-60"
                    >
                        <Save className="h-4 w-4" />
                        {processing ? 'Saving…' : saveLabel}
                    </button>
                    {post && (
                        <a
                            href={route('posts.preview', post.id)}
                            target="_blank"
                            rel="noopener"
                            className="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50"
                        >
                            <Eye className="h-4 w-4" /> Preview{isDirty ? ' (last saved version)' : ''}
                        </a>
                    )}
                </div>

                <div className={card}>
                    <Field name="category_id" title="Section" error={errors.category_id}>
                        <select
                            id="category_id"
                            className={input}
                            value={data.category_id}
                            onChange={(e) => setData('category_id', e.target.value ? Number(e.target.value) : '')}
                            required
                        >
                            <option value="">Choose a section…</option>
                            {categories.map((c) => (
                                <option key={c.id} value={c.id}>
                                    {c.name}
                                </option>
                            ))}
                        </select>
                    </Field>
                    <div className="mt-4">
                        <span className={label}>Topics</span>
                        <TagInput
                            tags={data.tags}
                            onChange={(tags) => setData('tags', tags)}
                            placeholder="Type a topic, press Enter"
                            error={errors.tags}
                        />
                    </div>
                    <div className="mt-4 space-y-2">
                        <label className="flex items-center gap-2 text-sm">
                            <input
                                type="checkbox"
                                checked={data.is_featured}
                                onChange={(e) => setData('is_featured', e.target.checked)}
                                className="h-4 w-4 rounded"
                            />
                            <Star className="h-4 w-4 text-amber-500" /> On the front page (featured)
                        </label>
                        <label className="flex items-center gap-2 text-sm">
                            <input
                                type="checkbox"
                                checked={data.is_trending}
                                onChange={(e) => setData('is_trending', e.target.checked)}
                                className="h-4 w-4 rounded"
                            />
                            <TrendingUp className="h-4 w-4 text-rose-500" /> Trending
                        </label>
                    </div>
                </div>

                <div className={card}>
                    <span className={label}>Photo</span>
                    {preview ? (
                        <div className="relative">
                            <img src={preview} alt="" className="aspect-video w-full rounded-lg object-cover" />
                            <label className="absolute right-2 bottom-2 cursor-pointer rounded-md bg-white/90 px-2 py-1 text-xs font-semibold shadow hover:bg-white">
                                Replace
                                <input
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                    className="sr-only"
                                    onChange={(e) => pickPhoto(e.target.files?.[0])}
                                />
                            </label>
                        </div>
                    ) : (
                        <label className="flex aspect-video cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border-2 border-dashed border-stone-300 text-sm text-stone-500 hover:border-stone-500 hover:text-stone-900">
                            <ImagePlus className="h-6 w-6" />
                            Add a photo (JPEG, PNG or WebP)
                            <input
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                className="sr-only"
                                onChange={(e) => pickPhoto(e.target.files?.[0])}
                            />
                        </label>
                    )}
                    {errors.image && <p className="mt-1 text-sm text-red-600">{errors.image}</p>}
                </div>
            </aside>

            {toCrop && (
                <ImageCropper
                    image={toCrop}
                    aspectRatio={16 / 9}
                    onCancel={() => setToCrop(null)}
                    onCropComplete={(blob, url) => {
                        setData('image', new File([blob], 'photo.jpg', { type: blob.type || 'image/jpeg' }));
                        setPreview(url);
                        setToCrop(null);
                    }}
                />
            )}

            {fullscreen && (
                <div className="fixed inset-0 z-50 flex flex-col bg-white">
                    <div className="flex items-center justify-between border-b border-stone-200 px-4 py-2">
                        <span className="truncate font-semibold">{data.title || 'Untitled'}</span>
                        <button
                            type="button"
                            onClick={() => setFullscreen(false)}
                            className="inline-flex items-center gap-1 rounded-md px-2 py-1 text-sm hover:bg-stone-100"
                        >
                            <X className="h-4 w-4" /> Close
                        </button>
                    </div>
                    <div className="mx-auto w-full max-w-3xl flex-1 overflow-auto p-4">
                        <RichTextEditor content={data.content} onChange={(html) => setData('content', html)} isFullscreen />
                    </div>
                </div>
            )}
        </form>
    );
}

function isFuture(post?: EditablePost): boolean {
    return !!post?.published_at && new Date(post.published_at) > new Date();
}
