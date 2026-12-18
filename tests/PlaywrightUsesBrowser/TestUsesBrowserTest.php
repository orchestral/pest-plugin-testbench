<?php

use Illuminate\Contracts\Config\Repository;
use Illuminate\Foundation\Application;
use Orchestra\Testbench\Pest\WithBrowser;

use function Orchestra\Testbench\Pest\beforeBrowserRequest;
use function Orchestra\Testbench\Pest\defineWebRoutes;
use function Orchestra\Testbench\Pest\usesBrowser;

defineWebRoutes(function ($router) {
    $router->get('/hello', fn () => '<h1>Hello World</h1>');
});

beforeBrowserRequest(function (Application $app, Repository $config) {
    $GLOBALS['uses-browser-test-requests'][] = $app === $this->app;
});

beforeEach(function () {
    $GLOBALS['uses-browser-test-requests'] = [];
});

it('does not add WithBrowser to the test file', function () {
    expect(class_uses_recursive($this))->not->toContain(WithBrowser::class);
});

it('sets up browser testing inside the test', function () {
    usesBrowser();
    usesBrowser();

    $this->visit('/hello')->assertSee('Hello World');

    expect($GLOBALS['uses-browser-test-requests'])->toBe([true]);
});
