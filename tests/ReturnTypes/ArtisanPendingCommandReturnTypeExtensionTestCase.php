<?php declare(strict_types=1);

namespace Hihaho\PhpstanRules\Tests\ReturnTypes;

use Override;
use PHPStan\Testing\TypeInferenceTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

abstract class ArtisanPendingCommandReturnTypeExtensionTestCase extends TypeInferenceTestCase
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
        yield from self::gatherAssertTypes(__DIR__ . '/stubs/artisan/ArtisanPendingCommandTarget.php');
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
            __DIR__ . '/artisan-pending-command-config.neon',
        ];
    }
}
