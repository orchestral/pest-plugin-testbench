<?php

namespace Orchestra\Testbench\Pest;

use Closure;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Orchestra\Testbench\Pest\Http\Middleware\BeforeBrowserRequest;
use Pest\Browser\Plugin as BrowserPlugin;
use Pest\Browser\ServerManager;
use Pest\Browser\Support\Screenshot;
use Pest\Browser\Support\Trace;
use Pest\Plugins\Parallel;
use Pest\Support\Closure as PestClosure;
use Pest\TestSuite;

/**
 * Run Pest browser tests against the Testbench application.
 *
 * Pest's browser plugin serves the test's application in-process: every request the browser makes is
 * handled by the same application instance that the test uses.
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
        BeforeBrowserRequest::flushCallbacks();

        $this->app->make(HttpKernel::class)->prependMiddleware(BeforeBrowserRequest::class);

        if (($callback = Hook::unpack('@beforeBrowserRequest', TestSuite::getInstance()->getFilename())) instanceof Closure) {
            $this->beforeBrowserRequest(PestClosure::bind($callback, $this, static::class));
        }

        $this->markAsBrowserTest();
    }

    /**
     * Tear down the test case after Pest browser testing, called from `WithPest`.
     *
     * @internal
     */
    protected function tearDownBrowserTestingForPlaywrightUsingPest(): void
    {
        BeforeBrowserRequest::flushCallbacks();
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
        if (Parallel::isWorker() === false && BrowserPlugin::$booted === false) {
            BrowserPlugin::$booted = true;

            ServerManager::instance()->playwright()->start();
            Screenshot::cleanup();

            if (class_exists(Trace::class)) {
                Trace::cleanup();
            }
        }

        $this->__markAsBrowserTest();
    }
}
