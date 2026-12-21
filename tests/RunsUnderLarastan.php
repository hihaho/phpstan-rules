<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests;

/**
 * Consumers run larastan or calebdw/phpstan-laravel, and both change what these tests assert, so a
 * test case gets a final class per extension.
 */
trait RunsUnderLarastan
{
    /**
     * @return list<string>
     */
    protected static function laravelExtensionConfigFiles(): array
    {
        return [__DIR__ . '/../vendor/larastan/larastan/extension.neon'];
    }
}
