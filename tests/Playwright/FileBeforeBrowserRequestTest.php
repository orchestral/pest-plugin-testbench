<?php

use Illuminate\Contracts\Config\Repository;
use Illuminate\Foundation\Application;

use function Orchestra\Testbench\Pest\beforeBrowserRequest;
use function Orchestra\Testbench\Pest\defineWebRoutes;

defineWebRoutes(function ($router) {
    $router->get('/hello', fn () => '<h1>Hello World</h1>');
});

beforeBrowserRequest(function (Application $app, Repository $config) {
    $GLOBALS['file-browser-requests'][] = $app === $this->app && $config === $app->make('config');
});

beforeEach(function () {
    $GLOBALS['file-browser-requests'] = [];
});

it('runs callbacks registered for the file before each browser request', function () {
    $this->visit('/hello')->assertSee('Hello World');
    $this->visit('/hello')->assertSee('Hello World');

    expect($GLOBALS['file-browser-requests'])->toBe([true, true]);
});

it('runs callbacks registered for the file in every test', function () {
    $this->visit('/hello')->assertSee('Hello World');

    expect($GLOBALS['file-browser-requests'])->toBe([true]);
});
