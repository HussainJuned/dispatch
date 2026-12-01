<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A section of the paper (World, Business…). `position` sets the order in the menu. */
class Category extends Model
{
    use HasFactory;

    public const MENU_CACHE = 'news.sections';

    protected static function booted(): void
    {
        static::saved(fn () => cache()->forget(self::MENU_CACHE));
        static::deleted(fn () => cache()->forget(self::MENU_CACHE));
    }

    protected $fillable = ['name', 'slug', 'description', 'position'];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('name');
    }
}
