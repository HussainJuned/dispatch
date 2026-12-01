<?php

namespace Database\Seeders;

use App\Helpers\ReadingTimeHelper;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * The demo articles from content/articles.php, each with its photo from photos/ and the photo's
 * credit from photos/credits.json. Publish times are counted back from now, so the paper always
 * looks current after a reset.
 */
class PostSeeder extends Seeder
{
    public function run(): void
    {
        $articles = require __DIR__.'/content/articles.php';
        $credits = json_decode(file_get_contents(__DIR__.'/photos/credits.json'), true);
        $sections = Category::pluck('id', 'slug');
        $authors = User::whereIn('email', array_map(fn ($key) => "{$key}@dispatch.test", array_keys(UserSeeder::REPORTERS)))
            ->pluck('id', 'email');

        mt_srand(2026); // the same view counts on every reset

        foreach ($articles as $article) {
            $status = $article['status'] ?? 'published';
            $publishedAt = $status === 'draft' ? null : now()->subHours($article['hours'])->subMinutes(mt_rand(0, 50));

            $post = Post::create([
                'title' => $article['title'],
                'summary' => $article['summary'],
                'content' => trim($article['content']),
                'highlights' => $article['highlights'] ?? null,
                'status' => $status === 'draft' ? Post::STATUS_DRAFT : Post::STATUS_PUBLISHED,
                'published_at' => $publishedAt,
                'is_featured' => $article['featured'] ?? false,
                'is_trending' => $article['trending'] ?? false,
                'reading_time' => ReadingTimeHelper::calculate($article['content']),
                'category_id' => $sections[$article['section']],
                'user_id' => $authors["{$article['author']}@dispatch.test"],
            ]);

            // Older articles have been read more; drafts and scheduled ones not at all.
            if ($post->isPublished()) {
                $post->forceFill(['view_count' => (int) (mt_rand(40, 160) * sqrt(max(1, $article['hours'])))])->saveQuietly();
            }
            if ($status === 'draft') {
                $post->forceFill(['created_at' => now()->subHours(6), 'updated_at' => now()->subHours(1)])->saveQuietly();
            } elseif ($publishedAt) {
                $post->forceFill(['created_at' => $publishedAt->copy()->subHours(2), 'updated_at' => $publishedAt])->saveQuietly();
            }

            $post->attachTags($article['tags'] ?? []);

            $photo = __DIR__."/photos/{$article['photo']}.jpg";
            $credit = $credits[$article['photo']] ?? null;
            $post->addMedia($photo)
                ->preservingOriginal()
                ->withCustomProperties($credit ? [
                    'credit' => "{$credit['author']} / Wikimedia Commons",
                    'licence' => $credit['licence'],
                    'source' => $credit['source'],
                ] : [])
                ->toMediaCollection('images');
        }
    }
}
