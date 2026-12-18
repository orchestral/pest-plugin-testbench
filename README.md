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

[Pest's browser plugin](https://pestphp.com/docs/browser-testing) serves the Testbench application in-process: every request from the browser is handled by the test's application instance. Install the plugin and Playwright:

```bash
composer require --dev pestphp/pest-plugin-browser
npm install --save-dev playwright
npx playwright install chromium
```

Browser testing needs a test case extending `Orchestra\Testbench\TestCase`. Turn it on with the `WithBrowser` trait or the `usesBrowser()` function.

Either way, every test that uses browser testing is marked as a browser test. Tests that use page objects or other helpers that call `visit()` for them still start Playwright. On its own, Pest only detects tests under `tests/Browser` and tests that call `visit()` directly.

#### `WithBrowser`

Add the `WithBrowser` trait to the test case for your browser tests. Every test using that test case uses browser testing:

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

```php
// tests/Pest.php

uses(Tests\BrowserTestCase::class)->in('Browser');
```

You don't need to call anything from the test case's `setUp()` or `tearDown()`: the plugin sets up and tears down browser testing for every test case using `WithBrowser`.

#### `usesBrowser()`

To use browser testing without a separate test case, call `usesBrowser()`. Called at the top of a test file, it uses browser testing for every test in the file:

```php
use function Orchestra\Testbench\Pest\usesBrowser;

usesBrowser();

it('can visit the dashboard', function () {
    visit('/dashboard')->assertSee('Dashboard');
});
```

Called inside `it()`, `test()` or `beforeEach()`, it uses browser testing for that test only. Call it before the test visits any page:

```php
use function Orchestra\Testbench\Pest\usesBrowser;

it('can visit the settings page', function () {
    usesBrowser();

    visit('/settings')->assertSee('Settings');
});
```

`usesBrowser()` throws a `RuntimeException` when `pestphp/pest-plugin-browser` isn't installed, or when it is called inside a test whose test case doesn't extend `Orchestra\Testbench\TestCase`. It does nothing inside a test whose test case already uses `WithBrowser`.

#### `beforeBrowserRequest()`

The browser's requests share the test's application instance, so state can leak from one request to the next. Use `beforeBrowserRequest()` to reset that state before each request, as you would for Laravel Octane. The callback receives the application and its config repository:

```php
use function Orchestra\Testbench\Pest\beforeBrowserRequest;

beforeBrowserRequest(function ($app, $config) {
    \Acme\Package::flushState();
});

it('can visit the dashboard', function () {
    visit('/dashboard')->assertSee('Dashboard');
});
```

Like `defineWebRoutes()`, call `beforeBrowserRequest()` at the top of the test file. The callback runs for every test in that file, whether the test uses browser testing through `WithBrowser` or `usesBrowser()`. It is bound to the test case, so it can use `$this`.

`beforeBrowserRequest()` also works with [Testbench Dusk](https://github.com/orchestral/testbench-dusk) (v11.7.0 or later) when it serves the application itself. The Dusk server runs in its own process, so the callback is passed to `beforeServingApplication()`, which serializes it and runs it for each request the server handles. In this case the callback can't use `$this` or variables from the test, and a `beforeServingApplication()` call in the test replaces it.

<!--
## Official Documentation

Documentation for Workbench can be found on the [packages.tools/workbench](https://packages.tools/workbench).
-->

## Running the tests

`composer test` runs the main test suite and the Playwright browser tests. It installs Playwright and Chromium with npm first, so it needs Node.js. To run only the main test suite, use `composer test:unit`.

The Dusk tests aren't part of `composer test`. They need the application served separately, so start the server in one terminal:

```bash
composer dusk:serve
```

Then run the Dusk tests in another terminal:

```bash
DUSK_SERVE_PORT=8000 composer dusk
```

`composer dusk` installs the ChromeDriver version matching your Chrome, and Testbench Dusk starts ChromeDriver for the tests. Set `DUSK_SERVE_PORT=8000` because `composer dusk:serve` serves on port 8000, and the Dusk tests look for port 8001 by default.

## Contributing

Thank you for considering contributing to Workbench! You can read the contribution guide [here](CONTRIBUTING.md).

## Code of Conduct

In order to ensure that the community is welcoming to all, please review and abide by the [Code of Conduct](CODE_OF_CONDUCT.md).

## License

Workbench is open-sourced software licensed under the [MIT license](LICENSE).

