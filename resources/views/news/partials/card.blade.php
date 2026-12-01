{{--
    One article in a list. $size: 'lead' (the front page's top story), 'card' (photo above),
    'row' (photo beside, for long lists), 'compact' (small photo beside, for tight blocks)
    or 'text' (headline only).
--}}
@php
    $size ??= 'card';
    $url = route('article', $post->slug);
    $showSection ??= true;
    // Lists that need to stay light (the front page's lower blocks) leave the summary out.
    $showSummary ??= ! in_array($size, ['text', 'compact']);
@endphp
<article @class([
    'group',
    'grid gap-5 md:grid-cols-[3fr_2fr] md:items-center' => $size === 'lead',
    'grid grid-cols-[1fr_7rem] gap-4 sm:grid-cols-[1fr_12rem]' => $size === 'row',
    'grid grid-cols-[1fr_6.5rem] items-start gap-3' => $size === 'compact',
])>
    @if ($size !== 'text' && $post->card_url)
        <a href="{{ $url }}" tabindex="-1" aria-hidden="true" @class(['block overflow-hidden bg-tint', 'order-last' => in_array($size, ['row', 'compact'])])>
            <img src="{{ $size === 'lead' ? $post->cover_image : $post->card_url }}"
                 @if ($size === 'lead') srcset="{{ $post->imageSrcset() }}" sizes="(min-width: 768px) 60vw, 100vw" fetchpriority="high" @else loading="lazy" @endif
                 alt="" width="{{ $size === 'lead' ? 1200 : 640 }}" height="{{ $size === 'lead' ? 675 : 360 }}"
                 class="aspect-video h-auto w-full object-cover transition duration-500 group-hover:scale-[1.02]">
        </a>
    @endif
    <div @class(['mt-3' => $size === 'card'])>
        @if ($showSection && $post->category)
            <a href="{{ route('section', $post->category->slug) }}" class="kicker hover:underline">{{ $post->category->name }}</a>
        @endif
        <h3 @class([
            'headline mt-1',
            'text-3xl leading-tight sm:text-4xl' => $size === 'lead',
            'text-xl leading-snug' => $size === 'card' || $size === 'row',
            'text-lg leading-snug' => $size === 'text',
            'text-[1.05rem] leading-snug' => $size === 'compact',
        ])>
            <a href="{{ $url }}" class="headline-link">{{ $post->title }}</a>
        </h3>
        @if ($showSummary && $post->summary)
            <p @class(['mt-2 text-muted', 'text-lg' => $size === 'lead', 'line-clamp-2 text-[0.95rem]' => $size === 'card', 'line-clamp-3 text-[0.95rem]' => $size === 'row'])>{{ $post->summary }}</p>
        @endif
        @if ($size !== 'compact')
            <p class="meta mt-2">
                @include('news.partials.when', ['date' => $post->published_at])
                @if ($size === 'lead' && $post->author) · By {{ $post->author->name }} @endif
            </p>
        @endif
    </div>
</article>
