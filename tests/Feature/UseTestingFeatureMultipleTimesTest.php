<?php

use Orchestra\Testbench\Attributes\WithConfig;

use function Orchestra\Testbench\Pest\resetRefreshDatabaseState;
use function Orchestra\Testbench\Pest\usesTestingFeature;

usesTestingFeature(new WithConfig('testbench.first', true));
usesTestingFeature(new WithConfig('testbench.second', true));
resetRefreshDatabaseState();

it('can merge multiple `usesTestingFeature` calls', function () {
    expect(config('testbench.first'))->toBe(true);
    expect(config('testbench.second'))->toBe(true);
});
