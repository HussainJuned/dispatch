<?php

namespace App\Models;

use App\Http\Controllers\NewsController;
use App\Http\Controllers\SitemapController;
use App\Support\ArticleHtml;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Tags\HasTags;

/**
 * An article. It is public only while it is published: status "published" and a published_at
 * time that has come (a future time schedules it). Drafts are visible in the admin only.
 */
class Post extends Model implements HasMedia
{
    use HasFactory, HasTags, InteractsWithMedia, SoftDeletes;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'content',
        'highlights',
        'status',
        'published_at',
        'is_featured',
        'is_trending',
        'meta_title',
        'meta_description',
        'seo_keywords',
        'reading_time',
        'category_id',
        'user_id',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'published_at' => 'datetime',
        'last_viewed_at' => 'datetime',
        'reading_time' => 'float',
    ];

    // Only the image URLs the cards need; the rest are methods.
    protected $appends = ['card_url', 'image_url'];

    protected static function booted(): void
    {
        // Article HTML is cleaned on every save (see App\Support\ArticleHtml).
        static::saving(function (Post $post) {
            if ($post->isDirty('content')) {
                $post->content = ArticleHtml::clean($post->content);
            }
        });

        static::creating(function (Post $post) {
            $post->slug = static::uniqueSlug($post->slug ?: $post->title);
            $post->user_id ??= auth()->id();
            $post->status ??= self::STATUS_DRAFT;
        });

        // A deleted article goes to the bin (soft delete) and keeps its photo until it's purged.
        static::forceDeleting(fn (Post $post) => $post->clearMediaCollection('images'));

        // The front page and sitemap are cached; any change to an article refreshes them.
        $refresh = function () {
            cache()->forget(NewsController::HOME_CACHE);
            cache()->forget(SitemapController::CACHE);
        };
        static::saved($refresh);
        static::deleted($refresh);
    }

    /** "Hello, World!" → "hello-world", with -2, -3… when it's taken (soft-deleted posts included). */
    public static function uniqueSlug(string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'article';
        $slug = $base;
        for ($n = 2; static::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists(); $n++) {
            $slug = "{$base}-{$n}";
        }

        return $slug;
    }

    /** Only what readers may see: published, and not scheduled for later. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)->where('published_at', '<=', now());
    }

    /** Set to publish, at a time still to come. */
    public function scopeScheduled(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)->where('published_at', '>', now());
    }

    /** 'published', 'scheduled' or 'draft': what the newsroom sees. */
    public function state(): string
    {
        return match (true) {
            $this->isPublished() => 'published',
            $this->status === self::STATUS_PUBLISHED => 'scheduled',
            default => 'draft',
        };
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED && $this->published_at !== null && $this->published_at->lte(now());
    }

    /** Publish now, or at `$at` (a future time schedules it). */
    public function publish(?\DateTimeInterface $at = null): void
    {
        $this->forceFill(['status' => self::STATUS_PUBLISHED, 'published_at' => $at ?? $this->published_at ?? now()])->save();
    }

    public function unpublish(): void
    {
        $this->forceFill(['status' => self::STATUS_DRAFT])->save();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function incrementViewCount(): void
    {
        // Quietly: a page view isn't an edit, so updated_at stays as it is.
        $this->timestamps = false;
        $this->increment('view_count', 1, ['last_viewed_at' => now()]);
        $this->timestamps = true;
    }

    /**
     * Photo sizes, all WebP, made when the photo is uploaded: hero (article page), card (lists)
     * and thumb (sidebars and the admin). Every browser in use today shows WebP.
     */
    public function registerMediaConversions(?Media $media = null): void
    {
        foreach (['hero' => [1200, 675], 'card' => [640, 360], 'thumb' => [240, 160]] as $name => [$width, $height]) {
            $this->addMediaConversion($name)
                ->fit(Fit::Crop, $width, $height)
                ->format('webp')
                ->quality(80)
                ->nonQueued()
                ->performOnCollections('images');
        }
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')->singleFile();
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('images') ?: null;
    }

    /** The large photo for the article page. */
    public function getCoverImageAttribute(): ?string
    {
        return $this->getFirstMediaUrl('images', 'hero') ?: $this->image_url;
    }

    public function getCardUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('images', 'card') ?: $this->image_url;
    }

    public function getThumbUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('images', 'thumb') ?: $this->image_url;
    }

    /** "Photo: Jane Doe / CC BY 4.0", from the photo's `credit` and `licence` properties. */
    public function getPhotoCreditAttribute(): ?string
    {
        $media = $this->getFirstMedia('images');
        $credit = $media?->getCustomProperty('credit');
        if (! $credit) {
            return null;
        }
        $licence = $media->getCustomProperty('licence');

        return 'Photo: '.$credit.($licence ? ' / '.$licence : '');
    }

    /** `srcset` for a responsive <img>: the card and hero sizes. */
    public function imageSrcset(): string
    {
        return collect(['card' => 640, 'hero' => 1200])
            ->map(fn (int $width, string $name) => ($url = $this->getFirstMediaUrl('images', $name)) ? "{$url} {$width}w" : null)
            ->filter()
            ->implode(', ');
    }
}
