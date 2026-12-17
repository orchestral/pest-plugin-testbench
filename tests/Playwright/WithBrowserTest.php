<?php

use Illuminate\Http\Request;

use function Orchestra\Testbench\Pest\beforeBrowserRequest;
use function Orchestra\Testbench\Pest\defineWebRoutes;

defineWebRoutes(function ($router) {
    $router->get('/hello', fn () => '<h1>Hello World</h1>');

    $router->get('/goodbye', fn () => '<h1>Goodbye World</h1>');
});

// These tests call `$this->visit()` rather than `visit()`: Pest only detects a bare `visit(` call, so
// `WithBrowser` alone has to mark them as browser tests.

it('runs browser tests that do not call visit() directly', function () {
    $this->visit('/hello')->assertSee('Hello World');
});

it('runs callbacks before each browser request', function () {
    $GLOBALS['browser-requests'] = [];

    beforeBrowserRequest(function (Request $request) {
        $GLOBALS['browser-requests'][] = $request->path();
    });

    $this->visit('/hello')->assertSee('Hello World');
    $this->visit('/goodbye')->assertSee('Goodbye World');

    expect($GLOBALS['browser-requests'])->toBe(['hello', 'goodbye']);
});

it('runs callbacks registered with the test case method', function () {
    $GLOBALS['browser-requests'] = [];

    $this->beforeBrowserRequest(function (Request $request) {
        $GLOBALS['browser-requests'][] = $request->path();
    });

    $this->visit('/hello')->assertSee('Hello World');

    expect($GLOBALS['browser-requests'])->toBe(['hello']);
});

it('does not run callbacks registered by a previous test', function () {
    $GLOBALS['browser-requests'] = [];

    $this->visit('/hello')->assertSee('Hello World');

    expect($GLOBALS['browser-requests'])->toBe([]);
})->depends('it runs callbacks before each browser request');
