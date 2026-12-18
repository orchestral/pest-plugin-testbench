<?php

namespace Orchestra\Testbench\Pest;

use Closure;
use Illuminate\Support\Arr;
use Orchestra\Testbench\Attributes\ResetRefreshDatabaseState;
use Pest\PendingCalls\UsesCall;
use Pest\Plugin;
use Pest\Support\Backtrace;
use Pest\TestSuite;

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
 * Define a callback to run before each request the browser makes, when the test uses `WithBrowser` or `usesBrowser()`.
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
 * Call it at the top of a test file to use browser testing for every test in the file. To use browser testing
 * for a single test, chain it onto the test instead: `it(...)->usesBrowser()`. Tests are skipped when Pest's
 * browser plugin isn't installed.
 *
 * Calling it inside `it()`, `test()` or `beforeEach()` still works, but is deprecated in favour of chaining.
 *
 * @throws \RuntimeException
 */
function usesBrowser(): void
{
    // Outside a running test: add `WithBrowser` to the class Pest generates for the test file. Each test is
    // skipped when it sets up, if Pest's browser plugin isn't installed.
    if (\is_null($testCase = TestSuite::getInstance()->test)) {
        // Not `uses()`: on older Pest versions, it binds the traits to the file calling it, which is this one.
        new UsesCall(Backtrace::testFile(), [WithBrowser::class]);

        return;
    }

    BrowserTesting::bindTo($testCase);
}

/**
 * Use Pest browser testing (Playwright), like `usesBrowser()`, but fail tests instead of skipping them when
 * Pest's browser plugin isn't installed.
 *
 * Call it at the top of a test file to use browser testing for every test in the file. To use browser testing
 * for a single test, chain it onto the test instead: `it(...)->usesBrowserOrFail()`.
 *
 * @throws \RuntimeException
 */
function usesBrowserOrFail(): void
{
    // Outside a running test: add `WithBrowser` to the class Pest generates for the test file, and fail each
    // test when it sets up, if Pest's browser plugin isn't installed.
    if (\is_null($testCase = TestSuite::getInstance()->test)) {
        $filename = Backtrace::testFile();

        BrowserTesting::$failingWithoutBrowserPlugin[$filename] = true;

        // Not `uses()`: on older Pest versions, it binds the traits to the file calling it, which is this one.
        new UsesCall($filename, [WithBrowser::class]);

        return;
    }

    BrowserTesting::bindTo($testCase, orFail: true);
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
