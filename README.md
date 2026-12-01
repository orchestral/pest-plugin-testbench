Pest Plugin for Testbench
==============

Pest Plugin for Testbench is a small packages to use PestPHP for Laravel Packages.

[![Tests](https://github.com/orchestral/pest-plugin-testbench/actions/workflows/tests.yaml/badge.svg)](https://github.com/orchestral/pest-plugin-testbench/actions/workflows/tests.yaml)
[![Latest Stable Version](https://poser.pugx.org/orchestra/pest-plugin-testbench/v/stable)](https://packagist.org/packages/orchestra/pest-plugin-testbench)
[![Total Downloads](https://poser.pugx.org/orchestra/pest-plugin-testbench/downloads)](https://packagist.org/packages/orchestra/pest-plugin-testbench)
[![Latest Unstable Version](https://poser.pugx.org/orchestra/pest-plugin-testbench/v/unstable)](https://packagist.org/packages/orchestra/pest-plugin-testbench)
[![License](https://poser.pugx.org/orchestra/pest-plugin-testbench/license)](https://packagist.org/packages/orchestra/pest-plugin-testbench)

## Installation

Install the package with Composer:

```bash
composer require --dev orchestra/pest-plugin-testbench
```

### Pest Compatibility

| Pest | PHP | Testbench |
| --- | --- | --- |
| 5.x | 8.4+ | 11.x |
| 4.x | 8.2+ | 10.x |
| 3.x | 8.2+ | 9.x |
| 2.x | 8.1+ | 8.x |

## Usage

Create a Testbench test case and bind it to your Pest test files:

```php
// tests/TestCase.php

namespace Tests;

class TestCase extends \Orchestra\Testbench\TestCase
{
    //
}
```

```php
// tests/Pest.php

uses(Tests\TestCase::class)->in('Feature');
```

Testbench package features can then be configured directly in your test files:

```php
// tests/Feature/ExampleTest.php

use Illuminate\Foundation\Application;

use function Orchestra\Testbench\Pest\defineEnvironment;
use function Orchestra\Testbench\Pest\defineRoutes;

defineEnvironment(function (Application $app) {
    $app['config']->set('example.enabled', true);
});

defineRoutes(function ($router) {
    $router->get('/hello', fn () => 'Hello World');
});

it('can define the package environment and routes', function () {
    expect(config('example.enabled'))->toBeTrue();

    $this->get('/hello')
        ->assertOk()
        ->assertSee('Hello World');
});
```

Use `setUp()` to extend Testbench's per-test setup. Call the provided `$parent` closure to preserve the default setup:

```php
use function Orchestra\Testbench\Pest\setUp;

setUp(function ($parent) {
    $parent();

    $this->app['config']->set('example.enabled', true);
});
```

Database migrations and seeders can also be configured with callbacks:

```php
use function Orchestra\Testbench\Pest\defineDatabaseMigrations;
use function Orchestra\Testbench\Pest\defineDatabaseSeeders;

defineDatabaseMigrations(function () {
    $this->artisan('migrate', [
        '--path' => __DIR__.'/../database/migrations',
    ]);
});

defineDatabaseSeeders(function () {
    $this->seed(\Database\Seeders\ExampleSeeder::class);
});
```

<!--
## Official Documentation

Documentation for Workbench can be found on the [packages.tools/workbench](https://packages.tools/workbench).
-->

## Contributing

Thank you for considering contributing to Workbench! You can read the contribution guide [here](CONTRIBUTING.md).

## Code of Conduct

In order to ensure that the community is welcoming to all, please review and abide by the [Code of Conduct](CODE_OF_CONDUCT.md).

## License

Workbench is open-sourced software licensed under the [MIT license](LICENSE).

