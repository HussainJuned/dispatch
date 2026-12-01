@php
    $siteName = config('dispatch.site_name');
    $pageTitle = trim($__env->yieldContent('title'));
    $description = trim($__env->yieldContent('description')) ?: config('dispatch.tagline');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle ? $pageTitle.' | '.$siteName : $siteName.': '.config('dispatch.tagline') }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ trim($__env->yieldContent('canonical')) ?: url()->current() }}">
    @if (trim($__env->yieldContent('noindex')) || config('dispatch.noindex'))
        <meta name="robots" content="noindex">
    @endif
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $pageTitle ?: $siteName }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    {{-- The picture on a shared link's card: the article's photo, or the front page. --}}
    <meta property="og:image" content="{{ trim($__env->yieldContent('og_image')) ?: asset('og-image.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    @stack('meta')
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="/favicon.ico" sizes="32x32">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400..700;1,8..60,400..700&display=swap" rel="stylesheet">
    @vite('resources/css/news.css')
</head>
<body class="min-h-screen">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:bg-white focus:px-3 focus:py-2">Skip to the news</a>

    @yield('banner')

    <header class="mx-auto max-w-6xl px-4">
        <div class="flex items-center justify-between gap-4 border-b border-rule py-2 text-xs text-muted">
            <span>{{ now()->format('l, j F Y') }}</span>
            <form action="{{ route('search') }}" method="get" role="search" class="flex items-center gap-2">
                <label for="site-search" class="sr-only">Search the news</label>
                <input id="site-search" name="q" type="search" value="{{ request()->routeIs('search') ? request('q') : '' }}" placeholder="Search"
                       class="w-32 border-b border-rule bg-transparent py-0.5 text-ink outline-none placeholder:text-muted focus:w-44 focus:border-ink sm:w-40 transition-[width]">
                <button class="font-semibold text-ink hover:text-accent">Go</button>
            </form>
        </div>

        <div class="py-6 text-center sm:py-8">
            <a href="{{ route('home') }}" class="inline-block">
                <span class="block font-serif text-4xl font-black tracking-tight sm:text-6xl">{{ $siteName }}</span>
            </a>
            <p class="mt-2 font-serif text-sm text-muted italic">{{ config('dispatch.tagline') }}</p>
        </div>

        <nav aria-label="Sections" class="border-y-2 border-ink">
            <ul class="-mx-4 flex gap-1 overflow-x-auto px-4 py-1 text-sm font-semibold whitespace-nowrap sm:justify-center [scrollbar-width:none]">
                <li><a href="{{ route('home') }}" @class(['block px-3 py-2 hover:text-accent', 'text-accent' => request()->routeIs('home')])>Front page</a></li>
                @foreach ($navSections as $navSection)
                    <li><a href="{{ route('section', $navSection->slug) }}" @class(['block px-3 py-2 hover:text-accent', 'text-accent' => request()->route('slug') === $navSection->slug && request()->routeIs('section')])>{{ $navSection->name }}</a></li>
                @endforeach
            </ul>
        </nav>
    </header>

    <main id="main" class="mx-auto max-w-6xl px-4 py-8">
        @yield('content')
    </main>

    <footer class="mt-12 bg-ink text-sm text-white/75">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:grid-cols-[2fr_1fr_1fr]">
            <div>
                <a href="{{ route('home') }}" class="font-serif text-2xl font-black text-white">{{ $siteName }}</a>
                <p class="mt-3 max-w-md leading-relaxed">
                    {{ $siteName }} is a demo newspaper running on <strong class="text-white">Dispatch</strong>, an open-source newsroom
                    built with Laravel, React and Inertia. Its stories, people and places are invented. Photos come from Wikimedia Commons
                    and are credited under each article.
                </p>
                <a href="{{ route('login') }}" class="mt-4 inline-block border border-white/40 px-4 py-2 font-semibold text-white hover:border-white">Try the newsroom admin →</a>
            </div>
            <div>
                <h2 class="font-semibold text-white">Sections</h2>
                <ul class="mt-3 space-y-1.5">
                    @foreach ($navSections as $navSection)
                        <li><a href="{{ route('section', $navSection->slug) }}" class="hover:text-white">{{ $navSection->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h2 class="font-semibold text-white">The paper</h2>
                <ul class="mt-3 space-y-1.5">
                    <li><a href="{{ route('about') }}" class="hover:text-white">About</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white">Contact</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-white">Privacy</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-white">Terms</a></li>
                    <li><a href="{{ route('sitemap') }}" class="hover:text-white">Sitemap</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/15">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-2 px-4 py-4 text-xs text-white/50">
                <p>© {{ now()->year }} {{ $siteName }}, a fictional paper. Dispatch is MIT-licensed.</p>
                @if ($developer = config('dispatch.developer'))
                    <p>
                        Designed and built by
                        <a href="{{ $developer['url'] }}" class="font-semibold text-white/80 underline-offset-2 hover:text-white hover:underline">{{ $developer['name'] }}</a>
                        @foreach ($developer['links'] as $label => $href)
                            · <a href="{{ $href }}" class="hover:text-white hover:underline" rel="me">{{ $label }}</a>
                        @endforeach
                    </p>
                @endif
            </div>
        </div>
    </footer>
</body>
</html>
