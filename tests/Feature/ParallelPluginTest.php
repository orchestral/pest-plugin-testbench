<?php

use Orchestra\Testbench\Pest\ParallelPlugin;

beforeEach(function () {
    $this->originalEnv = $_ENV;

    unset(
        $_ENV['LARAVEL_PARALLEL_TESTING'],
        $_ENV['LARAVEL_PARALLEL_TESTING_RECREATE_DATABASES'],
        $_ENV['LARAVEL_PARALLEL_TESTING_DROP_DATABASES'],
    );
});

afterEach(function () {
    $_ENV = $this->originalEnv;
});

it('does nothing when not running in parallel', function () {
    $arguments = (new ParallelPlugin)->handleArguments(['vendor/bin/pest', '--recreate-databases']);

    expect($arguments)->toBe(['vendor/bin/pest', '--recreate-databases']);
    expect($_ENV)->not->toHaveKey('LARAVEL_PARALLEL_TESTING');
});

it('sets LARAVEL_PARALLEL_TESTING when running in parallel', function (string $option) {
    $arguments = (new ParallelPlugin)->handleArguments(['vendor/bin/pest', $option]);

    expect($arguments)->toBe(['vendor/bin/pest', $option]);
    expect($_ENV)
        ->toHaveKey('LARAVEL_PARALLEL_TESTING', 1)
        ->not->toHaveKey('LARAVEL_PARALLEL_TESTING_RECREATE_DATABASES')
        ->not->toHaveKey('LARAVEL_PARALLEL_TESTING_DROP_DATABASES');
})->with(['--parallel', '-p']);

it('handles database options when running in parallel', function () {
    $arguments = (new ParallelPlugin)->handleArguments(['vendor/bin/pest', '--parallel', '--recreate-databases', '--drop-databases']);

    expect($arguments)->toBe(['vendor/bin/pest', '--parallel']);
    expect($_ENV)
        ->toHaveKey('LARAVEL_PARALLEL_TESTING', 1)
        ->toHaveKey('LARAVEL_PARALLEL_TESTING_RECREATE_DATABASES', 1)
        ->toHaveKey('LARAVEL_PARALLEL_TESTING_DROP_DATABASES', 1);
});
