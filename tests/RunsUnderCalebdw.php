<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests;

use PHPUnit\Framework\Attributes\BeforeClass;

trait RunsUnderCalebdw
{
    /**
     * @return list<string>
     */
    protected static function laravelExtensionConfigFiles(): array
    {
        return [__DIR__ . '/../vendor/calebdw/phpstan-laravel/extension.neon'];
    }

    /**
     * The first container boots a Laravel application, which sets error handlers. Built inside a
     * test, it makes PHPUnit mark that test as risky.
     */
    #[BeforeClass]
    public static function bootLaravelBeforeTheFirstTest(): void
    {
        self::getContainer();
    }
}
