<?php

use Illuminate\Http\Request;
use Laravel\Dusk\Browser;

use function Orchestra\Testbench\Pest\beforeBrowserRequest;

// The callback runs in the Dusk server's process, so it reports requests through a file.
beforeBrowserRequest(function (Request $request) {
    file_put_contents(sys_get_temp_dir().'/pest-plugin-testbench-dusk-requests.log', $request->path().PHP_EOL, FILE_APPEND);
});

beforeEach(function () {
    @unlink(sys_get_temp_dir().'/pest-plugin-testbench-dusk-requests.log');
});

it('runs callbacks before each request to the Dusk server')
    ->browse(function (Browser $browser) {
        $browser->visit('/')->pause(500);

        $log = sys_get_temp_dir().'/pest-plugin-testbench-dusk-requests.log';

        expect(is_file($log))->toBeTrue()
            ->and(file($log, FILE_IGNORE_NEW_LINES))->toContain('/');
    });
