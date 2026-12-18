<?php

use Orchestra\Testbench\Pest\BrowserTesting;
use Orchestra\Testbench\Pest\WithBrowser;

use function Orchestra\Testbench\Pest\defineWebRoutes;
use function Orchestra\Testbench\Pest\usesBrowserOrFail;

// The test case for this folder doesn't use `WithBrowser`: `usesBrowserOrFail()` adds it for this file only.
usesBrowserOrFail();

defineWebRoutes(function ($router) {
    $router->get('/hello', fn () => '<h1>Hello World</h1>');
});

it('adds WithBrowser to the test file', function () {
    expect(class_uses_recursive($this))->toContain(WithBrowser::class)
        ->and(BrowserTesting::$failingWithoutBrowserPlugin)->toHaveKey(__FILE__);
});

it('runs browser tests for the test file', function () {
    $this->visit('/hello')->assertSee('Hello World');
});
