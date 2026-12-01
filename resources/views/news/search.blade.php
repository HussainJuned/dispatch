@extends('news.layout')

@section('title', $q !== '' ? "Search: {$q}" : 'Search')
@section('noindex', '1')

@section('content')
    <h1 class="headline text-4xl">Search</h1>
    <form action="{{ route('search') }}" method="get" class="mt-5 flex max-w-xl gap-2" role="search">
        <label for="q" class="sr-only">Search for</label>
        <input id="q" name="q" type="search" value="{{ $q }}" class="field mt-0" placeholder="Words in a headline or story" autofocus>
        <button class="button">Search</button>
    </form>

    @if ($posts)
        <p class="meta mt-6">
            {{ $posts->total() === 0 ? 'No articles match' : trans_choice(':count article matches|:count articles match', $posts->total()) }}
            &ldquo;{{ $q }}&rdquo;.
        </p>
        <div class="mt-6 max-w-3xl">
            @foreach ($posts as $post)
                <div @class(['mt-6 border-t border-rule pt-6' => ! $loop->first])>
                    @include('news.partials.card', ['post' => $post, 'size' => 'row'])
                </div>
            @endforeach
            <div class="mt-10">{{ $posts->links('news.partials.pages') }}</div>
        </div>
    @endif
@endsection
