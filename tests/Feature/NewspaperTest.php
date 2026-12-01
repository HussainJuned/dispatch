<?php

use App\Mail\ContactMessage;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Mail;

// The public newspaper: readers see published articles and nothing else.

test('the front page shows published articles, not drafts or scheduled ones', function () {
    $live = Post::factory()->create(['title' => 'Live story about lighthouses']);
    Post::factory()->draft()->create(['title' => 'Draft story about harbours']);
    Post::factory()->scheduled()->create(['title' => 'Scheduled story about ferries']);

    $this->get('/')
        ->assertOk()
        ->assertSee($live->title)
        ->assertDontSee('Draft story about harbours')
        ->assertDontSee('Scheduled story about ferries');
});

test('an article is readable once published, and counts the read', function () {
    $post = Post::factory()->create(['view_count' => 3]);

    $this->get("/news/{$post->slug}")->assertOk()->assertSee($post->title);

    expect($post->fresh()->view_count)->toBe(4);
});

test('drafts and scheduled articles are not found', function () {
    $draft = Post::factory()->draft()->create();
    $scheduled = Post::factory()->scheduled()->create();

    $this->get("/news/{$draft->slug}")->assertNotFound();
    $this->get("/news/{$scheduled->slug}")->assertNotFound();
});

test('a scheduled article goes live when its time comes', function () {
    $post = Post::factory()->create(['published_at' => now()->addMinutes(10)]);
    $this->get("/news/{$post->slug}")->assertNotFound();

    $this->travel(11)->minutes();

    $this->get("/news/{$post->slug}")->assertOk();
});

test('a section lists its published articles', function () {
    $world = Category::factory()->create(['name' => 'World', 'slug' => 'world']);
    $mine = Post::factory()->for($world)->create();
    $other = Post::factory()->create();

    $this->get('/section/world')->assertOk()->assertSee($mine->title)->assertDontSee($other->title);
    $this->get('/section/nowhere')->assertNotFound();
});

test('a topic lists the articles tagged with it', function () {
    $post = Post::factory()->create();
    $post->attachTags(['Oceans']);

    $this->get('/topic/oceans')->assertOk()->assertSee($post->title);
});

test('search finds published articles by their words', function () {
    $post = Post::factory()->create(['title' => 'Coral survives the heatwave']);
    Post::factory()->draft()->create(['title' => 'Coral draft nobody should see']);

    $this->get('/search?q=coral')->assertOk()->assertSee($post->title)->assertDontSee('Coral draft nobody should see');
});

test('search treats % and _ as plain characters', function () {
    Post::factory()->create(['title' => 'An ordinary headline']);

    $this->get('/search?q=%25')->assertOk()->assertSee('No articles match');
});

test('the sitemap lists published articles only', function () {
    $live = Post::factory()->create();
    $draft = Post::factory()->draft()->create();

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml')
        ->assertSee("/news/{$live->slug}", false)
        ->assertDontSee("/news/{$draft->slug}", false);
});

test('the demo paper asks search engines to stay away', function () {
    config(['dispatch.noindex' => true]);
    $this->get('/robots.txt')->assertOk()->assertSee('User-agent: *
Disallow: /
', false)->assertSee('User-agent: LinkedInBot');
    $this->get('/')->assertSee('<meta name="robots" content="noindex">', false);

    config(['dispatch.noindex' => false]);
    $this->get('/')->assertDontSee('content="noindex"', false);
});

test('the contact form emails the newsroom', function () {
    Mail::fake();

    $this->post('/contact', [
        'name' => 'A Reader',
        'email' => 'reader@example.com',
        'subject' => 'Hello',
        'message' => 'I enjoyed the piece about the cinema.',
    ])->assertSessionHas('sent');

    Mail::assertSent(ContactMessage::class, fn ($mail) => $mail->hasReplyTo('reader@example.com'));
});

test('the contact form quietly drops messages from bots', function () {
    Mail::fake();

    $this->post('/contact', [
        'name' => 'Bot',
        'email' => 'bot@example.com',
        'subject' => 'Offer',
        'message' => 'Buy cheap things now please.',
        'website' => 'https://spam.example',
    ])->assertSessionHas('sent');

    Mail::assertNothingSent();
});

test('shared links get a preview picture: the article photo, or the front page', function () {
    $this->get('/')->assertSee('<meta property="og:image" content="'.asset('og-image.jpg').'">', false);

    $post = Post::factory()->create();
    $this->get("/news/{$post->slug}")->assertSee('og:image', false);
});
