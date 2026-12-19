# Changes for 3.x

This changelog references the relevant changes (bug and security fixes) done to `orchestra/pest-plugin-testbench`.

## 3.5.1

Released: 2026-12-19

### Changes

* Update minimum support for Testbench v9.21.0+. ([v9.16.0...v9.21.0](https://github.com/orchestral/testbench/compare/v9.16.0...v9.21.0))
* Update minimum support for Testbench v10.15.0+. ([v10.9.0...v10.15.0](https://github.com/orchestral/testbench/compare/v10.9.0...v10.15.0))
* Update minimum support for Testbench Core v9.26.0+. ([v9.24.1...v9.26.0](https://github.com/orchestral/testbench-core/compare/v9.24.1...v9.26.0))
* Update minimum support for Testbench Core v10.18.0+. ([v10.16.2...v10.18.0](https://github.com/orchestral/testbench-core/compare/v10.16.2...v10.18.0))
* Run `afterApplicationCreated()` and `beforeApplicationDestroyed()` hooks at the right time.

## 3.5.0

Released: 2026-12-18

### Changes

* Support `usesTestingFeature()` on individual tests.

## 3.4.1

Released: 2026-12-18

### Changes

* Merge attributes from multiple `usesTestingFeature()` calls.

## 3.4.0

Released: 2026-11-28

### Added

* Add `Orchestra\Testbench\Pest\ParallelPlugin` to set `LARAVEL_PARALLEL_TESTING` environment variable when running Pest in parallel.

## 3.3.0

Released: 2026-02-23

### Changes

* Support `Orchestra\Testbench\Concerns\WithFixtures` feature.

### Removed

* Remove `symfony/polyfill-php83` dependencies.

## 3.2.1

Released: 2025-02-18

### Changes

* Use `orchestra/sidekick`.

## 3.2.0

Released: 2025-01-24

### Added

* Added supports for Testbench v10.

## 3.1.0

Released: 2024-11-13

### Added

* Added Support for PHP 8.4

## 3.0.0

Released: 2024-09-09

### Changes

* Update support for Pest v3 and Pest Plugin Laravel v3.
