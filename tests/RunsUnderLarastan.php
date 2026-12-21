<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests;

/**
 * Runs a type-extension or preset test under larastan. Consumers run larastan or
 * calebdw/phpstan-laravel, and both change the types these tests assert, so such a test case
 * has a final class per extension.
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
