<?php

use Orchestra\Testbench\Pest\BrowserTesting;
use Pest\Browser\Plugin as BrowserPlugin;

use function Orchestra\Testbench\Pest\setUp;

// Pretend Pest's browser plugin isn't installed while the test sets up, where a chained `usesBrowser()` sets up browser testing.
setUp(function ($parent) {
    BrowserTesting::$browserPlugin = 'Pest\Browser\MissingPlugin';

    try {
        $parent();
    } finally {
        BrowserTesting::$browserPlugin = BrowserPlugin::class;
    }
});

it('skips a test chaining `usesBrowser()` without the browser plugin', function () {
    $this->fail('The test should have been skipped.');
})->usesBrowser();

it('does not skip a test without `usesBrowser()`', function () {
    expect(true)->toBeTrue();
});
