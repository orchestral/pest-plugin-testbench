<?php

namespace Orchestra\Testbench\Pest;

use Pest\Contracts\Plugins\HandlesArguments;
use Pest\Plugins\Concerns\HandleArguments;

/**
 * Configure Laravel parallel testing environment for Testbench.
 *
 * Pest's own Laravel parallel handler is skipped when Testbench is installed,
 * so the environment variables used by `Illuminate\Testing\ParallelTesting`
 * and `Orchestra\Testbench\in_parallel_testing()` need to be set here.
 *
 * @internal
 */
final class ParallelPlugin implements HandlesArguments
{
    use HandleArguments;

    /**
     * {@inheritdoc}
     */
    public function handleArguments(array $arguments): array
    {
        if (! $this->hasArgument('--parallel', $arguments) && ! $this->hasArgument('-p', $arguments)) {
            return $arguments;
        }

        $_ENV['LARAVEL_PARALLEL_TESTING'] = 1;

        if ($this->hasArgument('--recreate-databases', $arguments)) {
            $_ENV['LARAVEL_PARALLEL_TESTING_RECREATE_DATABASES'] = 1;
        }

        if ($this->hasArgument('--drop-databases', $arguments)) {
            $_ENV['LARAVEL_PARALLEL_TESTING_DROP_DATABASES'] = 1;
        }

        $arguments = $this->popArgument('--recreate-databases', $arguments);

        return $this->popArgument('--drop-databases', $arguments);
    }
}
