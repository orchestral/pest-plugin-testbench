# Changes for 5.x

This changelog references the relevant changes (bug and security fixes) done to `orchestra/pest-plugin-testbench`.

## 5.3.1

Released: 2026-12-19

### Changes

* Update minimum support for Testbench v11.4.1+. ([v11.0.0...v11.4.1](https://github.com/orchestral/testbench/compare/v11.0.0...v11.4.1))
* Update minimum support for Testbench Core v11.8.0+. ([v11.6.2...v11.8.0](https://github.com/orchestral/testbench-core/compare/v11.6.2...v11.8.0))
* Run `afterApplicationCreated()` and `beforeApplicationDestroyed()` hooks at the right time.

## 5.3.0

Released: 2026-12-18

### Added

* Add `usesBrowserOrFail()`.

### Changes

* Support `usesTestingFeature()` on individual tests.
* Support chaining `usesBrowser()` on tests.

## 5.2.0

Released: 2026-12-18

### Added

* Add `WithBrowser` trait and `usesBrowser()` for Pest 5 browser tests.
* Add WithBrowser trait and usesBrowser() for Pest browser tests.

### Changes

* Merge attributes from multiple `usesTestingFeature()` calls.
* Skip browser tests when Pest's browser plugin isn't installed.

## 5.1.0

Released: 2026-11-28

### Added

* Add `Orchestra\Testbench\Pest\ParallelPlugin` to set `LARAVEL_PARALLEL_TESTING` environment variable when running Pest in parallel.

## 5.0.0

Released: 2026-07-29

### Changes

* Supports Pest v5.0.
