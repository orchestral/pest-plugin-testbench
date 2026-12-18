<?php

use Orchestra\Testbench\Pest\BrowserTesting;
use Pest\Browser\Plugin as BrowserPlugin;

use function Orchestra\Testbench\Pest\setUp;
use function Orchestra\Testbench\Pest\usesBrowser;

usesBrowser();

// Pretend Pest's browser plugin isn't installed while the test sets up, where `WithBrowser` sets up browser testing.
setUp(function ($parent) {
    BrowserTesting::$browserPlugin = 'Pest\Browser\MissingPlugin';

    try {
        $parent();
    } finally {
        BrowserTesting::$browserPlugin = BrowserPlugin::class;
    }
});

it('skips the tests of a file using `usesBrowser()` without the browser plugin', function () {
    $this->fail('The test should have been skipped.');
});
