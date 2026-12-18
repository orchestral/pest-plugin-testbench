Pest Plugin for Testbench
==============

Pest Plugin for Testbench lets you write [Pest](https://pestphp.com) tests for Laravel packages using [Testbench](https://github.com/orchestral/testbench). It brings Testbench's test case methods, such as `defineEnvironment()` and `defineRoutes()`, to Pest as functions you call from your test files.

[![Tests](https://github.com/orchestral/pest-plugin-testbench/actions/workflows/tests.yaml/badge.svg)](https://github.com/orchestral/pest-plugin-testbench/actions/workflows/tests.yaml)
[![Latest Stable Version](https://poser.pugx.org/orchestra/pest-plugin-testbench/v/stable)](https://packagist.org/packages/orchestra/pest-plugin-testbench)
[![Total Downloads](https://poser.pugx.org/orchestra/pest-plugin-testbench/downloads)](https://packagist.org/packages/orchestra/pest-plugin-testbench)
[![Latest Unstable Version](https://poser.pugx.org/orchestra/pest-plugin-testbench/v/unstable)](https://packagist.org/packages/orchestra/pest-plugin-testbench)
[![License](https://poser.pugx.org/orchestra/pest-plugin-testbench/license)](https://packagist.org/packages/orchestra/pest-plugin-testbench)

## Installation

```bash
composer require --dev orchestra/pest-plugin-testbench
```

Then bind your tests to a test case extending `Orchestra\Testbench\TestCase`:

```php
// tests/TestCase.php

namespace Tests;

use Orchestra\Testbench\Concerns\WithWorkbench;

abstract class TestCase extends \Orchestra\Testbench\TestCase
{
    use WithWorkbench;
}
```

```php
// tests/Pest.php

uses(Tests\TestCase::class)->in('Feature', 'Unit');
```

### Pest Compatibility

| Pest | PHP | Testbench |
| --- | --- | --- |
| 5.x | 8.4+ | 11.x |
| 4.x | 8.3+ | 9.x, 10.x, 11.x |
| 3.x | 8.2+ | 9.x, 10.x |
| 2.x | 8.1+ | 8.x, 9.x |

## Usage

In a PHPUnit test case you configure Testbench by overriding methods such as `defineEnvironment()` or `defineRoutes()`. Pest test files have no class to override them in, so the plugin provides a function for each, in the `Orchestra\Testbench\Pest` namespace.

Call these functions at the top of a test file, outside `it()` and `test()`. Each one applies to every test in that file and doesn't leak into other files. The callbacks are bound to the test case, so they can use `$this`.

| Function | Equivalent test case method |
| --- | --- |
| `defineEnvironment(fn ($app) => ...)` | `defineEnvironment($app)` |
| `defineRoutes(fn ($router) => ...)` | `defineRoutes($router)` |
| `defineWebRoutes(fn ($router) => ...)` | `defineWebRoutes($router)` |
| `defineDatabaseMigrations(fn () => ...)` | `defineDatabaseMigrations()` |
| `destroyDatabaseMigrations(fn () => ...)` | `destroyDatabaseMigrations()` |
| `defineDatabaseSeeders(fn () => ...)` | `defineDatabaseSeeders()` |
| `afterApplicationCreated(fn () => ...)` | `afterApplicationCreated()` |
| `beforeApplicationDestroyed(fn () => ...)` | `beforeApplicationDestroyed()` |
| `setUp(fn ($parent) => ...)` | `setUp()` |
| `tearDown(fn ($parent) => ...)` | `tearDown()` |
| `usesTestingFeature(...$attributes)` | Testbench attributes such as `#[WithConfig]` and `#[WithMigration]` on the class |
| `it(...)->usesTestingFeature(...$attributes)` | Testbench attributes on a test method |
| `resetRefreshDatabaseState()` | `#[ResetRefreshDatabaseState]` |

### Defining the environment

```php
use Illuminate\Foundation\Application;

use function Orchestra\Testbench\Pest\defineEnvironment;

defineEnvironment(function (Application $app) {
    $app['config']->set('acme.enabled', true);
});

it('is enabled', function () {
    expect(config('acme.enabled'))->toBeTrue();
});
```

### Defining routes

`defineRoutes()` registers routes without middleware. `defineWebRoutes()` registers them in the `web` middleware group:

```php
use Illuminate\Routing\Router;

use function Orchestra\Testbench\Pest\defineRoutes;

defineRoutes(function (Router $router) {
    $router->get('hello', fn () => 'hello world');
});

it('can say hello', function () {
    $this->get('hello')->assertOk()->assertSee('hello world');
});
```

### Database migrations and seeders

```php
use function Orchestra\Testbench\Pest\defineDatabaseMigrations;
use function Orchestra\Testbench\Pest\defineDatabaseSeeders;

defineDatabaseMigrations(function () {
    $this->loadLaravelMigrations();
    $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
});

defineDatabaseSeeders(function () {
    $this->seed(\Acme\Database\Seeders\DatabaseSeeder::class);
});
```

### Testing features

`usesTestingFeature()` applies Testbench's attributes to every test in the file, as you would add them to a PHPUnit test class:

```php
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Orchestra\Testbench\Attributes\WithConfig;
use Orchestra\Testbench\Attributes\WithMigration;

use function Orchestra\Testbench\Pest\usesTestingFeature;

uses(LazilyRefreshDatabase::class);

usesTestingFeature(
    new WithConfig('acme.enabled', true),
    new WithMigration('laravel', 'queue'),
);
```

To apply attributes to a single test, as you would add them to a PHPUnit test method, chain `->usesTestingFeature()` onto `it()` or `test()`:

```php
it('sends notifications', function () {
    // ...
})->usesTestingFeature(
    new WithConfig('acme.notifications', true),
    new WithMigration('notifications'),
);
```

Chaining onto `describe()` or `beforeEach()` isn't supported, because Pest runs those calls after the application is created.

`RefreshDatabase` and `LazilyRefreshDatabase` only migrate once per process. When a file needs a fresh migration, call `resetRefreshDatabaseState()` at the top of the file, or chain `->resetRefreshDatabaseState()` onto a single test to reset the state after it runs.

### `setUp()` and `tearDown()`

`setUp()` and `tearDown()` wrap Testbench's own set up and tear down. The callback receives `$parent`, which you must call:

```php
use function Orchestra\Testbench\Pest\setUp;

setUp(function ($parent) {
    // Before the application is created...

    $parent();

    // After the application is created...
});
```

For most tests, `afterApplicationCreated()` and `beforeApplicationDestroyed()`, or Pest's `beforeEach()` and `afterEach()`, are simpler.

### Parallel testing

Running `pest --parallel` sets up Laravel's parallel testing environment, so `ParallelTesting` callbacks and per-process databases work as they do in a Laravel application. The `--recreate-databases` and `--drop-databases` options are supported.

## Browser testing

[Pest's browser plugin](https://pestphp.com/docs/browser-testing) serves the Testbench application in-process: every request from the browser is handled by the test's application instance. Install the plugin and Playwright:

```bash
composer require --dev pestphp/pest-plugin-browser
npm install --save-dev playwright
npx playwright install chromium
```

Browser testing needs a test case extending `Orchestra\Testbench\TestCase`. Turn it on with the `WithBrowser` trait, or with `usesBrowser()` for a test file or a single test.

When `pestphp/pest-plugin-browser` isn't installed, tests that use browser testing are skipped instead of failing. Use [`usesBrowserOrFail()`](#usesbrowserorfail) to make them fail instead.

Either way, every test that uses browser testing is marked as a browser test. Tests that use page objects or other helpers that call `visit()` for them still start Playwright. On its own, Pest only detects tests under `tests/Browser` and tests that call `visit()` directly.

### `WithBrowser`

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

### `usesBrowser()`

To use browser testing without a separate test case, call `usesBrowser()`. Called at the top of a test file, it uses browser testing for every test in the file:

```php
use function Orchestra\Testbench\Pest\usesBrowser;

usesBrowser();

it('can visit the dashboard', function () {
    visit('/dashboard')->assertSee('Dashboard');
});
```

To use browser testing for a single test, chain `->usesBrowser()` onto `it()` or `test()`. Browser testing is set up while the test sets up, before `beforeEach()` runs:

```php
it('can visit the settings page', function () {
    visit('/settings')->assertSee('Settings');
})->usesBrowser();
```

Chain it onto `describe()` to use browser testing for every test in the group. Pest runs calls chained onto `describe()` with `beforeEach()`, so browser testing is set up then.

```php
describe('settings', function () {
    it('can visit the settings page', function () {
        visit('/settings')->assertSee('Settings');
    });
})->usesBrowser();
```

`usesBrowser()` throws a `RuntimeException` when the test case doesn't extend `Orchestra\Testbench\TestCase`. It does nothing when the test case already uses `WithBrowser`.

> [!NOTE]
> Calling `usesBrowser()` inside `it()`, `test()` or `beforeEach()` still works, but is deprecated. Chain it onto the test instead.

### `usesBrowserOrFail()`

`usesBrowserOrFail()` works like `usesBrowser()`, at the top of a test file or chained onto `it()`, `test()` or `describe()`. When `pestphp/pest-plugin-browser` isn't installed, the tests fail instead of being skipped. Use it when the browser tests must run, such as in CI:

```php
use function Orchestra\Testbench\Pest\usesBrowserOrFail;

usesBrowserOrFail();

it('can visit the dashboard', function () {
    visit('/dashboard')->assertSee('Dashboard');
});
```

For a single test:

```php
it('can visit the settings page', function () {
    visit('/settings')->assertSee('Settings');
})->usesBrowserOrFail();
```

### `beforeBrowserRequest()`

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

Like `defineWebRoutes()`, call `beforeBrowserRequest()` at the top of the test file. The callback runs for every test in that file, whether the test uses browser testing through `WithBrowser`, `usesBrowser()` or `->usesBrowser()`. It is bound to the test case, so it can use `$this`.

`beforeBrowserRequest()` also works with [Testbench Dusk](https://github.com/orchestral/testbench-dusk) (v9.22.0, v10.13.0, v11.7.0 or later on each release line) when it serves the application itself. The Dusk server runs in its own process, so the callback is passed to `beforeServingApplication()`, which serializes it and runs it for each request the server handles. In this case the callback can't use `$this` or variables from the test, and a `beforeServingApplication()` call in the test replaces it.

## Running the tests

`composer test` runs the main test suite and the Playwright browser tests. It installs Playwright and Chromium with npm first, so it needs Node.js. To run only the main test suite, use `composer test:unit`.

The Dusk tests aren't part of `composer test`. They need the application served separately, so start the server in one terminal:

```bash
composer dusk:serve
```

Then run the Dusk tests in another terminal:

```bash
composer dusk
```

`composer dusk` installs the ChromeDriver version matching your Chrome, and Testbench Dusk starts ChromeDriver for the tests.

## Contributing

Thank you for considering contributing to Pest Plugin for Testbench! You can read the contribution guide [here](CONTRIBUTING.md).

## Code of Conduct

In order to ensure that the community is welcoming to all, please review and abide by the [Code of Conduct](CODE_OF_CONDUCT.md).

## License

Pest Plugin for Testbench is open-sourced software licensed under the [MIT license](LICENSE).

