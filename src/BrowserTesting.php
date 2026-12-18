<?php

namespace Orchestra\Testbench\Pest;

use Closure;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Foundation\Http\Kernel as FoundationHttpKernel;
use Orchestra\Testbench\Pest\Http\Middleware\BeforeBrowserRequest;
use Orchestra\Testbench\TestCase;
use Pest\Browser\Plugin as BrowserPlugin;
use Pest\Browser\ServerManager;
use Pest\Browser\Support\Screenshot;
use Pest\Browser\Support\Trace;
use Pest\Plugins\Parallel;
use Pest\Support\Closure as PestClosure;
use Pest\TestSuite;
use PHPUnit\Framework\Assert;
use RuntimeException;

/**
 * Set up Pest browser testing (Playwright) for a Testbench test case.
 *
 * @internal
 */
final class BrowserTesting
{
    /**
     * The class Pest's browser plugin is detected with.
     *
     * @var class-string
     */
    public static string $browserPlugin = BrowserPlugin::class;

    /**
     * The test case browser testing is currently set up for.
     */
    private static ?TestCase $testCase = null;

    /**
     * The test files that fail, instead of being skipped, without Pest's browser plugin.
     *
     * @var array<string, true>
     */
    public static array $failingWithoutBrowserPlugin = [];

    /**
     * Skip the current test unless Pest's browser plugin is installed, or fail it when `$orFail` is true or the
     * test file uses `usesBrowserOrFail()`.
     *
     * @throws \PHPUnit\Framework\SkippedWithMessageException
     * @throws \PHPUnit\Framework\AssertionFailedError
     */
    public static function skipUnlessBrowserPluginIsInstalled(?bool $orFail = null): void
    {
        if (class_exists(self::$browserPlugin)) {
            return;
        }

        $message = 'Browser testing requires `pestphp/pest-plugin-browser`.';

        if ($orFail ?? isset(self::$failingWithoutBrowserPlugin[TestSuite::getInstance()->getFilename()])) {
            Assert::fail($message);
        }

        Assert::markTestSkipped($message);
    }

    /**
     * Set up browser testing for a single test whose test case doesn't use `WithBrowser`.
     *
     * Browser testing is torn down when the test's application is destroyed. Without Pest's browser plugin,
     * the test is skipped, or fails when `$orFail` is true.
     *
     * @throws \RuntimeException
     */
    public static function bindTo(object $testCase, bool $orFail = false): void
    {
        self::skipUnlessBrowserPluginIsInstalled($orFail ?: null);

        if (! $testCase instanceof TestCase) {
            throw new RuntimeException('Browser testing requires a Testbench test case.');
        }

        // Already set up, by `WithBrowser` or an earlier `usesBrowser()` for the same test.
        if (self::$testCase === $testCase || \in_array(WithBrowser::class, class_uses_recursive($testCase), true)) {
            return;
        }

        self::setUpTheTestEnvironment($testCase);

        $testCase->beforeApplicationDestroyed(static fn () => self::tearDownTheTestEnvironment());
    }

    /**
     * Set up browser testing for the test case.
     */
    public static function setUpTheTestEnvironment(TestCase $testCase): void
    {
        self::skipUnlessBrowserPluginIsInstalled();

        BeforeBrowserRequest::flushState();

        $app = (fn () => $this->app)->call($testCase);

        if (\is_null($app)) {
            throw new RuntimeException('Browser testing requires the test case to have created its application.');
        }

        $kernel = $app->make(HttpKernel::class);

        if (! $kernel instanceof FoundationHttpKernel) {
            throw new RuntimeException('Browser testing requires an HTTP kernel extending `Illuminate\\Foundation\\Http\\Kernel`.');
        }

        $kernel->prependMiddleware(BeforeBrowserRequest::class);

        if (($callback = Hook::unpack('@beforeBrowserRequest', TestSuite::getInstance()->getFilename())) instanceof Closure) {
            BeforeBrowserRequest::$callbacks[] = PestClosure::bind($callback, $testCase, $testCase::class);
        }

        self::$testCase = $testCase;

        self::markAsBrowserTest($testCase);
    }

    /**
     * Tear down browser testing for the test case.
     */
    public static function tearDownTheTestEnvironment(): void
    {
        self::$testCase = null;

        BeforeBrowserRequest::flushState();
    }

    /**
     * Mark the test as a Pest browser test.
     *
     * Pest only detects browser tests under `tests/Browser` or calling `visit()` directly in the test, so tests
     * using page objects or other helpers would otherwise never start Playwright.
     */
    public static function markAsBrowserTest(TestCase $testCase): void
    {
        self::skipUnlessBrowserPluginIsInstalled();

        if (Parallel::isWorker() === false && BrowserPlugin::$booted === false) {
            BrowserPlugin::$booted = true;

            ServerManager::instance()->playwright()->start();
            Screenshot::cleanup();

            if (class_exists(Trace::class)) {
                Trace::cleanup();
            }
        }

        $testCase->__markAsBrowserTest(); // @phpstan-ignore method.notFound
    }
}
