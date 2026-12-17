<?php

use function Orchestra\Testbench\Pest\defineWebRoutes;

defineWebRoutes(function ($router) {
    $router->get('/hello', fn () => '<h1>Hello World</h1>');
});

// These tests call `$this->visit()` rather than `visit()`: Pest only detects a bare `visit(` call, so
// `WithBrowser` alone has to mark them as browser tests.

it('runs browser tests that do not call visit() directly', function () {
    $this->visit('/hello')->assertSee('Hello World');
});

it('does not run callbacks registered by another test file', function () {
    $GLOBALS['file-browser-requests'] = [];

    $this->visit('/hello')->assertSee('Hello World');

    expect($GLOBALS['file-browser-requests'])->toBe([]);
});
