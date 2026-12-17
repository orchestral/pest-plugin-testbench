<?php

namespace Orchestra\Testbench\Pest\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * @internal
 */
final class BeforeBrowserRequest
{
    /**
     * The callbacks to run before each request.
     *
     * @var array<int, \Closure(\Illuminate\Http\Request):void>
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
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request):mixed  $next
     */
    public function handle(Request $request, Closure $next): mixed
    {
        foreach (self::$callbacks as $callback) {
            $callback($request);
        }

        return $next($request);
    }
}
