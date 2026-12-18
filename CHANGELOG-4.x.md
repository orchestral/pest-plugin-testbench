# Changes for 4.x

This changelog references the relevant changes (bug and security fixes) done to `orchestra/pest-plugin-testbench`.

## 4.4.0

Released: 2026-12-18

### Added

* Add `usesBrowserOrFail()`.

### Changes

* Support `usesTestingFeature()` on individual tests.
* Support chaining `usesBrowser()` on tests.

## 4.3.0

Released: 2026-12-18

### Added

* Add WithBrowser trait and usesBrowser() for Pest browser tests.

### Changes

* Merge attributes from multiple `usesTestingFeature()` calls.
* Skip browser tests when Pest's browser plugin isn't installed.

## 4.2.0

Released: 2026-11-28

### Added

* Add `Orchestra\Testbench\Pest\ParallelPlugin` to set `LARAVEL_PARALLEL_TESTING` environment variable when running Pest in parallel.

## 4.1.0

Released: 2026-03-17

### Changes

* Supports Laravel Framework v13.

## 4.0.0

Released: 2026-02-23

### Changes

* Update support for Pest v4 and Pest Plugin Laravel v4.
