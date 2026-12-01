@extends('news.layout')

@section('title', 'Contact')
@section('description', 'Write to the newsroom.')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="headline text-4xl sm:text-5xl">Contact</h1>
        <p class="mt-4 font-serif text-lg text-muted">A question about Dispatch, or something on the site that doesn’t work? Write to the newsroom.</p>

        @if (session('sent'))
            <p class="mt-8 border-l-4 border-green-700 bg-green-50 px-4 py-3" role="status">Thank you. Your message is on its way.</p>
        @else
            <form method="post" action="{{ route('contact.send') }}" class="mt-8 space-y-5" novalidate>
                @csrf
                {{-- Hidden from people; bots fill it in (see PageController::send). --}}
                <div class="hidden" aria-hidden="true">
                    <label>Website <input name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                @foreach ([
                    'name' => ['Your name', 'text', 'name'],
                    'email' => ['Email', 'email', 'email'],
                    'subject' => ['Subject', 'text', 'off'],
                ] as $field => [$label, $type, $autocomplete])
                    <div>
                        <label for="{{ $field }}" class="text-sm font-semibold">{{ $label }}</label>
                        <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" autocomplete="{{ $autocomplete }}" required
                               class="field" @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                        @error($field)<p id="{{ $field }}-error" class="mt-1 text-sm text-accent">{{ $message }}</p>@enderror
                    </div>
                @endforeach

                <div>
                    <label for="message" class="text-sm font-semibold">Message</label>
                    <textarea id="message" name="message" rows="7" required class="field" @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                    @error('message')<p id="message-error" class="mt-1 text-sm text-accent">{{ $message }}</p>@enderror
                </div>

                <button class="button">Send message</button>
            </form>
        @endif
    </div>
@endsection
