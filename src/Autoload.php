<?php

namespace Orchestra\Testbench\Pest;

use Closure;
use Illuminate\Support\Arr;
use Orchestra\Testbench\Attributes\ResetRefreshDatabaseState;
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
 * Define a callback to run before each request the browser makes, when the test case uses `WithBrowser`.
 *
 * Call it inside a test or `beforeEach()` to register it for that test only, or at the top of the file
 * to register it for every test in the file.
 *
 * @param  \Closure(\Illuminate\Http\Request):void  $callback
 */
function beforeBrowserRequest(Closure $callback): void
{
    $test = TestSuite::getInstance()->test;

    if ($test !== null) {
        if (! method_exists($test, 'beforeBrowserRequest')) {
            throw new \LogicException(\sprintf('[%s] must use the [%s] trait to call beforeBrowserRequest().', $test::class, WithBrowser::class));
        }

        $test->beforeBrowserRequest($callback);

        return;
    }

    Hook::attach('@beforeBrowserRequest', Backtrace::testFile(), $callback);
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
