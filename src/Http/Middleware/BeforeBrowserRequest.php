<?php

namespace Orchestra\Testbench\Pest\Http\Middleware;

use Closure;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Request;

/**
 * @internal
 */
final class BeforeBrowserRequest
{
    /**
     * The callbacks to run before each request.
     *
     * @var array<int, \Closure(\Illuminate\Foundation\Application, \Illuminate\Contracts\Config\Repository):void>
     */
    public static array $callbacks = [];

    /**
     * Flush the registered callbacks.
     */
    public static function flushCallbacks(): void
    {
        self::$callbacks = [];
    }

    /**
     * Create a new middleware instance.
     */
    public function __construct(
        private readonly Application $app,
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request):mixed  $next
     */
    public function handle(Request $request, Closure $next): mixed
    {
        foreach (self::$callbacks as $callback) {
            $callback($this->app, $this->app->make('config'));
        }

        return $next($request);
    }
}
