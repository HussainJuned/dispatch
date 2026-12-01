@extends('news.pages.page')

@section('title', 'Privacy')
@section('description', 'What this site stores about you, which is very little.')

@section('page')
    <p>This is a demonstration site, and it collects as little as it can.</p>

    <h2>Reading</h2>
    <p>Reading the news needs no account and sets no tracking or advertising cookies. The server counts how often each article is read, without recording who read it. Like any web server, it keeps short-lived technical logs (address, time, page) to keep the site running and safe.</p>

    <h2>The contact form</h2>
    <p>If you send a message, it is emailed to the newsroom with your name and email address so we can reply. It is not used for anything else.</p>

    <h2>The demo admin</h2>
    <p>Anything written with the shared demo account can be seen by the next visitor and is deleted in the nightly reset. Please don’t type personal details into it.</p>

    <h2>Fonts</h2>
    <p>The site’s fonts load from Google Fonts, which receives your IP address when they do.</p>
@endsection
