<?php

namespace Orchestra\Testbench\Pest;

use Closure;
use Illuminate\Support\Arr;
use Orchestra\Testbench\Attributes\ResetRefreshDatabaseState;
use Pest\Plugin;
use Orchestra\Testbench\Contracts\TestCase;
use Pest\Support\Backtrace;
use Pest\TestSuite;
use RuntimeException;

Plugin::uses(WithPest::class);

/**
 * Define "setUp" hook for the test case.
 *
 * @param  \Closure(\Closure):void  $callback
 */
function setUp(Closure $callback): void
{
    Hook::attach('@setUp', Backtrace::testFile(), $callback);
}

/**
 * Define "tearDown" hook for the test case.
 *
 * @param  \Closure(\Closure):void  $callback
 */
function tearDown(Closure $callback): void
{
    Hook::attach('@tearDown', Backtrace::testFile(), $callback);
}

/**
 * Define environment for the test case.
 *
 * @param  \Closure(\Illuminate\Foundation\Application):void  $callback
 */
function defineEnvironment(Closure $callback): void
{
    Hook::attach('@defineEnvironment', Backtrace::testFile(), $callback);
}

/**
 * Define database migrations for the test case.
 *
 * @param  \Closure():void  $callback
 */
function defineDatabaseMigrations(Closure $callback): void
{
    Hook::attach('@defineDatabaseMigrations', Backtrace::testFile(), $callback);
}

/**
 * Destroy database migrations for the test case.
 *
 * @param  \Closure():void  $callback
 */
function destroyDatabaseMigrations(Closure $callback): void
{
    Hook::attach('@destroyDatabaseMigrations', Backtrace::testFile(), $callback);
}

/**
 * Define database seeders for the test case.
 *
 * @param  \Closure():void  $callback
 */
function defineDatabaseSeeders(Closure $callback): void
{
    Hook::attach('@defineDatabaseSeeders', Backtrace::testFile(), $callback);
}

/**
 * Define routes for the test case.
 *
 * @param  \Closure(\Illuminate\Routing\Router):void  $callback
 */
function defineRoutes(Closure $callback): void
{
    Hook::attach('@defineRoutes', Backtrace::testFile(), $callback);
}

/**
 * Define web routes for the test case.
 *
 * @param  \Closure(\Illuminate\Routing\Router):void  $callback
 */
function defineWebRoutes(Closure $callback): void
{
    Hook::attach('@defineWebRoutes', Backtrace::testFile(), $callback);
}

/**
 * Define "afterApplicationCreated" hook for the test case.
 *
 * @param  \Closure():void  $callback
 */
function afterApplicationCreated(Closure $callback): void
{
    Hook::attach('@afterApplicationCreated', Backtrace::testFile(), $callback);
}

/**
 * Define "beforeApplicationDestroyed" hook for the test case.
 *
 * @param  \Closure():void  $callback
 */
function beforeApplicationDestroyed(Closure $callback): void
{
    Hook::attach('@beforeApplicationDestroyed', Backtrace::testFile(), $callback);
}

/**
 * Define a callback to run before each request the browser makes, when the test case uses `WithBrowser`.
 *
 * @param  \Closure(\Illuminate\Foundation\Application, \Illuminate\Contracts\Config\Repository):void  $callback
 */
function beforeBrowserRequest(Closure $callback): void
{
    Hook::attach('@beforeBrowserRequest', Backtrace::testFile(), $callback);
}

/**
 * Use Pest browser testing (Playwright) without adding `WithBrowser` to the test case.
 *
 * Call it at the top of a test file to use browser testing for every test in the file, or inside `it()`,
 * `test()` or `beforeEach()` to use it for that test only.
 *
 * @throws \RuntimeException
 */
function usesBrowser(): void
{
    BrowserTesting::ensureBrowserPluginIsInstalled();

    $testCase = TestSuite::getInstance()->test;

    // Outside a running test: add `WithBrowser` to the class Pest generates for the test file.
    if (\is_null($testCase)) {
        /** @var array<string, true> $files */
        static $files = [];

        $filename = Backtrace::testFile();

        if (! isset($files[$filename])) {
            $files[$filename] = true;

            uses(WithBrowser::class);
        }

        return;
    }

    if (! $testCase instanceof TestCase) {
        throw new RuntimeException('Browser testing requires a Testbench test case.');
    }

    // Inside a running test: set up the test case directly, unless `WithBrowser` or an earlier call already has.
    if (\in_array(WithBrowser::class, class_uses_recursive($testCase), true) || BrowserTesting::isSetUp($testCase)) {
        return;
    }

    BrowserTesting::setUp($testCase);

    (fn () => $this->beforeApplicationDestroyed(static fn () => BrowserTesting::tearDown()))->call($testCase);
}

/**
 * Use testing feature for the test case.
 *
 * @param  object  ...$attributes
 */
function usesTestingFeature(...$attributes): void
{
    Hook::attach('@usesTestingFeature', Backtrace::testFile(), Arr::wrap($attributes));
}

/**
 * Reset refresh database state.
 */
function resetRefreshDatabaseState(): void
{
    usesTestingFeature(new ResetRefreshDatabaseState);
}
