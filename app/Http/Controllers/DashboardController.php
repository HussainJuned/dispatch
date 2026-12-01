<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Inertia\Inertia;
use Inertia\Response;

/** Admin home: what's live, what's waiting, and what readers are reading. */
class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $row = fn (Post $post) => [
            'id' => $post->id,
            'title' => $post->title,
            'slug' => $post->slug,
            'state' => $post->state(),
            'category' => $post->category?->name,
            'author' => $post->author?->name,
            'published_at' => $post->published_at,
            'updated_at' => $post->updated_at,
            'view_count' => $post->view_count,
            'thumb_url' => $post->thumb_url,
        ];
        $list = fn (Builder $query, int $take = 5) => $query->with('category:id,name', 'author:id,name', 'media')->take($take)->get()->map($row);

        return Inertia::render('dashboard', [
            'stats' => [
                'published' => Post::published()->count(),
                'drafts' => Post::where('status', Post::STATUS_DRAFT)->count(),
                'scheduled' => Post::scheduled()->count(),
                'views' => (int) Post::published()->sum('view_count'),
                'publishedThisWeek' => Post::published()->where('published_at', '>=', now()->subDays(7))->count(),
                'featured' => Post::published()->where('is_featured', true)->count(),
            ],
            // Waiting: scheduled ones in the order they'll go live, then drafts last edited first.
            'scheduled' => $list(Post::scheduled()->orderBy('published_at')),
            'drafts' => $list(Post::where('status', Post::STATUS_DRAFT)->latest('updated_at')),
            'mostRead' => $list(Post::published()->where('published_at', '>=', now()->subDays(30))->orderByDesc('view_count')),
            'latest' => $list(Post::published()->latest('published_at'), 6),
            'sections' => Category::ordered()
                ->withCount(['posts as published_count' => fn (Builder $q) => $q->published()])
                ->get(['id', 'name', 'slug']),
        ]);
    }
}
