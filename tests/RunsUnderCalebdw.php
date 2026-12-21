<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests;

/**
 * Runs a type-extension or preset test under calebdw/phpstan-laravel.
 */
trait RunsUnderCalebdw
{
    /**
     * @return list<string>
     */
    protected static function laravelExtensionConfigFiles(): array
    {
        return [__DIR__ . '/../vendor/calebdw/phpstan-laravel/extension.neon'];
    }
}
