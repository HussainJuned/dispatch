@extends('news.pages.page')

@section('title', 'About')
@section('description', 'What The Daily Ledger is, and the software behind it.')

@section('page')
    <p>{{ config('dispatch.site_name') }} is a demonstration newspaper. Its reporters, the towns they write about and the people they quote are all invented. Nothing here is real news.</p>

    <p>It exists to show <strong>Dispatch</strong>, an open-source newsroom system: the public site you are reading and the admin where articles are written, scheduled, published and promoted to the front page.</p>

    <h2>What Dispatch does</h2>
    <ul>
        <li>Articles move from draft to scheduled to published; readers only ever see published ones.</li>
        <li>Editors choose which stories lead the front page and which are trending.</li>
        <li>Photos are resized and converted to WebP automatically, with a credit line under each.</li>
        <li>Sections, topics, search, a sitemap and the tags search engines and social networks read.</li>
        <li>Article text is cleaned of anything unsafe when it is saved.</li>
    </ul>

    <h2>Try it</h2>
    <p>You can <a href="{{ route('login') }}">sign in to the newsroom</a> with the demo account shown on the login page. Write an article, publish it and watch it appear here. Everything is reset every night.</p>

    <h2>Built with</h2>
    <p>Laravel 12 and MariaDB on the server, React and Inertia for the admin, Blade and Tailwind CSS for this site. The photos come from Wikimedia Commons under free licences; each is credited under its article.</p>
@endsection
