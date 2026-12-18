<?php

namespace Orchestra\Testbench\Pest;

use Closure;
use Orchestra\Testbench\Pest\Http\Middleware\BeforeBrowserRequest;

/**
 * Run Pest browser tests against the Testbench application.
 *
 * Pest's browser plugin serves the test's application in-process: every request the browser makes is
 * handled by the same application instance that the test uses.
 *
 * @see \Orchestra\Testbench\Pest\usesBrowser() to opt in a single test file or test instead.
 */
trait WithBrowser
{
    /**
     * Set up the test case for Pest browser testing, called from `WithPest`.
     *
     * @internal
     */
    protected function setUpBrowserTestingForPlaywrightUsingPest(): void
    {
        BrowserTesting::setUpTheTestEnvironment($this);
    }

    /**
     * Tear down the test case after Pest browser testing, called from `WithPest`.
     *
     * @internal
     */
    protected function tearDownBrowserTestingForPlaywrightUsingPest(): void
    {
        BrowserTesting::tearDownTheTestEnvironment();
    }

    /**
     * Register a callback to run before each request the browser makes, much like Octane's `RequestReceived`.
     *
     * The application is long-lived here, so use it to reset state that would otherwise leak between requests.
     *
     * @param  \Closure(\Illuminate\Foundation\Application, \Illuminate\Contracts\Config\Repository):void  $callback
     */
    protected function beforeBrowserRequest(Closure $callback): void
    {
        BeforeBrowserRequest::$callbacks[] = $callback;
    }

    /**
     * Mark the test as a Pest browser test.
     *
     * Pest only detects browser tests under `tests/Browser` or calling `visit()` directly in the test, so tests
     * using page objects or other helpers would otherwise never start Playwright.
     */
    protected function markAsBrowserTest(): void
    {
        BrowserTesting::markAsBrowserTest($this);
    }
}
