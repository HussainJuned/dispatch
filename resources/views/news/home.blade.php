@extends('news.layout')

@section('content')
    @if ($lead)
        <div class="grid gap-10 lg:grid-cols-[1fr_18rem]">
            <div>
                @include('news.partials.card', ['post' => $lead, 'size' => 'lead'])

                @if ($featured->isNotEmpty())
                    <div class="mt-8 grid gap-8 border-t border-rule pt-6 sm:grid-cols-3">
                        @foreach ($featured as $post)
                            @include('news.partials.card', ['post' => $post])
                        @endforeach
                    </div>
                @endif
            </div>

            <aside>
                <section aria-labelledby="latest">
                    <h2 id="latest" class="section-title">Latest</h2>
                    <ul class="mt-2 divide-y divide-rule">
                        @foreach ($latest as $post)
                            <li class="py-3">@include('news.partials.card', ['post' => $post, 'size' => 'text'])</li>
                        @endforeach
                    </ul>
                </section>
            </aside>
        </div>

        {{-- Trending and Most read side by side, across the page. --}}
        <div class="mt-14 grid gap-10 lg:grid-cols-[1fr_18rem]">
            @if ($trending->isNotEmpty())
                <section aria-labelledby="trending">
                    <h2 id="trending" class="section-title">Trending</h2>
                    <div class="mt-4 grid gap-x-8 gap-y-5 sm:grid-cols-2">
                        @foreach ($trending as $post)
                            <div @class(['border-t border-rule pt-5' => $loop->index >= 2, 'max-sm:border-t max-sm:border-rule max-sm:pt-5' => $loop->index === 1])>
                                @include('news.partials.card', ['post' => $post, 'size' => 'compact'])
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
            <aside>@include('news.partials.most-read')</aside>
        </div>

        @foreach ($sections as $block)
            <section class="mt-14" aria-labelledby="section-{{ $block['section']->slug }}">
                <h2 id="section-{{ $block['section']->slug }}" class="section-title">
                    <a href="{{ route('section', $block['section']->slug) }}" class="hover:text-accent">{{ $block['section']->name }}</a>
                    <a href="{{ route('section', $block['section']->slug) }}" class="font-sans text-xs font-semibold text-muted hover:text-accent">More {{ strtolower($block['section']->name) }} →</a>
                </h2>
                <div class="mt-5 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($block['posts'] as $post)
                        @include('news.partials.card', ['post' => $post, 'showSection' => false])
                    @endforeach
                </div>
            </section>
        @endforeach
    @else
        <p class="py-20 text-center font-serif text-xl text-muted">No news yet. Publish an article in the admin and it will appear here.</p>
    @endif
@endsection
