<?php

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Orchestra\Testbench\Attributes\WithConfig;
use Orchestra\Testbench\Attributes\WithMigration;

use function Orchestra\Testbench\Pest\usesTestingFeature;

uses(LazilyRefreshDatabase::class);

usesTestingFeature(new WithConfig('testbench.file', true));

it('can use `usesTestingFeature` on the test', function () {
    expect(config('testbench.file'))->toBe(true);
    expect(config('testbench.test'))->toBe(true);
    expect(config('testbench.another'))->toBe('yes');

    expect(Schema::hasTable('users'))->toBe(true);
    expect(Schema::hasTable('jobs'))->toBe(true);
})->usesTestingFeature(
    new WithConfig('testbench.test', true),
    new WithMigration('laravel'),
    new WithMigration('queue'),
)->usesTestingFeature(new WithConfig('testbench.another', 'yes'));

it('does not leak testing features to other tests', function () {
    expect(config('testbench.file'))->toBe(true);
    expect(config('testbench.test'))->toBeNull();
    expect(config('testbench.another'))->toBeNull();
});

it('can use `usesTestingFeature` on the test with dataset', function (string $value) {
    expect(config('testbench.dataset'))->toBe('yes');
    expect($value)->toBeString();
})->with(['a', 'b'])->usesTestingFeature(new WithConfig('testbench.dataset', 'yes'));
