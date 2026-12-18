<?php

use Illuminate\Contracts\Config\Repository;
use Illuminate\Foundation\Application;
use Orchestra\Testbench\Pest\WithBrowser;

use function Orchestra\Testbench\Pest\beforeBrowserRequest;
use function Orchestra\Testbench\Pest\defineWebRoutes;
use function Orchestra\Testbench\Pest\usesBrowser;

// The test case for this folder doesn't use `WithBrowser`: `usesBrowser()` adds it for this file only.
usesBrowser();
usesBrowser();

defineWebRoutes(function ($router) {
    $router->get('/hello', fn () => '<h1>Hello World</h1>');
});

beforeBrowserRequest(function (Application $app, Repository $config) {
    $GLOBALS['uses-browser-file-requests'][] = $app === $this->app;
});

beforeEach(function () {
    $GLOBALS['uses-browser-file-requests'] = [];
});

it('adds WithBrowser to the test file', function () {
    expect(class_uses_recursive($this))->toContain(WithBrowser::class);
});

it('runs browser tests for the test file', function () {
    $this->visit('/hello')->assertSee('Hello World');

    expect($GLOBALS['uses-browser-file-requests'])->toBe([true]);
});
