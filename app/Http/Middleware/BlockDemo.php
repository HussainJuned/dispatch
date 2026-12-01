<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keeps the shared demo account usable for the next visitor: it can't change its own name,
 * email or password, or delete itself. Used on those routes only (see routes/settings.php).
 */
class BlockDemo
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isDemo()) {
            return back()->with('error', 'The demo account can’t change this. Everything else is yours to try.');
        }

        return $next($request);
    }
}
