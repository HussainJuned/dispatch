@extends('news.pages.page')

@section('title', 'Terms')
@section('description', 'The terms of using this demonstration site.')

@section('page')
    <p>{{ config('dispatch.site_name') }} is a demonstration of the Dispatch software. By using it you accept these terms.</p>

    <h2>The stories are invented</h2>
    <p>Every article, person, company, town and organisation on this site is fictional. Any resemblance to real people or events is coincidence. Please don’t quote or share the articles as news.</p>

    <h2>The demo admin</h2>
    <p>The shared demo account is for trying the software. Don’t use it to publish anything unlawful, offensive or personal. Content is removed in the nightly reset, and may be removed sooner.</p>

    <h2>Photos</h2>
    <p>The photos belong to their authors and are used under the free licences named under each one, via Wikimedia Commons.</p>

    <h2>The software</h2>
    <p>Dispatch is open source under the MIT licence and is provided as it is, without warranty.</p>
@endsection
