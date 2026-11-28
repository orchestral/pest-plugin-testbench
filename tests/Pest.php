<?php

use Orchestra\Testbench\Pest\Tests\DuskTestCase;
use Orchestra\Testbench\Pest\Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "uses()" function to bind a different classes or traits.
|
*/

uses(DuskTestCase::class)->in('Browser');
uses(TestCase::class)->in('Unit', 'Feature');

/*
|--------------------------------------------------------------------------
| Parallel Testing
|--------------------------------------------------------------------------
|
| Parallel workers share the same Laravel skeleton, so give each worker its own cached
| services manifest. Otherwise workers may replace "bootstrap/cache/services.php" at
| the same time, which fails on Windows with "Access is denied".
|
*/

if (! empty($_SERVER['TEST_TOKEN'])) {
    $_SERVER['APP_SERVICES_CACHE'] = $_ENV['APP_SERVICES_CACHE'] = "bootstrap/cache/services-{$_SERVER['TEST_TOKEN']}.php";
}
