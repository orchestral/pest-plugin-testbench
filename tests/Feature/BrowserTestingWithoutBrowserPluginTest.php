<?php

use Orchestra\Testbench\Pest\BrowserTesting;
use Pest\Browser\Plugin as BrowserPlugin;
use PHPUnit\Framework\SkippedWithMessageException;

use function Orchestra\Testbench\Pest\usesBrowser;

beforeEach(function () {
    BrowserTesting::$browserPlugin = 'Pest\Browser\MissingPlugin';
});

afterEach(function () {
    BrowserTesting::$browserPlugin = BrowserPlugin::class;
});

it('skips `usesBrowser()` inside a test without the browser plugin', function () {
    expect(fn () => usesBrowser())
        ->toThrow(SkippedWithMessageException::class, 'Browser testing requires `pestphp/pest-plugin-browser`.');
});

it('skips setting up browser testing without the browser plugin', function () {
    expect(fn () => BrowserTesting::setUpTheTestEnvironment($this))
        ->toThrow(SkippedWithMessageException::class, 'Browser testing requires `pestphp/pest-plugin-browser`.');
});

it('skips marking a browser test without the browser plugin', function () {
    expect(fn () => BrowserTesting::markAsBrowserTest($this))
        ->toThrow(SkippedWithMessageException::class, 'Browser testing requires `pestphp/pest-plugin-browser`.');
});
