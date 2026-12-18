<?php

namespace Orchestra\Testbench\Pest\Tests;

use Orchestra\Testbench\Concerns\WithWorkbench;
use Orchestra\Testbench\Pest\WithBrowser;

abstract class PlaywrightTestCase extends \Orchestra\Testbench\TestCase
{
    use WithBrowser;
    use WithWorkbench;
}
