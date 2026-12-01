{{-- A section or a topic: its articles, newest first, 12 a page. --}}
@extends('news.layout')

@section('title', $heading)
@section('description', $description ?? "The latest from {$heading}.")

@section('content')
    <header class="mb-8 border-b border-rule pb-6">
        <p class="kicker">{{ $kicker ?? 'Section' }}</p>
        <h1 class="headline mt-1 text-4xl sm:text-5xl">{{ $heading }}</h1>
        @if (! empty($description))
            <p class="mt-3 max-w-2xl font-serif text-lg text-muted">{{ $description }}</p>
        @endif
    </header>

    <div class="grid gap-10 lg:grid-cols-[1fr_18rem]">
        <div>
            @forelse ($posts as $post)
                <div @class(['mt-6 border-t border-rule pt-6' => ! $loop->first])>
                    @include('news.partials.card', ['post' => $post, 'size' => 'row', 'showSection' => empty($section)])
                </div>
            @empty
                <p class="font-serif text-lg text-muted">Nothing here yet.</p>
            @endforelse

            <div class="mt-10">{{ $posts->links('news.partials.pages') }}</div>
        </div>
        <aside>@include('news.partials.most-read')</aside>
    </div>
@endsection
