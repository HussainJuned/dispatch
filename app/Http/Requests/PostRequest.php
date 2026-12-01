<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The article form, for creating and editing. One set of rules for both, so they can't drift.
 */
class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        /** @var Post|null $post */
        $post = $this->route('post');

        return [
            'title' => ['required', 'string', 'max:255'],
            // Optional: made from the title when empty. Lowercase words joined by dashes.
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('posts', 'slug')->ignore($post?->id)],
            'summary' => ['nullable', 'string', 'max:600'],
            'content' => ['required', 'string'],
            'highlights' => ['nullable', 'string', 'max:510'],

            'status' => ['required', Rule::in([Post::STATUS_DRAFT, Post::STATUS_PUBLISHED])],
            // Only sent to schedule the article, so it must be in the future; empty means "now".
            'published_at' => ['nullable', 'date', 'after:now'],
            'is_featured' => ['boolean'],
            'is_trending' => ['boolean'],
            'category_id' => ['required', 'exists:categories,id'],

            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'seo_keywords' => ['nullable', 'string', 'max:500'],
            'reading_time' => ['nullable', 'numeric', 'min:0.5', 'max:999'],

            'tags' => ['nullable', 'array', 'max:15'],
            'tags.*' => ['string', 'max:50'],
            // Photos only. No SVG: an SVG can carry script, and uploads are public.
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:'.$this->maxUploadKb(), 'dimensions:max_width=6000,max_height=6000'],
        ];
    }

    /** Largest photo in kilobytes: smaller for the shared demo account. */
    private function maxUploadKb(): int
    {
        return $this->user()?->isDemo()
            ? (int) config('dispatch.demo.max_upload_kb')
            : (int) config('dispatch.max_upload_kb');
    }

    public function messages(): array
    {
        return [
            'slug.regex' => 'Use lowercase letters, numbers and dashes only, e.g. "city-council-approves-park".',
            'image.mimes' => 'Upload a JPEG, PNG or WebP photo.',
            'image.max' => 'The photo is too large: the limit is '.round($this->maxUploadKb() / 1024, 1).' MB.',
            'image.dimensions' => 'The photo is too large: at most 6000 pixels on each side.',
            'published_at.after' => 'Pick a time in the future to schedule the article.',
        ];
    }
}
