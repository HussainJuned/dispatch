<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Spatie\Tags\Tag;

/**
 * The public newspaper: the front page, sections, tags, search and articles. Readers only ever
 * see published articles (Post::published()); drafts are reachable through the admin preview.
 */
class NewsController extends Controller
{
    /** Cache key for the front page; cleared whenever an article changes (see Post::booted). */
    public const HOME_CACHE = 'news.home';

    public function home(): View
    {
        $data = cache()->remember(self::HOME_CACHE, 300, function () {
            $featured = $this->listing()->where('is_featured', true)->take(4)->get();
            $lead = $featured->shift() ?? $this->listing()->first();
            $shown = collect([$lead?->id])->merge($featured->pluck('id'))->filter();

            // Under the featured row: what editors marked trending, topped up with the newest
            // so the block is always full.
            $trending = $this->listing()->where('is_trending', true)->whereNotIn('id', $shown)->take(4)->get();
            $trending = $trending->concat($this->listing()->whereNotIn('id', $shown->merge($trending->pluck('id')))->take(4 - $trending->count())->get());
            $shown = $shown->merge($trending->pluck('id'));

            $sections = Category::ordered()->get()->map(fn (Category $section) => [
                'section' => $section,
                'posts' => $this->listing()->where('category_id', $section->id)->take(4)->get(),
            ])->filter(fn ($block) => $block['posts']->isNotEmpty())->values();

            return [
                'lead' => $lead,
                'featured' => $featured,
                'trending' => $trending,
                'latest' => $this->listing()->whereNotIn('id', $shown)->take(5)->get(),
                'sections' => $sections,
            ];
        });

        return view('news.home', $data + ['mostRead' => $this->mostRead()]);
    }

    public function section(string $slug): View
    {
        $section = Category::where('slug', $slug)->firstOrFail();

        return view('news.listing', [
            'heading' => $section->name,
            'description' => $section->description,
            'section' => $section,
            'posts' => $this->listing()->where('category_id', $section->id)->paginate(12),
            'mostRead' => $this->mostRead($section),
        ]);
    }

    public function tag(string $slug): View
    {
        $tag = Tag::where('slug->'.app()->getLocale(), $slug)->firstOrFail();

        return view('news.listing', [
            'heading' => $tag->name,
            'kicker' => 'Topic',
            'posts' => $this->listing()->withAnyTags([$tag])->paginate(12),
            'mostRead' => $this->mostRead(),
        ]);
    }

    public function search(Request $request): View
    {
        $q = trim(mb_substr((string) $request->query('q'), 0, 100));
        $like = '%'.addcslashes($q, '%_\\').'%';

        return view('news.search', [
            'q' => $q,
            'posts' => $q === '' ? null : $this->listing()
                ->where(fn (Builder $w) => $w->where('title', 'like', $like)->orWhere('summary', 'like', $like)->orWhere('content', 'like', $like))
                ->paginate(12)
                ->withQueryString(),
        ]);
    }

    public function article(string $slug): View
    {
        $post = Post::published()->where('slug', $slug)->with('category', 'author:id,name', 'tags', 'media')->firstOrFail();
        $post->incrementViewCount();

        return $this->articleView($post);
    }

    /** The article page as readers will see it, for the admin preview (drafts included). */
    public function articleView(Post $post, bool $preview = false): View
    {
        $post->loadMissing('category', 'author:id,name', 'tags', 'media');

        $related = $this->listing()
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->take(3)
            ->get();

        return view('news.article', [
            'post' => $post,
            'related' => $related,
            'mostRead' => $this->mostRead(),
            'preview' => $preview,
        ]);
    }

    /** Published articles, newest first, with what a card shows. */
    private function listing(): Builder
    {
        return Post::published()
            ->with('category:id,name,slug', 'author:id,name', 'media')
            ->latest('published_at');
    }

    /** The most-read articles of the last 30 days (in one section, if given). */
    private function mostRead(?Category $section = null): Collection
    {
        $key = 'news.most-read.'.($section->id ?? 'all');

        return cache()->remember($key, 600, fn () => $this->listing()
            ->reorder()
            ->when($section, fn (Builder $q) => $q->where('category_id', $section->id))
            ->where('published_at', '>=', now()->subDays(30))
            ->orderByDesc('view_count')
            ->take(5)
            ->get());
    }
}
