<?php

use App\Helpers\ReadingTimeHelper;

test('reading time counts words, not tags', function () {
    expect(ReadingTimeHelper::wordCount('<p>One <strong>two</strong></p><p>three&nbsp;four</p>'))->toBe(4);
});

test('reading time rounds to half minutes, at least half a minute', function () {
    expect(ReadingTimeHelper::calculate(''))->toBe(0.5)
        ->and(ReadingTimeHelper::calculate(str_repeat('word ', 200)))->toBe(1.0)
        ->and(ReadingTimeHelper::calculate(str_repeat('word ', 650)))->toBe(3.5);
});

test('reading time reads as whole minutes', function () {
    expect(ReadingTimeHelper::format(0.5))->toBe('1 min read')
        ->and(ReadingTimeHelper::format(3.5))->toBe('4 min read');
});
