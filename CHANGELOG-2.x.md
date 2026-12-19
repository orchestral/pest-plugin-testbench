# Changes for 2.x

This changelog references the relevant changes (bug and security fixes) done to `orchestra/pest-plugin-testbench`.

## 2.4.1

Released: 2026-12-19

### Changes

* Update minimum support for Testbench v8.42.0+. ([v8.37.0...v8.42.0](https://github.com/orchestral/testbench/compare/v8.37.0...v8.42.0))
* Update minimum support for Testbench v9.21.0+. ([v9.16.0...v9.21.0](https://github.com/orchestral/testbench/compare/v9.16.0...v9.21.0))
* Update minimum support for Testbench Core v8.47.0+. ([v8.45.1...v8.47.0](https://github.com/orchestral/testbench-core/compare/v8.45.1...v8.47.0))
* Update minimum support for Testbench Core v9.26.0+. ([v9.24.1...v9.26.0](https://github.com/orchestral/testbench-core/compare/v9.24.1...v9.26.0))
* Run `afterApplicationCreated()` and `beforeApplicationDestroyed()` hooks at the right time.

## 2.4.0

Released: 2026-12-18

### Changes

* Support `usesTestingFeature()` on individual tests.

## 2.3.1

Released: 2026-12-18

### Changes

* Merge attributes from multiple `usesTestingFeature()` calls.

## 2.3.0

Released: 2026-11-28

### Added

* Add `Orchestra\Testbench\Pest\ParallelPlugin` to set `LARAVEL_PARALLEL_TESTING` environment variable when running Pest in parallel.

## 2.2.0

Released: 2026-02-23

### Changes

* Support `Orchestra\Testbench\Concerns\WithFixtures` feature.

### Removed

* Remove `symfony/polyfill-php82` and `symfony/polyfill-php83` dependencies.

## 2.1.1

Released: 2025-02-18

### Changes

* Use `orchestra/sidekick`.

## 2.1.0

Released: 2024-11-13

### Added

* Added Support for PHP 8.4

## 2.0.1

Released: 2024-06-06

### Changes

* Bump dev dependencies.

## 2.0.0

Released: 2024-03-19

Initial stable release.
