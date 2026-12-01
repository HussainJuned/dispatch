@extends('news.layout')

@section('title', 'Page not found')
@section('noindex', '1')

@section('content')
    <div class="mx-auto max-w-xl py-16 text-center">
        <p class="kicker">Error 404</p>
        <h1 class="headline mt-2 text-4xl">We couldn’t find that page</h1>
        <p class="mt-4 font-serif text-lg text-muted">The article may have been moved or taken down. Try searching for it, or start from the front page.</p>
        <form action="{{ route('search') }}" method="get" class="mx-auto mt-8 flex max-w-sm gap-2" role="search">
            <label for="q404" class="sr-only">Search the news</label>
            <input id="q404" name="q" type="search" class="field mt-0" placeholder="Search the news">
            <button class="button">Search</button>
        </form>
        <a href="{{ route('home') }}" class="mt-6 inline-block font-semibold underline underline-offset-4 hover:text-accent">Go to the front page</a>
    </div>
@endsection
