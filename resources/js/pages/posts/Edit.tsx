import AdminLayout, { PageHeader } from '@/components/admin/AdminLayout';
import { stateBadge, ui } from '@/components/admin/ui';
import PostForm, { type Category, type EditablePost } from '@/components/posts/PostForm';
import { router } from '@inertiajs/react';
import { Trash2 } from 'lucide-react';
import { useState } from 'react';

export default function Edit({ post, categories, state }: { post: EditablePost; categories: Category[]; state: keyof typeof stateBadge }) {
    const [confirming, setConfirming] = useState(false);

    return (
        <AdminLayout title={post.title}>
            <PageHeader
                back={{ href: route('posts.index'), label: 'All articles' }}
                title="Edit article"
                description={
                    <span className={`inline-flex rounded-full px-2 py-0.5 text-xs font-medium capitalize ring-1 ring-inset ${stateBadge[state]}`}>
                        {state}
                    </span>
                }
                actions={
                    confirming ? (
                        <div className="flex items-center gap-2 text-sm">
                            <span className="text-stone-700">Delete this article?</span>
                            <button type="button" onClick={() => router.delete(route('posts.destroy', post.id))} className={ui.btnDanger}>
                                Delete
                            </button>
                            <button type="button" onClick={() => setConfirming(false)} className="rounded-lg px-3 py-1.5 hover:bg-stone-100">
                                Keep it
                            </button>
                        </div>
                    ) : (
                        <button
                            type="button"
                            onClick={() => setConfirming(true)}
                            className="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-sm font-medium text-red-700 hover:bg-red-50"
                        >
                            <Trash2 className="h-4 w-4" /> Delete
                        </button>
                    )
                }
            />
            <PostForm categories={categories} post={post} />
        </AdminLayout>
    );
}
