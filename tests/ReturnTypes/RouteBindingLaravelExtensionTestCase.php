<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ReturnTypes;

use Override;
use PHPStan\Testing\TypeInferenceTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The bound cases of {@see RouteBindingReturnTypeExtensionTest} under a Laravel extension. Its
 * fallback cases assert the plain route() type, which larastan and calebdw/phpstan-laravel widen.
 */
abstract class RouteBindingLaravelExtensionTestCase extends TypeInferenceTestCase
{
    /**
     * The config files of the Laravel extension the test runs under, from a `Runs…` trait.
     *
     * @return list<string>
     */
    abstract protected static function laravelExtensionConfigFiles(): array;

    /**
     * @return iterable<mixed>
     */
    public static function dataFileAsserts(): iterable
    {
        yield from self::gatherAssertTypes(__DIR__ . '/stubs/routing/RouteBindingLaravelExtensionTarget.php');
    }

    #[DataProvider('dataFileAsserts')]
    public function testFileAsserts(string $assertType, string $file, mixed ...$args): void
    {
        $this->assertFileAsserts($assertType, $file, ...$args);
    }

    /**
     * @return list<string>
     */
    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [
            ...static::laravelExtensionConfigFiles(),
            __DIR__ . '/route-binding-laravel-extension-config.neon',
        ];
    }
}
