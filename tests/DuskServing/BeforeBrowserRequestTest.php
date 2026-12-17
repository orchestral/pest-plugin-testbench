<?php

use Illuminate\Contracts\Config\Repository;
use Illuminate\Foundation\Application;
use Laravel\Dusk\Browser;
use Orchestra\Testbench\Dusk\TestCase as DuskTestCase;

use function Orchestra\Testbench\Pest\beforeBrowserRequest;

// The callback runs in the Dusk server's process, so it reports requests through a file.
beforeBrowserRequest(function (Application $app, Repository $config) {
    file_put_contents(sys_get_temp_dir().'/pest-plugin-testbench-dusk-requests.log', $config->get('app.url').PHP_EOL, FILE_APPEND);
});

beforeEach(function () {
    @unlink(sys_get_temp_dir().'/pest-plugin-testbench-dusk-requests.log');
});

it('runs callbacks before each request to the Dusk server')
    ->skip(
        ! method_exists(DuskTestCase::class, 'servingTestClass'),
        'Requires a Testbench Dusk release that can serve Pest test cases.',
    )
    ->browse(function (Browser $browser) {
        $browser->visit('/')->pause(500);

        $log = sys_get_temp_dir().'/pest-plugin-testbench-dusk-requests.log';

        expect(is_file($log))->toBeTrue()
            ->and(file($log, FILE_IGNORE_NEW_LINES))->toContain('http://127.0.0.1:8001');
    });
