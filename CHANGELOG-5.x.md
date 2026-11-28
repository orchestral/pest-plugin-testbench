# Changes for 5.x

This changelog references the relevant changes (bug and security fixes) done to `orchestra/pest-plugin-testbench`.

## Unreleased

### Changes

* Require `orchestra/testbench-core` versions where `Orchestra\Testbench\Concerns\WithFixtures` supports parallel testing: `^11.6.0`.

## 5.1.0

Released: 2026-11-28

### Added

* Add `Orchestra\Testbench\Pest\ParallelPlugin` to set `LARAVEL_PARALLEL_TESTING` environment variable when running Pest in parallel.

## 5.0.0

Released: 2026-07-29

### Changes

* Supports Pest v5.0.
