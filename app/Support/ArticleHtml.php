<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Cleans the HTML of an article before it is saved. The editor produces a small set of tags;
 * anything else (scripts, styles, event handlers, iframes, javascript: links) is removed, so
 * whatever someone types into the admin, readers only ever get plain, safe markup.
 */
class ArticleHtml
{
    private const TAGS = [
        'p' => [], 'br' => [], 'hr' => [],
        'h2' => [], 'h3' => [], 'h4' => [],
        'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [], 'mark' => [],
        'blockquote' => [], 'ul' => [], 'ol' => [], 'li' => [],
        'code' => [], 'pre' => [],
        'a' => ['href', 'title'],
        'img' => ['src', 'alt', 'width', 'height'],
        'figure' => [], 'figcaption' => [],
    ];

    public static function clean(?string $html): string
    {
        return self::sanitizer()->sanitize((string) $html);
    }

    private static function sanitizer(): HtmlSanitizer
    {
        static $sanitizer;

        if (! $sanitizer) {
            $config = (new HtmlSanitizerConfig)
                ->allowLinkSchemes(['http', 'https', 'mailto'])
                ->allowMediaSchemes(['http', 'https'])
                ->allowRelativeLinks()
                ->allowRelativeMedias()
                ->forceAttribute('a', 'rel', 'noopener noreferrer')
                ->withMaxInputLength(500_000);

            foreach (self::TAGS as $tag => $attributes) {
                $config = $config->allowElement($tag, $attributes);
            }

            $sanitizer = new HtmlSanitizer($config);
        }

        return $sanitizer;
    }
}
