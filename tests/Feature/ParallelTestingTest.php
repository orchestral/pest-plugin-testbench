<?php

use Illuminate\Support\Facades\ParallelTesting;

it('sets the Laravel parallel testing environment', function () {
    expect($_SERVER['LARAVEL_PARALLEL_TESTING'] ?? null)->not->toBeEmpty();
    expect(ParallelTesting::token())->not->toBeFalse();
})->skip(fn () => empty($_SERVER['PEST_PARALLEL']), 'Requires running Pest in parallel.');
