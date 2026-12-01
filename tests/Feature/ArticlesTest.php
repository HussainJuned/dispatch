<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

// The newsroom: writing, scheduling and publishing articles.

beforeEach(function () {
    $this->editor = User::factory()->create();
    $this->section = Category::factory()->create();
});

function article(array $overrides = []): array
{
    return [
        'title' => 'City council approves the new park',
        'content' => '<p>The council voted on Tuesday.</p>',
        'status' => 'draft',
        'category_id' => test()->section->id,
        ...$overrides,
    ];
}

test('guests are sent to the login page', function () {
    $this->get('/posts')->assertRedirect('/login');
    $this->post('/posts', article())->assertRedirect('/login');
});

test('a new article is a draft until it is published', function () {
    $this->actingAs($this->editor)->post('/posts', article())->assertSessionHasNoErrors();

    $post = Post::sole();
    expect($post->state())->toBe('draft')
        ->and($post->slug)->toBe('city-council-approves-the-new-park')
        ->and($post->author->is($this->editor))->toBeTrue()
        ->and($post->reading_time)->toBe(0.5);
    $this->get("/news/{$post->slug}")->assertNotFound();
});

test('publishing now makes it public straight away', function () {
    $this->actingAs($this->editor)->post('/posts', article(['status' => 'published']));

    $post = Post::sole();
    expect($post->state())->toBe('published');
    $this->get("/news/{$post->slug}")->assertOk();
});

test('an article can be scheduled for later', function () {
    $at = now()->addDays(2)->startOfMinute();
    $this->actingAs($this->editor)->post('/posts', article(['status' => 'published', 'published_at' => $at->toIso8601String()]));

    $post = Post::sole();
    expect($post->state())->toBe('scheduled')->and($post->published_at->equalTo($at))->toBeTrue();
});

test('it cannot be scheduled in the past', function () {
    $this->actingAs($this->editor)
        ->post('/posts', article(['status' => 'published', 'published_at' => now()->subDay()->toIso8601String()]))
        ->assertSessionHasErrors('published_at');
});

test('slugs stay unique', function () {
    Post::factory()->create(['slug' => 'city-council-approves-the-new-park']);

    $this->actingAs($this->editor)->post('/posts', article());

    expect(Post::latest('id')->first()->slug)->toBe('city-council-approves-the-new-park-2');
});

test('unsafe HTML is removed from the story', function () {
    $this->actingAs($this->editor)->post('/posts', article([
        'content' => '<p onclick="steal()">Hi <a href="javascript:alert(1)">x</a></p><script>alert(1)</script><iframe src="//evil"></iframe>',
    ]));

    $html = Post::sole()->content;
    expect($html)->not->toContain('<script')
        ->not->toContain('onclick')
        ->not->toContain('javascript:')
        ->not->toContain('<iframe')
        ->toContain('<p>Hi');
});

test('editing a live article keeps its link and its first publish time', function () {
    $post = Post::factory()->create(['slug' => 'the-original-link', 'published_at' => now()->subDays(3)]);
    $first = $post->published_at;

    $this->actingAs($this->editor)
        ->put("/posts/{$post->id}", article(['title' => 'A better headline', 'status' => 'published']))
        ->assertSessionHasNoErrors();

    $post->refresh();
    expect($post->title)->toBe('A better headline')
        ->and($post->slug)->toBe('the-original-link')
        ->and($post->published_at->equalTo($first))->toBeTrue();
});

test('moving an article back to drafts takes it off the site', function () {
    $post = Post::factory()->create();

    $this->actingAs($this->editor)->put("/posts/{$post->id}", article(['title' => $post->title]));

    $this->get("/news/{$post->slug}")->assertNotFound();
});

test('a draft can be previewed by the newsroom, not by readers', function () {
    $post = Post::factory()->draft()->create();

    $this->actingAs($this->editor)->get("/posts/{$post->id}/preview")
        ->assertOk()
        ->assertSee($post->title)
        ->assertSee('noindex', false);

    auth()->logout();
    $this->get("/posts/{$post->id}/preview")->assertRedirect('/login');
});

test('a photo is stored with its web sizes', function () {
    Storage::fake('public');

    $this->actingAs($this->editor)->post('/posts', article([
        'image' => UploadedFile::fake()->image('harbour.jpg', 1600, 900),
    ]))->assertSessionHasNoErrors();

    $media = Post::sole()->getFirstMedia('images');
    expect($media)->not->toBeNull()
        ->and($media->hasGeneratedConversion('hero'))->toBeTrue()
        ->and($media->hasGeneratedConversion('card'))->toBeTrue()
        ->and($media->hasGeneratedConversion('thumb'))->toBeTrue();
});

test('only photos can be uploaded, not SVG', function () {
    $this->actingAs($this->editor)->post('/posts', article([
        'image' => UploadedFile::fake()->createWithContent('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
    ]))->assertSessionHasErrors('image');
});

test('featured and trending can be switched from the list', function () {
    $post = Post::factory()->create();

    $this->actingAs($this->editor)->post("/posts/{$post->id}/toggle-featured");
    $this->actingAs($this->editor)->post("/posts/{$post->id}/toggle-trending");

    expect($post->fresh())->is_featured->toBeTrue()->is_trending->toBeTrue();
});

test('deleting an article takes it off the site', function () {
    $post = Post::factory()->create();

    $this->actingAs($this->editor)->delete("/posts/{$post->id}")->assertRedirect('/posts');

    expect(Post::count())->toBe(0)->and(Post::withTrashed()->count())->toBe(1);
    $this->get("/news/{$post->slug}")->assertNotFound();
});

test('the list filters by status', function () {
    Post::factory()->create(['title' => 'Live one']);
    Post::factory()->draft()->create(['title' => 'Draft one']);

    $this->actingAs($this->editor)->get('/posts?status=draft')
        ->assertInertia(fn ($page) => $page
            ->component('posts/Index')
            ->has('posts.data', 1)
            ->where('posts.data.0.title', 'Draft one')
            ->where('counts.all', 2));
});
