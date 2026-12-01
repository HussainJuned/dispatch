<?php

namespace App\Helpers;

/**
 * How long an article takes to read, from its HTML content.
 */
class ReadingTimeHelper
{
    /** An average adult reads about 200–250 words a minute; 200 errs on the generous side. */
    public const WORDS_PER_MINUTE = 200;

    /** Minutes, rounded to the nearest half minute, at least half a minute. */
    public static function calculate(?string $content, int $wordsPerMinute = self::WORDS_PER_MINUTE): float
    {
        $minutes = self::wordCount($content) / max(1, $wordsPerMinute);

        return max(0.5, round($minutes * 2) / 2);
    }

    /** "1 min read", "4 min read" (half minutes round up). */
    public static function format(?float $minutes): string
    {
        return max(1, (int) ceil($minutes ?? 1)).' min read';
    }

    public static function wordCount(?string $content): int
    {
        // Tags become spaces first, so "end.</p><p>Next" stays two words.
        $text = html_entity_decode(strip_tags(preg_replace('/<[^>]*>/', ' ', (string) $content)), ENT_QUOTES | ENT_HTML5);
        $text = trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $text));

        return $text === '' ? 0 : count(explode(' ', $text));
    }
}
