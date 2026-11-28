# Changes for 4.x

This changelog references the relevant changes (bug and security fixes) done to `orchestra/pest-plugin-testbench`.

## Unreleased

### Changes

* Require `orchestra/testbench-core` versions where `Orchestra\Testbench\Concerns\WithFixtures` supports parallel testing: `^9.24.0|^10.16.0|^11.6.0`.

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
