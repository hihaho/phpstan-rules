<?php declare(strict_types=1);

namespace Pest\Laravel;

use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Testing\PendingCommand;

/**
 * Minimal stand-in for pestphp/pest-plugin-laravel's console helpers.
 *
 * @param  array<string, mixed>  $parameters
 * @return PendingCommand|int
 */
function artisan(string $command, array $parameters = [])
{
    return 0;
}

/**
 * @return TestCase
 */
function withoutMockingConsoleOutput()
{
    throw new \LogicException('stub');
}
