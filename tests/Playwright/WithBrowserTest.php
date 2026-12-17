<?php

use Illuminate\Http\Request;

use function Orchestra\Testbench\Pest\defineWebRoutes;

defineWebRoutes(function ($router) {
    $router->get('/hello', fn () => '<h1>Hello World</h1>');

    $router->get('/goodbye', fn () => '<h1>Goodbye World</h1>');
});

/**
 * A page-object style helper: Pest cannot see `visit()` from the test itself.
 */
function openPage(string $path)
{
    return visit($path);
}

it('runs browser tests that do not call visit() directly', function () {
    openPage('/hello')->assertSee('Hello World');
});

it('runs callbacks before each browser request', function () {
    $GLOBALS['browser-requests'] = [];

    $this->beforeBrowserRequest(function (Request $request) {
        $GLOBALS['browser-requests'][] = $request->path();
    });

    openPage('/hello')->assertSee('Hello World');
    openPage('/goodbye')->assertSee('Goodbye World');

    expect($GLOBALS['browser-requests'])->toBe(['hello', 'goodbye']);
});

it('does not run callbacks registered by a previous test', function () {
    $GLOBALS['browser-requests'] = [];

    openPage('/hello')->assertSee('Hello World');

    expect($GLOBALS['browser-requests'])->toBe([]);
})->depends('it runs callbacks before each browser request');
