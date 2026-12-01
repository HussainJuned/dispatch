<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

/**
 * /robots.txt. With DISPATCH_NOINDEX (the demo), search engines are kept out, so invented news
 * doesn't turn up in search results, but link-preview robots may read the pages: they only build
 * the card shown when someone shares a link on LinkedIn, Facebook, WhatsApp, X, Slack or Discord.
 */
class RobotsController extends Controller
{
    /** Robots that only fetch a page to show a preview of a shared link. */
    private const PREVIEW_BOTS = ['LinkedInBot', 'facebookexternalhit', 'Twitterbot', 'Slackbot-LinkExpanding', 'Discordbot', 'WhatsApp', 'TelegramBot'];

    public function __invoke(): Response
    {
        $lines = [];

        if (config('dispatch.noindex')) {
            foreach (self::PREVIEW_BOTS as $bot) {
                $lines[] = "User-agent: {$bot}";
            }
            $lines = [...$lines, 'Disallow: /dashboard', 'Disallow: /posts', '', 'User-agent: *', 'Disallow: /'];
        } else {
            $lines = ['User-agent: *', 'Disallow: /dashboard', 'Disallow: /posts'];
        }

        return response(implode("\n", [...$lines, '', 'Sitemap: '.route('sitemap'), '']))
            ->header('Content-Type', 'text/plain');
    }
}
