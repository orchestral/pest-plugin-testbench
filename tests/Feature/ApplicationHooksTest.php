<?php

use function Orchestra\Testbench\Pest\afterApplicationCreated;
use function Orchestra\Testbench\Pest\beforeApplicationDestroyed;

afterApplicationCreated(function () {
    $_SERVER['testbench.afterApplicationCreated'][] = app()->bound('config');
});

beforeApplicationDestroyed(function () {
    $_SERVER['testbench.beforeApplicationDestroyed'][] = app()->bound('config');
});

afterAll(function () {
    unset($_SERVER['testbench.afterApplicationCreated'], $_SERVER['testbench.beforeApplicationDestroyed']);
});

it('runs `afterApplicationCreated` once the application has been created', function () {
    expect($_SERVER['testbench.afterApplicationCreated'] ?? [])->toBe([true]);
});

it('does not run `beforeApplicationDestroyed` before the application is destroyed', function () {
    expect($_SERVER['testbench.beforeApplicationDestroyed'] ?? [])->toBe([true]);
});

it('runs `afterApplicationCreated` and `beforeApplicationDestroyed` once per test', function () {
    expect($_SERVER['testbench.afterApplicationCreated'] ?? [])->toBe([true, true, true]);
    expect($_SERVER['testbench.beforeApplicationDestroyed'] ?? [])->toBe([true, true]);
});
