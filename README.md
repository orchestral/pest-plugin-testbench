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

### `defineEnvironment()`

```php
use Illuminate\Foundation\Application;

use function Orchestra\Testbench\Pest\defineEnvironment;

defineEnvironment(function (Application $app) {
    $app['config']->set('example.enabled', true);
});
```

### `defineRoutes()`

```php
use function Orchestra\Testbench\Pest\defineRoutes;

defineRoutes(function ($router) {
    $router->get('/hello', fn () => 'Hello World');
});
```

### Example test

```php
it('can define the package environment and routes', function () {
    expect(config('example.enabled'))->toBeTrue();

    $this->get('/hello')
        ->assertOk()
        ->assertSee('Hello World');
});
```

### `setUp()`

Call the provided `$parent` closure to preserve Testbench's default per-test setup:

```php
use function Orchestra\Testbench\Pest\setUp;

setUp(function ($parent) {
    $parent();

    $this->app['config']->set('example.enabled', true);
});
```

### `defineDatabaseMigrations()`

```php
use function Orchestra\Testbench\Pest\defineDatabaseMigrations;

defineDatabaseMigrations(function () {
    $this->artisan('migrate', [
        '--path' => \Orchestra\Testbench\package_path('database/migrations'),
    ]);
});
```

### `defineDatabaseSeeders()`

```php
use function Orchestra\Testbench\Pest\defineDatabaseSeeders;

defineDatabaseSeeders(function () {
    $this->seed(\Database\Seeders\ExampleSeeder::class);
});
```

### Browser testing

[Pest's browser plugin](https://pestphp.com/docs/browser-testing) serves the Testbench application in-process. Use the `WithBrowser` trait on the test case for your browser tests:

```bash
composer require --dev pestphp/pest-plugin-browser
npm install --save-dev playwright
npx playwright install chromium
```

```php
// tests/BrowserTestCase.php

namespace Tests;

use Orchestra\Testbench\Concerns\WithWorkbench;
use Orchestra\Testbench\Pest\WithBrowser;

abstract class BrowserTestCase extends \Orchestra\Testbench\TestCase
{
    use WithBrowser;
    use WithWorkbench;
}
```

`WithBrowser` marks every test using the test case as a browser test, so tests using page objects or other helpers that call `visit()` for them still start Playwright. Pest only detects tests under `tests/Browser` or calling `visit()` directly.

Alternatively, call `usesBrowser()` instead of adding `WithBrowser` to the test case. At the top of a test file it uses browser testing for every test in the file; inside `it()`, `test()` or `beforeEach()` it uses it for that test only:

```php
use function Orchestra\Testbench\Pest\usesBrowser;

usesBrowser();

it('can visit the dashboard', function () {
    visit('/dashboard')->assertSee('Dashboard');
});

// or, for a single test:

it('can visit the settings page', function () {
    usesBrowser();

    visit('/settings')->assertSee('Settings');
});
```

Every request from the browser is handled by the test's application instance. Use `beforeBrowserRequest()` to reset state that would otherwise leak between requests, as you would for Laravel Octane:

```php
use function Orchestra\Testbench\Pest\beforeBrowserRequest;

beforeBrowserRequest(function ($app, $config) {
    \Acme\Package::flushState();
});

it('can visit the dashboard', function () {
    visit('/dashboard')->assertSee('Dashboard');
});
```

Like `defineWebRoutes()`, call `beforeBrowserRequest()` at the top of the test file: the callback runs for every test in that file.

`beforeBrowserRequest()` also works with [Testbench Dusk](https://github.com/orchestral/testbench-dusk) when it serves the application itself. The Dusk server runs in its own process, so the callback is passed to `beforeServingApplication()`, which serializes it and runs it for each request the server handles. The callback can't use `$this` or variables from the test, and a `beforeServingApplication()` call in the test replaces it.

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

