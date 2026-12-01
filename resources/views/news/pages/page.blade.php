{{-- The frame for the fixed pages: a heading and readable text. --}}
@extends('news.layout')

@section('content')
    <article class="mx-auto max-w-2xl">
        <h1 class="headline text-4xl sm:text-5xl">@yield('title')</h1>
        <div class="story plain mt-8">
            @yield('page')
        </div>
    </article>
@endsection
