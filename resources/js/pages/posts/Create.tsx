import AdminLayout, { PageHeader } from '@/components/admin/AdminLayout';
import PostForm, { type Category } from '@/components/posts/PostForm';

export default function Create({ categories }: { categories: Category[] }) {
    return (
        <AdminLayout title="New article">
            <PageHeader
                back={{ href: route('posts.index'), label: 'All articles' }}
                title="New article"
                description="Saved as a draft until you choose to publish."
            />
            <PostForm categories={categories} />
        </AdminLayout>
    );
}
