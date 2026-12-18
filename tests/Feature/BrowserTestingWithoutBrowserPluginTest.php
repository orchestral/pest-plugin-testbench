<?php

use Orchestra\Testbench\Pest\BrowserTesting;
use Pest\Browser\Plugin as BrowserPlugin;
use Pest\TestSuite;
use PHPUnit\Framework\AssertionFailedError;
use PHPUnit\Framework\SkippedWithMessageException;

use function Orchestra\Testbench\Pest\usesBrowser;
use function Orchestra\Testbench\Pest\usesBrowserOrFail;

beforeEach(function () {
    BrowserTesting::$browserPlugin = 'Pest\Browser\MissingPlugin';
});

afterEach(function () {
    BrowserTesting::$browserPlugin = BrowserPlugin::class;
    BrowserTesting::$failingWithoutBrowserPlugin = [];
});

it('skips `usesBrowser()` inside a test without the browser plugin', function () {
    expect(fn () => usesBrowser())
        ->toThrow(SkippedWithMessageException::class, 'Browser testing requires `pestphp/pest-plugin-browser`.');
});

it('fails `usesBrowserOrFail()` inside a test without the browser plugin', function () {
    expect(fn () => usesBrowserOrFail())
        ->toThrow(AssertionFailedError::class, 'Browser testing requires `pestphp/pest-plugin-browser`.');
});

it('skips setting up browser testing without the browser plugin', function () {
    expect(fn () => BrowserTesting::setUpTheTestEnvironment($this))
        ->toThrow(SkippedWithMessageException::class, 'Browser testing requires `pestphp/pest-plugin-browser`.');
});

it('skips marking a browser test without the browser plugin', function () {
    expect(fn () => BrowserTesting::markAsBrowserTest($this))
        ->toThrow(SkippedWithMessageException::class, 'Browser testing requires `pestphp/pest-plugin-browser`.');
});

it('fails setting up browser testing without the browser plugin for a file using `usesBrowserOrFail()`', function () {
    BrowserTesting::$failingWithoutBrowserPlugin[TestSuite::getInstance()->getFilename()] = true;

    expect(fn () => BrowserTesting::setUpTheTestEnvironment($this))
        ->toThrow(AssertionFailedError::class, 'Browser testing requires `pestphp/pest-plugin-browser`.');
});

it('fails `->usesBrowserOrFail()` on a test without the browser plugin', function () {
    expect(fn () => $this->usesBrowserOrFail())
        ->toThrow(AssertionFailedError::class, 'Browser testing requires `pestphp/pest-plugin-browser`.');
});
