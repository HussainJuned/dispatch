{{-- "3 hours ago" for today's news, "28 November 2026" for older. --}}
@if ($date)
    <time datetime="{{ $date->toIso8601String() }}">{{ $date->gt(now()->subDay()) ? $date->diffForHumans() : $date->format('j F Y') }}</time>
@endif
