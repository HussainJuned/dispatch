@extends('news.layout')

@section('title', $post->meta_title ?: $post->title)
@section('description', (string) ($post->meta_description ?: $post->summary))
@section('canonical', route('article', $post->slug))
@if ($preview)
    @section('noindex', '1')
@endif

@push('meta')
    <meta property="og:type" content="article">
    @if ($post->cover_image)
        <meta property="og:image" content="{{ $post->cover_image }}">
    @endif
    @if ($post->published_at)
        <meta property="article:published_time" content="{{ $post->published_at->toIso8601String() }}">
    @endif
    @php
        $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $post->title,
        'description' => $post->summary,
        'image' => array_values(array_filter([$post->cover_image])),
        'datePublished' => $post->published_at?->toIso8601String(),
        'dateModified' => $post->updated_at?->toIso8601String(),
        'author' => $post->author ? [['@type' => 'Person', 'name' => $post->author->name]] : [],
        'publisher' => ['@type' => 'Organization', 'name' => config('dispatch.site_name')],
        'articleSection' => $post->category?->name,
        'mainEntityOfPage' => route('article', $post->slug),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('banner')
    @if ($preview)
        <div class="sticky top-0 z-10 bg-amber-300 px-4 py-2 text-center text-sm font-semibold text-ink">
            Preview: {{ $post->isPublished() ? 'this article is live.' : ($post->status === 'published' ? 'scheduled for '.$post->published_at->format('j F Y, H:i').'.' : 'a draft; readers can’t see it yet.') }}
            <a href="{{ route('posts.edit', $post) }}" class="ml-2 underline">Back to the editor</a>
        </div>
    @endif
@endsection

@section('content')
    <article class="mx-auto max-w-3xl">
        <header>
            @if ($post->category)
                <a href="{{ route('section', $post->category->slug) }}" class="kicker hover:underline">{{ $post->category->name }}</a>
            @endif
            <h1 class="headline mt-2 text-4xl leading-[1.1] sm:text-5xl">{{ $post->title }}</h1>
            @if ($post->summary)
                <p class="mt-4 font-serif text-xl leading-relaxed text-muted">{{ $post->summary }}</p>
            @endif
            <p class="meta mt-5 flex flex-wrap gap-x-3 gap-y-1 border-y border-rule py-3 text-sm">
                @if ($post->author)
                    <span>By <strong class="font-semibold text-ink">{{ $post->author->name }}</strong></span>
                @endif
                @if ($post->published_at)
                    <time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('j F Y, H:i') }}</time>
                @endif
                @if ($post->reading_time)
                    <span>{{ \App\Helpers\ReadingTimeHelper::format($post->reading_time) }}</span>
                @endif
            </p>
        </header>

        @if ($post->cover_image)
            <figure class="-mx-4 mt-6 sm:mx-0">
                <img src="{{ $post->cover_image }}" srcset="{{ $post->imageSrcset() }}" sizes="(min-width: 768px) 768px, 100vw"
                     alt="" width="1200" height="675" fetchpriority="high" class="aspect-video h-auto w-full bg-tint object-cover">
                @if ($post->photo_credit)
                    <figcaption class="meta mt-2 px-4 sm:px-0">{{ $post->photo_credit }}</figcaption>
                @endif
            </figure>
        @endif

        @php($highlights = array_filter(array_map('trim', preg_split('/\R/', (string) $post->highlights))))
        @if ($highlights)
            <aside class="mt-8 border-l-4 border-ink bg-tint px-5 py-4" aria-label="Key points">
                <h2 class="text-xs font-bold tracking-[0.12em] uppercase">Key points</h2>
                <ul class="mt-2 list-disc space-y-1 pl-5 text-[0.95rem]">
                    @foreach ($highlights as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>
            </aside>
        @endif

        {{-- Cleaned of anything unsafe when it was saved (App\Support\ArticleHtml). --}}
        <div class="story mt-8">{!! $post->content !!}</div>

        @if ($post->tags->isNotEmpty())
            <ul class="mt-10 flex flex-wrap gap-2 border-t border-rule pt-5" aria-label="Topics">
                @foreach ($post->tags as $tag)
                    <li><a href="{{ route('tag', $tag->slug) }}" class="inline-block border border-rule px-3 py-1 text-sm hover:border-ink">{{ $tag->name }}</a></li>
                @endforeach
            </ul>
        @endif
    </article>

    <div class="mx-auto mt-14 grid max-w-6xl gap-10 lg:grid-cols-[1fr_18rem]">
        @if ($related->isNotEmpty())
            <section aria-labelledby="related">
                <h2 id="related" class="section-title">More in {{ $post->category->name }}</h2>
                <div class="mt-5 grid gap-8 sm:grid-cols-3">
                    @foreach ($related as $item)
                        @include('news.partials.card', ['post' => $item, 'showSection' => false])
                    @endforeach
                </div>
            </section>
        @endif
        <aside>@include('news.partials.most-read')</aside>
    </div>
@endsection
