<?php

namespace App\Http\Controllers;

use App\Helpers\ReadingTimeHelper;
use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Admin → Articles: the list, the editor, publishing, and the featured / trending flags.
 */
class PostController extends Controller
{
    /** Sort options for the list, by the value in ?sort=. */
    private const SORTS = ['latest', 'oldest', 'most_viewed', 'least_viewed'];

    /** Tabs of the list, by the value in ?status=. */
    private const STATUSES = ['published', 'scheduled', 'draft', 'featured', 'trending'];

    public function index(Request $request): Response
    {
        $sort = in_array($request->query('sort'), self::SORTS, true) ? $request->query('sort') : 'latest';
        $status = in_array($request->query('status'), self::STATUSES, true) ? $request->query('status') : null;
        $search = trim((string) $request->query('q'));

        $posts = Post::with('category:id,name', 'media', 'author:id,name')
            ->tap(fn ($q) => $this->filterStatus($q, $status))
            ->when($search !== '', fn ($q) => $q->where('title', 'like', '%'.addcslashes($search, '%_\\').'%'))
            ->tap(fn ($q) => match ($sort) {
                'oldest' => $q->oldest(),
                'most_viewed' => $q->orderByDesc('view_count'),
                'least_viewed' => $q->orderBy('view_count'),
                default => $q->latest(),
            })
            ->paginate(20)
            ->withQueryString()
            ->through(fn (Post $post) => [
                'id' => $post->id,
                'title' => $post->title,
                'slug' => $post->slug,
                'state' => $post->state(),
                'published_at' => $post->published_at,
                'updated_at' => $post->updated_at,
                'category' => $post->category?->name,
                'author' => $post->author?->name,
                'thumb_url' => $post->thumb_url,
                'view_count' => $post->view_count,
                'is_featured' => $post->is_featured,
                'is_trending' => $post->is_trending,
            ]);

        $counts = collect(self::STATUSES)->mapWithKeys(fn ($s) => [$s => $this->filterStatus(Post::query(), $s)->count()])
            ->put('all', Post::count());

        return Inertia::render('posts/Index', [
            'posts' => $posts,
            'counts' => $counts,
            'filters' => ['sort' => $sort, 'status' => $status, 'q' => $search],
        ]);
    }

    private function filterStatus($query, ?string $status)
    {
        return match ($status) {
            'draft' => $query->where('status', Post::STATUS_DRAFT),
            'published' => $query->published(),
            'scheduled' => $query->scheduled(),
            'featured' => $query->where('is_featured', true),
            'trending' => $query->where('is_trending', true),
            default => $query,
        };
    }

    public function create(): Response
    {
        return Inertia::render('posts/Create', [
            'categories' => Category::orderBy('position')->get(['id', 'name']),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $post = Post::create($this->attributes($request));
        $this->saveTagsAndImage($post, $request);

        return redirect()->route('posts.edit', $post)->with('success', match (true) {
            $post->isPublished() => 'Article published.',
            $post->status === Post::STATUS_PUBLISHED => 'Article scheduled.',
            default => 'Draft saved.',
        });
    }

    public function edit(Post $post): Response
    {
        $post->load('tags', 'media')->append('cover_image');

        return Inertia::render('posts/Edit', [
            'post' => $post,
            'state' => $post->state(),
            'categories' => Category::orderBy('position')->get(['id', 'name']),
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $post->update($this->attributes($request, $post));
        $this->saveTagsAndImage($post, $request);

        return back()->with('success', match (true) {
            $post->isPublished() => 'Saved. The article is live.',
            $post->status === Post::STATUS_PUBLISHED => 'Saved. The article is scheduled.',
            default => 'Draft saved.',
        });
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Article deleted.');
    }

    public function publish(Post $post): RedirectResponse
    {
        $post->publish();

        return back()->with('success', $post->isPublished() ? 'Article published.' : 'Article scheduled.');
    }

    public function unpublish(Post $post): RedirectResponse
    {
        $post->unpublish();

        return back()->with('success', 'Article moved back to drafts.');
    }

    /** The article as readers will see it, drafts included, marked as a preview and not indexed. */
    public function preview(Post $post, NewsController $news): View
    {
        return $news->articleView($post, preview: true);
    }

    public function toggleTrending(Post $post): RedirectResponse
    {
        $post->update(['is_trending' => ! $post->is_trending]);

        return back()->with('success', $post->is_trending ? 'Marked as trending.' : 'Removed from trending.');
    }

    public function toggleFeatured(Post $post): RedirectResponse
    {
        $post->update(['is_featured' => ! $post->is_featured]);

        return back()->with('success', $post->is_featured ? 'Marked as featured.' : 'Removed from featured.');
    }

    /**
     * The validated form as model attributes: a unique slug (the given one, or one from the
     * title), the reading time when it's left empty, and a publish time when publishing without
     * one. An existing article keeps its slug unless the editor changes it, so links stay valid.
     */
    private function attributes(PostRequest $request, ?Post $post = null): array
    {
        $data = Arr::except($request->validated(), ['tags', 'image']);

        $wanted = $data['slug'] ?? null;
        $data['slug'] = match (true) {
            $post === null => Post::uniqueSlug($wanted ?: $data['title']),
            filled($wanted) && $wanted !== $post->slug => Post::uniqueSlug($wanted, $post->id),
            default => $post->slug,
        };

        $data['reading_time'] ??= ReadingTimeHelper::calculate($data['content']);

        // Publishing "now": an article that is already live keeps its original time; otherwise now.
        if ($data['status'] === Post::STATUS_PUBLISHED && empty($data['published_at'])) {
            $data['published_at'] = $post?->isPublished() ? $post->published_at : now();
        }

        return $data;
    }

    private function saveTagsAndImage(Post $post, PostRequest $request): void
    {
        $post->syncTags($request->validated('tags') ?? []);

        if ($request->hasFile('image')) {
            $post->addMediaFromRequest('image')->toMediaCollection('images'); // single-file collection: replaces the old one
        }
    }
}
