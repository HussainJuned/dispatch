<?php

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

// The public "try the admin" account, and what keeps it usable for the next visitor.

beforeEach(function () {
    config(['dispatch.demo.enabled' => true]);
    $this->demo = User::factory()->demo()->create(['name' => 'Demo Editor', 'password' => 'try-dispatch']);
});

test('the login page offers the demo login only while the demo is on', function () {
    $this->get('/login')->assertInertia(fn ($page) => $page->where('demo.email', config('dispatch.demo.email')));

    config(['dispatch.demo.enabled' => false]);
    $this->get('/login')->assertInertia(fn ($page) => $page->where('demo', null));
});

test('every admin page knows it is the demo account', function () {
    $this->actingAs($this->demo)->get('/dashboard')->assertInertia(fn ($page) => $page->where('demo', true));
});

test('the demo account cannot change its name, email or password', function () {
    $this->actingAs($this->demo)
        ->patch('/settings/profile', ['name' => 'Taken over', 'email' => 'mine@example.com'])
        ->assertSessionHas('error');
    $this->actingAs($this->demo)
        ->put('/settings/password', ['current_password' => 'try-dispatch', 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1'])
        ->assertSessionHas('error');

    $demo = $this->demo->fresh();
    expect($demo->name)->toBe('Demo Editor')->and(Hash::check('try-dispatch', $demo->password))->toBeTrue();
});

test('other accounts can change their own details', function () {
    $editor = User::factory()->create();

    $this->actingAs($editor)->patch('/settings/profile', ['name' => 'New Name', 'email' => $editor->email])->assertSessionHasNoErrors();

    expect($editor->fresh()->name)->toBe('New Name');
});

test('the demo account has a smaller photo limit', function () {
    Storage::fake('public');
    config(['dispatch.demo.max_upload_kb' => 100]);

    $this->actingAs($this->demo)->post('/posts', [
        'title' => 'Big photo',
        'content' => '<p>Text</p>',
        'status' => 'draft',
        'category_id' => Category::factory()->create()->id,
        'image' => UploadedFile::fake()->image('big.jpg', 2000, 1200)->size(500),
    ])->assertSessionHasErrors('image');
});

test('the nightly reset refuses to run when the demo is off', function () {
    config(['dispatch.demo.enabled' => false]);

    $this->artisan('dispatch:reset-demo')->assertFailed();
});

test('make-admin creates an admin with a generated password', function () {
    $this->artisan('dispatch:make-admin', ['email' => 'Editor@Example.com'])
        ->expectsOutputToContain('Admin created: editor@example.com')
        ->assertSuccessful();

    expect(User::where('email', 'editor@example.com')->sole()->role)->toBe(User::ROLE_ADMIN);
});
