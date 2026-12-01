<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

/** What every admin page receives besides its own props. */
class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'site' => ['name' => config('dispatch.site_name'), 'developer' => config('dispatch.developer')],
            // Only what the admin shows, never the whole user row.
            'auth' => ['user' => $user?->only('id', 'name', 'email', 'role')],
            // The shared "try it" account: the admin shows a banner and hides what it can't do.
            'demo' => (bool) $user?->isDemo(),
            'flash' => fn () => ['success' => session('success'), 'error' => session('error')],
            'ziggy' => fn (): array => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
        ];
    }
}
