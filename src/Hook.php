<?php

namespace Orchestra\Testbench\Pest;

use Closure;

/**
 * @internal
 */
final class Hook
{
    /**
     * The cached hooks.
     *
     * @var array<string, array<string, array|Closure|null>>
     */
    public static array $cachedHooks = [
        '@setUp' => [],
        '@tearDown' => [],
        '@defineEnvironment' => [],
        '@defineRoutes' => [],
        '@defineWebRoutes' => [],
        '@defineDatabaseMigrations' => [],
        '@destroyDatabaseMigrations' => [],
        '@defineDatabaseSeeders' => [],

        '@afterApplicationCreated' => [],
        '@beforeApplicationDestroyed' => [],
        '@usesTestingFeature' => [],
        '@beforeBrowserRequest' => [],
    ];

    /**
     * Define a hook for Pest test file.
     */
    public static function attach(string $type, string $fileOrMethod, Closure|array|null $callback = null): void
    {
        $existing = self::$cachedHooks[$type][$fileOrMethod] ?? null;

        if (\is_array($existing) && \is_array($callback)) {
            $callback = array_merge($existing, $callback);
        }

        self::$cachedHooks[$type][$fileOrMethod] = $callback;
    }

    /**
     * Unpack the hook.
     */
    public static function unpack(string $type, string $fileOrMethod, Closure|array|null $callback = null): Closure|array|null
    {
        return self::$cachedHooks[$type][$fileOrMethod] ?? $callback;
    }
}
