<?php

namespace Orchestra\Testbench\Pest;

use Attribute;
use Orchestra\Testbench\Attributes\ResetRefreshDatabaseState;
use Pest\Support\Closure;
use Pest\Support\Reflection;
use Pest\TestSuite;

trait WithPest
{
    /**
     * Prepare the testing environment before the running the test case.
     *
     * @codeCoverageIgnore
     */
    protected static function setUpBeforeClassUsingPest(): void
    {
        $attributes = Hook::unpack('@usesTestingFeature', self::$__filename) ?? [];

        foreach ($attributes as $attribute) {
            static::usesTestingFeature($attribute);
        }
    }

    /**
     * Clean up the testing environment before the next test case.
     *
     * @codeCoverageIgnore
     */
    protected static function tearDownAfterClassUsingPest(): void
    {
        //
    }

    /**
     * Setup the environment using Pest.
     */
    protected function setUpTheEnvironmentUsingPest(): void
    {
        $this->setUpTestingFeaturesForTestUsingPest();

        $setUp = Hook::unpack('@setUp', self::$__filename) ?? function ($parent): void {
            value($parent);
        };

        $afterApplicationCreated = Hook::unpack('@afterApplicationCreated', self::$__filename);
        $beforeApplicationDestroyed = Hook::unpack('@beforeApplicationDestroyed', self::$__filename);

        $this->setUpTheEnvironmentUsing(function ($parent) use ($setUp, $afterApplicationCreated, $beforeApplicationDestroyed): void {
            if ($afterApplicationCreated instanceof \Closure) {
                $this->afterApplicationCreated(Closure::bind($afterApplicationCreated, $this));
            }

            if ($beforeApplicationDestroyed instanceof \Closure) {
                $this->beforeApplicationDestroyed(Closure::bind($beforeApplicationDestroyed, $this));
            }

            value(Closure::bind($setUp, $this), $parent);
        });
    }

    /**
     * Register testing features chained on the test, e.g. `it(...)->usesTestingFeature(...)`.
     *
     * Pest runs chained calls inside the test body, after the application is created, which is too late for
     * testing features. Register them as method testing features instead, and skip the chained call.
     */
    protected function setUpTestingFeaturesForTestUsingPest(): void
    {
        $testCase = TestSuite::getInstance()->tests->get(self::$__filename);

        if (\is_null($testCase) || ! $testCase->hasMethod($this->name())) {
            return;
        }

        /** @var array<int, \Pest\Support\HigherOrderMessage> $messages */
        $messages = Reflection::getPropertyValue($testCase->getMethod($this->name())->chains, 'messages');

        foreach ($messages as $message) {
            if ($message->name !== 'usesTestingFeature') {
                continue;
            }

            $message->when(fn (): bool => false);

            foreach ($message->arguments ?? [] as $attribute) {
                static::usesTestingFeature($attribute, Attribute::TARGET_METHOD);
            }
        }
    }

    /**
     * Teardown the environment using Pest.
     */
    protected function tearDownTheEnvironmentUsingPest(): void
    {
        if (\is_null($callback = Hook::unpack('@tearDown', TestSuite::getInstance()->getFilename()))) {
            return;
        }

        $this->tearDownTheEnvironmentUsing(Closure::bind($callback, $this));
    }

    /**
     * Define environment setup using Pest.
     *
     * @param  \Illuminate\Foundation\Application  $app
     */
    protected function defineEnvironmentUsingPest($app): void
    {
        if (\is_null($callback = Hook::unpack('@defineEnvironment', TestSuite::getInstance()->getFilename()))) {
            return;
        }

        \call_user_func(Closure::bind($callback, $this), $app);
    }

    /**
     * Define database migrations using Pest.
     */
    protected function defineDatabaseMigrationsUsingPest(): void
    {
        if (\is_null($callback = Hook::unpack('@defineDatabaseMigrations', TestSuite::getInstance()->getFilename()))) {
            return;
        }

        \call_user_func(Closure::bind($callback, $this));
    }

    /**
     * Destroy database migrations using Pest.
     */
    protected function destroyDatabaseMigrationsUsingPest(): void
    {
        if (\is_null($callback = Hook::unpack('@destroyDatabaseMigrations', TestSuite::getInstance()->getFilename()))) {
            return;
        }

        \call_user_func(Closure::bind($callback, $this));
    }

    /**
     * Define database seeders using Pest.
     */
    protected function defineDatabaseSeedersUsingPest(): void
    {
        if (\is_null($callback = Hook::unpack('@defineDatabaseSeeders', TestSuite::getInstance()->getFilename()))) {
            return;
        }

        \call_user_func(Closure::bind($callback, $this));
    }

    /**
     * Define routes using Pest.
     *
     * @param  \Illuminate\Routing\Router  $router
     */
    protected function defineRoutesUsingPest($router): void
    {
        if (\is_null($callback = Hook::unpack('@defineRoutes', TestSuite::getInstance()->getFilename()))) {
            return;
        }

        \call_user_func(Closure::bind($callback, $this), $router);
    }

    /**
     * Define web routes using Pest.
     *
     * @param  \Illuminate\Routing\Router  $router
     */
    protected function defineWebRoutesUsingPest($router): void
    {
        if (\is_null($callback = Hook::unpack('@defineWebRoutes', TestSuite::getInstance()->getFilename()))) {
            return;
        }

        \call_user_func(Closure::bind($callback, $this), $router);
    }

    /**
     * Reset refresh database state.
     *
     * @return $this
     */
    public function resetRefreshDatabaseState()
    {
        $this->beforeApplicationDestroyed(function (): void {
            ResetRefreshDatabaseState::run();
        });

        return $this;
    }
}
