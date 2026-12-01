<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Response;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

/**
 * /sitemap.xml for search engines: the fixed pages, every section and every published article.
 * Built on request and cached for an hour.
 */
class SitemapController extends Controller
{
    public const CACHE = 'sitemap.xml';

    public function __invoke(): Response
    {
        $xml = cache()->remember(self::CACHE, 3600, function () {
            $sitemap = Sitemap::create()->add(Url::create(route('home'))->setPriority(1.0));

            foreach (['about', 'contact', 'privacy', 'terms'] as $page) {
                $sitemap->add(Url::create(route($page))->setPriority(0.3));
            }

            foreach (Category::ordered()->get() as $category) {
                $sitemap->add(Url::create(route('section', $category->slug))->setPriority(0.7));
            }

            Post::published()->select('slug', 'updated_at')->latest('published_at')->chunk(500, function ($posts) use ($sitemap) {
                foreach ($posts as $post) {
                    $sitemap->add(Url::create(route('article', $post->slug))->setLastModificationDate($post->updated_at)->setPriority(0.9));
                }
            });

            return $sitemap->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
