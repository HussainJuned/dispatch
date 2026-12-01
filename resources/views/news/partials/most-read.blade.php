@if ($mostRead->isNotEmpty())
    <section aria-labelledby="most-read">
        <h2 id="most-read" class="section-title">Most read</h2>
        <ol class="mt-2 divide-y divide-rule">
            @foreach ($mostRead as $i => $read)
                <li class="flex gap-4 py-3">
                    <span class="font-serif text-3xl leading-none font-bold text-accent/80">{{ $i + 1 }}</span>
                    <a href="{{ route('article', $read->slug) }}" class="headline headline-link text-[1.05rem] leading-snug">{{ $read->title }}</a>
                </li>
            @endforeach
        </ol>
    </section>
@endif
