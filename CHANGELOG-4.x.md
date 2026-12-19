# Changes for 4.x

This changelog references the relevant changes (bug and security fixes) done to `orchestra/pest-plugin-testbench`.

## 4.4.1

Released: 2026-12-19

### Changes

* Update minimum support for Testbench v9.21.0+. ([v9.16.0...v9.21.0](https://github.com/orchestral/testbench/compare/v9.16.0...v9.21.0))
* Update minimum support for Testbench v10.15.0+. ([v10.9.0...v10.15.0](https://github.com/orchestral/testbench/compare/v10.9.0...v10.15.0))
* Update minimum support for Testbench v11.4.1+. ([v11.0.0...v11.4.1](https://github.com/orchestral/testbench/compare/v11.0.0...v11.4.1))
* Update minimum support for Testbench Core v9.26.0+. ([v9.24.1...v9.26.0](https://github.com/orchestral/testbench-core/compare/v9.24.1...v9.26.0))
* Update minimum support for Testbench Core v10.18.0+. ([v10.16.2...v10.18.0](https://github.com/orchestral/testbench-core/compare/v10.16.2...v10.18.0))
* Update minimum support for Testbench Core v11.8.0+. ([v11.6.2...v11.8.0](https://github.com/orchestral/testbench-core/compare/v11.6.2...v11.8.0))
* Run `afterApplicationCreated()` and `beforeApplicationDestroyed()` hooks at the right time.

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
