<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Articles. A post is public only when its status is "published" and its published_at time
     * has come (a future time schedules it). Everything else is visible in the admin only.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();

            // Content
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->text('summary')->nullable();
            $table->longText('content');
            $table->string('highlights', 510)->nullable()->comment('One short line per key point, shown above the article');

            // Publishing
            $table->string('status', 20)->default('draft')->comment('draft or published');
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_trending')->default(false);

            // Search engines
            $table->string('meta_title', 160)->nullable();
            $table->string('meta_description', 160)->nullable();
            $table->text('seo_keywords')->nullable();

            // Reading and stats
            $table->decimal('reading_time', 5, 1)->nullable()->comment('Minutes');
            $table->unsignedBigInteger('view_count')->default(0);
            $table->timestamp('last_viewed_at')->nullable();

            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->comment('Author');

            $table->timestamps();
            $table->softDeletes();

            // The public pages ask for published posts, newest first, by section, featured or
            // trending, and the most read.
            $table->index(['status', 'published_at']);
            $table->index(['category_id', 'status', 'published_at']);
            $table->index(['is_featured', 'published_at']);
            $table->index(['is_trending', 'published_at']);
            $table->index('view_count');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
