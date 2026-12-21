<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests;

/**
 * Runs a type-extension or preset test with neither larastan nor calebdw/phpstan-laravel loaded,
 * so it shows what the package does alone.
 */
trait RunsWithoutLaravelExtension
{
    /**
     * @return list<string>
     */
    protected static function laravelExtensionConfigFiles(): array
    {
        return [];
    }
}
