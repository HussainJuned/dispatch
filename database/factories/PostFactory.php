<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Articles for tests. Published an hour ago unless a state says otherwise.
 *
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => rtrim(fake()->sentence(6), '.'),
            'summary' => fake()->sentence(15),
            'content' => '<p>'.implode('</p><p>', fake()->paragraphs(4)).'</p>',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subHour(),
            'category_id' => Category::factory(),
            'user_id' => User::factory(),
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => Post::STATUS_DRAFT, 'published_at' => null]);
    }

    public function scheduled(): static
    {
        return $this->state(['status' => Post::STATUS_PUBLISHED, 'published_at' => now()->addDay()]);
    }
}
