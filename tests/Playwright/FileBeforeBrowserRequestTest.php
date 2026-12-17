<?php

use Illuminate\Http\Request;

use function Orchestra\Testbench\Pest\beforeBrowserRequest;
use function Orchestra\Testbench\Pest\defineWebRoutes;

defineWebRoutes(function ($router) {
    $router->get('/hello', fn () => '<h1>Hello World</h1>');
});

beforeBrowserRequest(function (Request $request) {
    $GLOBALS['file-browser-requests'][] = $request->path();
});

beforeEach(function () {
    $GLOBALS['file-browser-requests'] = [];
});

it('runs callbacks registered for the file before each browser request', function () {
    $this->visit('/hello')->assertSee('Hello World');
    $this->visit('/hello')->assertSee('Hello World');

    expect($GLOBALS['file-browser-requests'])->toBe(['hello', 'hello']);
});

it('runs callbacks registered for the file in every test', function () {
    $this->visit('/hello')->assertSee('Hello World');

    expect($GLOBALS['file-browser-requests'])->toBe(['hello']);
});
