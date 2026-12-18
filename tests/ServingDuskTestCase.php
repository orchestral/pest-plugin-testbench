<?php

namespace Orchestra\Testbench\Pest\Tests;

use Orchestra\Testbench\Dusk\Options;

/**
 * A Dusk test case where Testbench Dusk serves the application itself.
 */
abstract class ServingDuskTestCase extends DuskTestCase
{
    /**
     * Prepare the testing environment web driver options.
     *
     * @return void
     */
    public static function defineWebDriverOptions()
    {
        parent::defineWebDriverOptions();

        Options::$providesApplicationServer = true;
    }

    /**
     * Get the base serve port, away from the server the other Dusk tests use.
     *
     * @return int
     */
    public static function getBaseServePort()
    {
        return 8001;
    }
}
